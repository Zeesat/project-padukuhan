<?php

declare(strict_types=1);

namespace Tests\Unit;

use App\Actions\Identity\LinkOrCreateGoogleUserAction;
use App\Actions\Laporan\UpdateReportTriageAction;
use App\Actions\Notification\MarkNotificationReadAction;
use App\Actions\Survey\SubmitSurveyResponseAction;
use App\Data\Editorial\ArticleFilterData;
use App\Data\Identity\GoogleUserData;
use App\Data\Laporan\TriageReportData;
use App\Data\Survey\SubmitSurveyResponseData;
use App\Enums\ReportPriority;
use App\Enums\ReportStatus;
use App\Enums\SurveyQuestionType;
use App\Models\Article;
use App\Models\CitizenReport;
use App\Models\Survey;
use App\Models\User;
use App\Queries\Editorial\PublicArticleIndexQuery;
use App\Queries\Survey\SurveyAggregateResultQuery;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Illuminate\Support\Facades\Notification;
use Illuminate\Validation\ValidationException;
use Tests\TestCase;

class DomainActionsAndQueriesTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_mark_notification_read_action_sanitizes_internal_paths_strictly(): void
    {
        $action = new MarkNotificationReadAction;

        $this->assertSame('/laporan/5', $action->sanitizeInternalPath('/laporan/5'));
        $this->assertSame('/notifications', $action->sanitizeInternalPath('https://evil.test/login'));
        $this->assertSame('/notifications', $action->sanitizeInternalPath('//evil.test/login'));
        $this->assertSame('/notifications', $action->sanitizeInternalPath('/\evil.test'));
        $this->assertSame('/notifications', $action->sanitizeInternalPath('javascript:alert(1)'));
        $this->assertSame('/notifications', $action->sanitizeInternalPath(null));
    }

    public function test_link_or_create_google_user_action_prioritizes_google_id_then_verified_email(): void
    {
        Notification::fake();
        $action = new LinkOrCreateGoogleUserAction;

        $existing = User::factory()->admin()->create([
            'email' => 'pengurus@mancokuto.id',
            'google_id' => null,
        ]);

        // Unverified rejected
        $rejected = $action->handle(new GoogleUserData('gid-1', 'Pengurus', 'pengurus@mancokuto.id', null, false));
        $this->assertTrue($rejected->failed());

        // Verified links existing admin preserving role
        $linked = $action->handle(new GoogleUserData('gid-1', 'Pengurus', 'PENGURUS@mancokuto.id', 'https://img.test/a.png', true));
        $this->assertFalse($linked->failed());
        $this->assertFalse($linked->isNewUser);
        $this->assertTrue($linked->user->is($existing));
        $this->assertTrue($linked->user->isAdmin());
    }

    public function test_update_report_triage_action_updates_status_and_only_notifies_when_resident_visible(): void
    {
        Notification::fake();
        $action = new UpdateReportTriageAction;

        $reporter = User::factory()->create();
        $admin = User::factory()->admin()->create();
        $report = CitizenReport::factory()->create([
            'user_id' => $reporter->id,
            'status' => ReportStatus::Diterima,
            'priority' => ReportPriority::Sedang,
        ]);

        // Internal note with no status change and no resident_message does NOT notify resident
        $action->handle($report, $admin, new TriageReportData(
            status: ReportStatus::Diterima,
            priority: ReportPriority::Tinggi,
            assignedTo: $admin->id,
            residentMessage: null,
            internalNote: 'Hanya catatan internal',
            rejectionReason: null,
        ));
        Notification::assertNothingSent();

        // Status change DOES notify resident
        $updated = $action->handle($report->fresh(), $admin, new TriageReportData(
            status: ReportStatus::Diproses,
            priority: ReportPriority::Tinggi,
            assignedTo: $admin->id,
            residentMessage: 'Tim sedang menuju lokasi.',
            internalNote: null,
            rejectionReason: null,
        ));

        $this->assertSame(ReportStatus::Diproses, $updated->status);
        Notification::assertCount(1);
    }

    public function test_submit_survey_response_action_and_aggregate_query_work_end_to_end(): void
    {
        $survey = Survey::factory()->create();
        $q = $survey->questions()->create([
            'question_text' => 'Setuju jadwal ronda baru?',
            'type' => SurveyQuestionType::SingleChoice,
            'is_required' => true,
            'display_order' => 1,
        ]);
        $optYes = $q->options()->create(['option_text' => 'Setuju', 'display_order' => 1]);
        $optNo = $q->options()->create(['option_text' => 'Tidak Setuju', 'display_order' => 2]);

        $warga1 = User::factory()->create();
        $warga2 = User::factory()->create();
        $action = new SubmitSurveyResponseAction;

        $action->handle($survey, $warga1, new SubmitSurveyResponseData([$q->id => $optYes->id]));
        $action->handle($survey, $warga2, new SubmitSurveyResponseData([$q->id => $optNo->id]));

        // Duplicate blocked inside action
        $this->expectException(ValidationException::class);
        try {
            $action->handle($survey, $warga1, new SubmitSurveyResponseData([$q->id => $optYes->id]));
        } finally {
            $summary = (new SurveyAggregateResultQuery)->execute($survey->fresh());
            $this->assertSame(2, $summary['total_responses']);
            $this->assertSame(50.0, $summary['questions'][0]['bars'][0]['percentage']);
            $this->assertSame(50.0, $summary['questions'][0]['bars'][1]['percentage']);
        }
    }

    public function test_public_article_index_query_returns_filtered_pagination_and_unfiltered_global_stats(): void
    {
        Article::factory()->create(['title' => 'Kerja Bakti', 'author' => 'Budi', 'jumlah_dibaca' => 10]);
        Article::factory()->create(['title' => 'Posyandu', 'author' => 'Siti', 'jumlah_dibaca' => 30]);

        $result = (new PublicArticleIndexQuery)->execute(new ArticleFilterData(search: 'Kerja', author: 'Budi'));

        $this->assertSame(1, $result['data_article']->total());
        $this->assertSame(2, $result['total_buku']);
        $this->assertSame(40, $result['total_dibaca']);
        $this->assertSame(30, $result['dibaca_tertinggi']);
        $this->assertSame(10, $result['dibaca_terendah']);
    }
}
