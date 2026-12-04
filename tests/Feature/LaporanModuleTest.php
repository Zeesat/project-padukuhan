<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Enums\ReportPriority;
use App\Enums\ReportStatus;
use App\Models\CitizenReport;
use App\Models\User;
use App\Notifications\ReportStatusUpdatedNotification;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class LaporanModuleTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_verified_resident_can_submit_report_with_private_attachment_and_receive_unique_reference(): void
    {
        Storage::fake('local');
        $resident = User::factory()->create();

        $attachment = UploadedFile::fake()->create('bukti-jalan.pdf', 200, 'application/pdf');

        $response = $this->actingAs($resident)->post(route('reports.store'), [
            'category' => 'Infrastruktur & Jalan',
            'title' => 'Jalan berlubang di depan Balai RT 02',
            'description' => 'Lubang cukup dalam dan berisiko saat hujan malam hari.',
            'location' => 'RT 02 Padukuhan Mancokuto',
            'attachments' => [$attachment],
        ]);

        $report = CitizenReport::query()->sole();
        $response->assertRedirect(route('reports.show', $report))
            ->assertSessionHas('success');

        $this->assertMatchesRegularExpression('/^LPR-\d{4}-[A-F0-9]{8}$/', $report->reference_number);
        $this->assertSame(ReportStatus::Diterima, $report->status);
        $this->assertCount(1, $report->attachments);

        $stored = $report->attachments->first();
        $this->assertSame('local', $stored->storage_disk);
        Storage::disk('local')->assertExists($stored->storage_path);
        $this->assertStringNotContainsString('bukti-jalan.pdf', $stored->storage_path);
    }

    public function test_resident_cannot_view_follow_up_withdraw_or_download_another_residents_report(): void
    {
        Storage::fake('local');
        $owner = User::factory()->create();
        $intruder = User::factory()->create();

        $this->actingAs($owner)->post(route('reports.store'), [
            'category' => 'Keamanan & Ketertiban',
            'title' => 'Laporan Pribadi Warga',
            'description' => 'Rincian privat pelapor.',
            'location' => 'RT 04',
            'attachments' => [UploadedFile::fake()->image('bukti.jpg')],
        ])->assertRedirect();

        $report = CitizenReport::query()->sole();
        $attachment = $report->attachments->first();

        // Owner can view & download
        $this->actingAs($owner)->get(route('reports.show', $report))->assertOk()->assertSee($report->reference_number);
        $this->actingAs($owner)->get(route('reports.attachments.download', [$report, $attachment]))->assertOk();

        // Another resident gets 403 Forbidden (IDOR prevented)
        $this->actingAs($intruder)->get(route('reports.show', $report))->assertForbidden();
        $this->actingAs($intruder)->post(route('reports.followUp', $report), ['message' => 'Menyusup'])->assertForbidden();
        $this->actingAs($intruder)->post(route('reports.withdraw', $report))->assertForbidden();
        $this->actingAs($intruder)->get(route('reports.attachments.download', [$report, $attachment]))->assertForbidden();

        // Guest redirected to login
        auth()->logout();
        $this->get(route('reports.show', $report))->assertRedirect(route('login'));
        $this->get(route('reports.create'))->assertRedirect(route('login'));
    }

    public function test_admin_triage_separates_resident_replies_from_internal_notes_and_requires_rejection_reason(): void
    {
        Notification::fake();

        $resident = User::factory()->create();
        $admin = User::factory()->admin()->create();
        $report = CitizenReport::factory()->create([
            'user_id' => $resident->id,
            'status' => ReportStatus::Diterima,
        ]);

        // Ditolak without rejection_reason fails validation
        $this->actingAs($admin)->patch(route('admin.laporan.update', $report), [
            'status' => ReportStatus::Ditolak->value,
            'priority' => ReportPriority::Tinggi->value,
        ])->assertSessionHasErrors('rejection_reason');

        // Internal-note-only submission NEVER notifies resident and NEVER appears in resident view
        $this->actingAs($admin)->post(route('admin.laporan.internalNote', $report), [
            'internal_note' => 'CATATAN-RAHASIA-INTERNAL-PENGURUS-999',
        ])->assertRedirect(route('admin.laporan.show', $report));

        Notification::assertNothingSent();

        // Status change + official reply notifies resident and creates attributable report_update
        $this->actingAs($admin)->patch(route('admin.laporan.update', $report), [
            'status' => ReportStatus::MenungguInformasi->value,
            'priority' => ReportPriority::Tinggi->value,
            'assigned_to' => $admin->id,
            'resident_message' => 'Mohon lampirkan foto lokasi dari jarak dekat.',
            'internal_note' => 'KOORDINASI-INTERNAL-KASUN-777',
        ])->assertRedirect(route('admin.laporan.show', $report))
            ->assertSessionHas('success');

        $this->assertSame(ReportStatus::MenungguInformasi, $report->fresh()->status);

        Notification::assertSentTo($resident, ReportStatusUpdatedNotification::class, function (ReportStatusUpdatedNotification $notification) use ($resident): bool {
            $payload = $notification->toArray($resident);
            $mailHtml = (string) $notification->toMail($resident)->render();

            return $notification->queue === 'default'
                && ! str_contains(json_encode($payload), 'KOORDINASI-INTERNAL-KASUN-777')
                && ! str_contains($mailHtml, 'KOORDINASI-INTERNAL-KASUN-777')
                && str_contains($mailHtml, 'Mohon lampirkan foto lokasi dari jarak dekat.');
        });

        // Resident page displays official reply, NEVER displays either internal note
        $this->actingAs($resident)->get(route('reports.show', $report))
            ->assertOk()
            ->assertSee('Mohon lampirkan foto lokasi dari jarak dekat.')
            ->assertDontSee('CATATAN-RAHASIA-INTERNAL-PENGURUS-999')
            ->assertDontSee('KOORDINASI-INTERNAL-KASUN-777');

        // Admin page displays BOTH official reply and internal notes
        $this->actingAs($admin)->get(route('admin.laporan.show', $report))
            ->assertOk()
            ->assertSee('CATATAN-RAHASIA-INTERNAL-PENGURUS-999')
            ->assertSee('KOORDINASI-INTERNAL-KASUN-777');

        // Resident follow-up transitions MenungguInformasi back to Ditinjau
        $this->actingAs($resident)->post(route('reports.followUp', $report), [
            'message' => 'Berikut keterangan titik koordinat lokasi.',
        ])->assertRedirect(route('reports.show', $report));

        $this->assertSame(ReportStatus::Ditinjau, $report->fresh()->status);
    }

    public function test_deleting_reporter_preserves_report_audit_history(): void
    {
        $resident = User::factory()->create();
        $report = CitizenReport::factory()->create(['user_id' => $resident->id]);

        $resident->delete();

        $this->assertDatabaseHas('citizen_reports', [
            'id' => $report->id,
            'user_id' => null,
        ]);
    }
}
