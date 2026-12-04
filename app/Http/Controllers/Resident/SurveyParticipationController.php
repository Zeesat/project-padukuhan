<?php

declare(strict_types=1);

namespace App\Http\Controllers\Resident;

use App\Actions\Survey\SubmitSurveyResponseAction;
use App\Http\Controllers\Controller;
use App\Http\Requests\Survey\SubmitSurveyResponseRequest;
use App\Models\Survey;
use Illuminate\Http\RedirectResponse;

class SurveyParticipationController extends Controller
{
    public function store(
        string $slug,
        SubmitSurveyResponseRequest $request,
        SubmitSurveyResponseAction $action,
    ): RedirectResponse {
        $survey = Survey::query()->where('slug', $slug)->firstOrFail();
        $action->handle($survey, $request->user(), $request->toData());

        return to_route('surveys.show', $survey->slug)
            ->with('success', 'Terima kasih. Tanggapan survei Anda telah berhasil direkam.');
    }
}
