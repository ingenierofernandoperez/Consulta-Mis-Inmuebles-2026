<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\SurveyQuestion;
use App\Models\Survey;
use App\Http\Requests\SurveyQuestion\StoreRequest;
use App\Http\Requests\SurveyQuestion\UpdateRequest;
use Illuminate\Http\Request;
use DataTables;

class SurveyQuestionController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth', 'verified']);
    }

    public function store(StoreRequest $request)
    {
        SurveyQuestion::create([
            'survey_id' => $request->survey_id,
            'question' => $request->question,
            'section' => $request->section,
            'type' => $request->type,
            'options' => $request->options,
            'is_required' => $request->has('is_required'),
            'order' => $request->order ?? 0,
        ]);
        alert()->success('Éxito','Pregunta añadida correctamente.');
        return redirect()->back();
    }

    public function edit(SurveyQuestion $survey_question)
    {
        $this->authorize('index', User::class);
        return view('theme.backoffice.pages.survey_question.edit', compact('survey_question'));
    }

    public function update(UpdateRequest $request, SurveyQuestion $survey_question)
    {
        $survey_question->update([
            'question' => $request->question,
            'section' => $request->section,
            'type' => $request->type,
            'options' => $request->options,
            'is_required' => $request->has('is_required'),
            'order' => $request->order ?? 0,
        ]);
        alert()->success('Éxito','Pregunta actualizada.');
        return redirect()->route('backoffice.survey.show', $survey_question->survey_id);
    }

    public function destroy(SurveyQuestion $survey_question)
    {
        $this->authorize('index', User::class);
        $survey_question->delete();
        alert()->success('Éxito', 'Pregunta eliminada');
        return redirect()->back();
    }
}
