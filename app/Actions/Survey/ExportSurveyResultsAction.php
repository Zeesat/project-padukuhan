<?php

declare(strict_types=1);

namespace App\Actions\Survey;

use App\Models\Survey;
use App\Models\SurveyAuditLog;
use App\Models\User;
use App\Queries\Survey\SurveyAggregateResultQuery;

final class ExportSurveyResultsAction
{
    public function __construct(private SurveyAggregateResultQuery $aggregateQuery) {}

    public function handle(Survey $survey, User $actor): string
    {
        $summary = $this->aggregateQuery->execute($survey);

        SurveyAuditLog::query()->create([
            'survey_id' => $survey->id,
            'actor_id' => $actor->id,
            'action' => 'exported_aggregate_csv',
            'metadata' => ['total_responses' => $summary['total_responses']],
        ]);

        $stream = fopen('php://temp', 'r+');
        fputcsv($stream, ['No', 'Pertanyaan', 'Tipe', 'Opsi / Metrik', 'Jumlah', 'Persentase (%)']);

        foreach ($summary['questions'] as $index => $question) {
            if (count($question['bars']) > 0) {
                foreach ($question['bars'] as $bar) {
                    fputcsv($stream, [
                        $index + 1,
                        $question['question_text'],
                        $question['type']->label(),
                        $bar['label'],
                        $bar['count'],
                        $bar['percentage'],
                    ]);
                }
            } else {
                fputcsv($stream, [
                    $index + 1,
                    $question['question_text'],
                    $question['type']->label(),
                    'Total Tanggapan Teks (Agregat)',
                    $question['answered_count'],
                    $summary['total_responses'] > 0
                        ? round(($question['answered_count'] / $summary['total_responses']) * 100, 1)
                        : 0,
                ]);
            }
        }

        rewind($stream);
        $csv = (string) stream_get_contents($stream);
        fclose($stream);

        return $csv;
    }
}
