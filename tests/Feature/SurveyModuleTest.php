<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Enums\SurveyQuestionType;
use App\Enums\SurveyResultVisibility;
use App\Enums\SurveyStatus;
use App\Models\Survey;
use App\Models\User;
use App\Queries\Survey\SurveyAggregateResultQuery;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Tests\TestCase;

class SurveyModuleTest extends TestCase
{
    use LazilyRefreshDatabase;

    private function createCompleteSurvey(array $overrides = []): Survey
    {
        $survey = Survey::factory()->create($overrides);

        $q1 = $survey->questions()->create([
            'question_text' => 'Prioritas kerja bakti bulan depan?',
            'type' => SurveyQuestionType::SingleChoice,
            'is_required' => true,
            'display_order' => 1,
        ]);
        $q1->options()->createMany([
            ['option_text' => 'Pembersihan saluran air', 'display_order' => 1],
            ['option_text' => 'Perbaikan penerangan jalan', 'display_order' => 2],
        ]);

        $q2 = $survey->questions()->create([
            'question_text' => 'Hari yang paling sesuai?',
            'type' => SurveyQuestionType::MultipleChoice,
            'is_required' => true,
            'display_order' => 2,
        ]);
        $q2->options()->createMany([
            ['option_text' => 'Sabtu Pagi', 'display_order' => 1],
            ['option_text' => 'Minggu Pagi', 'display_order' => 2],
        ]);

        $survey->questions()->create([
            'question_text' => 'RT asal (opsional)',
            'type' => SurveyQuestionType::ShortText,
            'is_required' => false,
            'display_order' => 3,
        ]);

        $survey->questions()->create([
            'question_text' => 'Saran lingkungan',
            'type' => SurveyQuestionType::LongText,
            'is_required' => true,
            'display_order' => 4,
        ]);

        $survey->questions()->create([
            'question_text' => 'Penilaian kebersihan lingkungan saat ini',
            'type' => SurveyQuestionType::RatingScale,
            'is_required' => true,
            'display_order' => 5,
            'config' => ['min' => 1, 'max' => 5],
        ]);

        return $survey->fresh(['questions.options']);
    }

    public function test_verified_resident_can_submit_all_five_question_types_and_second_submission_is_blocked(): void
    {
        $survey = $this->createCompleteSurvey();
        $resident = User::factory()->create();
        $questions = $survey->questions;

        $payload = [
            'answers' => [
                $questions[0]->id => $questions[0]->options[0]->id,
                $questions[1]->id => [$questions[1]->options[0]->id, $questions[1]->options[1]->id],
                $questions[2]->id => 'RT 02',
                $questions[3]->id => 'RAHASIA-INDIVIDU-JANGAN-TERPAPAR',
                $questions[4]->id => 4,
            ],
        ];

        $this->actingAs($resident)
            ->post(route('surveys.respond', $survey->slug), $payload)
            ->assertRedirect(route('surveys.show', $survey->slug))
            ->assertSessionHas('success');

        $this->assertDatabaseCount('survey_responses', 1);
        $this->assertDatabaseCount('survey_answers', 5);

        // Second submission blocked when allow_multiple_responses is false
        $this->actingAs($resident)
            ->post(route('surveys.respond', $survey->slug), $payload)
            ->assertForbidden();

        $this->assertDatabaseCount('survey_responses', 1);

        // Public aggregate results NEVER expose individual text answer or respondent identity
        auth()->logout();
        $this->get(route('surveys.results', $survey->slug))
            ->assertOk()
            ->assertSee('Pembersihan saluran air')
            ->assertSee('1 suara')
            ->assertDontSee('RAHASIA-INDIVIDU-JANGAN-TERPAPAR')
            ->assertDontSee($resident->email);
    }

    public function test_unverified_guest_closed_upcoming_and_draft_surveys_reject_submissions(): void
    {
        $active = $this->createCompleteSurvey();
        $closed = $this->createCompleteSurvey(['status' => SurveyStatus::Closed, 'ends_at' => now()->subDay()]);
        $upcoming = $this->createCompleteSurvey(['status' => SurveyStatus::Scheduled, 'starts_at' => now()->addDays(2)]);
        $draft = $this->createCompleteSurvey(['status' => SurveyStatus::Draft]);

        $unverified = User::factory()->unverified()->create();
        $verified = User::factory()->create();

        $this->post(route('surveys.respond', $active->slug), ['answers' => []])
            ->assertRedirect(route('login'));

        $this->actingAs($unverified)
            ->post(route('surveys.respond', $active->slug), ['answers' => []])
            ->assertRedirect(route('verification.notice'));

        $this->actingAs($verified)->post(route('surveys.respond', $closed->slug), ['answers' => []])->assertForbidden();
        $this->actingAs($verified)->post(route('surveys.respond', $upcoming->slug), ['answers' => []])->assertForbidden();
        $this->actingAs($verified)->post(route('surveys.respond', $draft->slug), ['answers' => []])->assertForbidden();
        $this->actingAs($verified)->get(route('surveys.show', $draft->slug))->assertForbidden();
    }

    public function test_aggregate_results_respect_visibility_policy(): void
    {
        $hiddenSurvey = $this->createCompleteSurvey([
            'result_visibility' => SurveyResultVisibility::Hidden,
        ]);

        $resident = User::factory()->create();
        $admin = User::factory()->admin()->create();

        $this->get(route('surveys.results', $hiddenSurvey->slug))
            ->assertOk()
            ->assertSee('Hasil survei tidak dipublikasikan secara terbuka');

        $this->actingAs($resident)
            ->get(route('surveys.results', $hiddenSurvey->slug))
            ->assertOk()
            ->assertSee('Hasil survei tidak dipublikasikan secara terbuka');

        $this->actingAs($admin)
            ->get(route('admin.surveys.results', $hiddenSurvey))
            ->assertOk()
            ->assertSee($hiddenSurvey->title);
    }

    public function test_admin_cannot_edit_question_structure_after_responses_exist_and_export_is_audited(): void
    {
        $admin = User::factory()->admin()->create();
        $resident = User::factory()->create();
        $survey = $this->createCompleteSurvey();
        $questions = $survey->questions;

        $this->actingAs($resident)->post(route('surveys.respond', $survey->slug), [
            'answers' => [
                $questions[0]->id => $questions[0]->options[0]->id,
                $questions[1]->id => [$questions[1]->options[0]->id],
                $questions[3]->id => 'Tanggapan warga',
                $questions[4]->id => 5,
            ],
        ])->assertRedirect();

        // Attempting to modify question structure once responses exist is rejected
        $this->actingAs($admin)
            ->put(route('admin.surveys.update', $survey), [
                'title' => $survey->title,
                'organizer' => $survey->organizer,
                'status' => SurveyStatus::Active->value,
                'eligibility_rule' => 'verified_resident',
                'result_visibility' => SurveyResultVisibility::AggregatePublic->value,
                'questions' => [
                    [
                        'question_text' => 'Pertanyaan Diubah Secara Paksa',
                        'type' => SurveyQuestionType::ShortText->value,
                        'is_required' => '1',
                    ],
                ],
            ])
            ->assertSessionHasErrors('questions');

        // Updating metadata/status without touching questions succeeds
        $this->actingAs($admin)
            ->put(route('admin.surveys.update', $survey), [
                'title' => 'Judul Diperbarui Aman',
                'organizer' => $survey->organizer,
                'status' => SurveyStatus::Closed->value,
                'eligibility_rule' => 'verified_resident',
                'result_visibility' => SurveyResultVisibility::AggregatePublic->value,
            ])
            ->assertRedirect(route('admin.surveys.edit', $survey));

        $this->assertSame('Judul Diperbarui Aman', $survey->fresh()->title);

        // Authorized aggregate CSV export logs audit entry and excludes respondent PII
        $csvResponse = $this->actingAs($admin)->get(route('admin.surveys.export', $survey));
        $csvResponse->assertOk();
        $this->assertStringContainsString('Pembersihan saluran air', $csvResponse->getContent());
        $this->assertStringNotContainsString($resident->email, $csvResponse->getContent());
        $this->assertDatabaseHas('survey_audit_logs', [
            'survey_id' => $survey->id,
            'actor_id' => $admin->id,
            'action' => 'exported_aggregate_csv',
        ]);

        // Aggregate query returns exact counts and average rating
        $summary = app(SurveyAggregateResultQuery::class)->execute($survey->fresh());
        $this->assertSame(1, $summary['total_responses']);
        $this->assertSame(5.0, $summary['questions'][4]['average_rating']);
    }

    public function test_deleting_user_preserves_survey_response_history_anonymized(): void
    {
        $resident = User::factory()->create();
        $survey = $this->createCompleteSurvey();
        $questions = $survey->questions;

        $this->actingAs($resident)->post(route('surveys.respond', $survey->slug), [
            'answers' => [
                $questions[0]->id => $questions[0]->options[0]->id,
                $questions[1]->id => [$questions[1]->options[0]->id],
                $questions[3]->id => 'Masukan warga',
                $questions[4]->id => 4,
            ],
        ])->assertRedirect();

        $resident->delete();

        $this->assertDatabaseCount('survey_responses', 1);
        $this->assertDatabaseHas('survey_responses', [
            'survey_id' => $survey->id,
            'user_id' => null,
        ]);
    }
}
