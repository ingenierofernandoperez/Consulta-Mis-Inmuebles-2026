<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Survey;
use App\Models\SurveyResponse;
use Illuminate\Http\Request;
use DataTables;

class SurveyResponseController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth', 'verified']);
    }

    public function index(Request $request, Survey $survey)
    {
        $this->authorize('index', User::class); // using generic policy for admin access

        if ($request->ajax()) {
            $responses = SurveyResponse::where('survey_id', $survey->id)->get();
            return DataTables::of($responses)->addIndexColumn()
                ->editColumn('created_at', function($response){
                    return $response->created_at->format('Y-m-d H:i:s');
                })
                ->addColumn('action', function($response) use ($survey){
                    $actions = '<div class="divAcciones">';
                    $actions .= '<a href="'.route("backoffice.survey_response.show", [$survey, $response]).'" class="btn btn-small blue text-white" style="margin-right: 3px;" title="Ver Respuestas"><i class="material-icons">remove_red_eye</i></a>';
                    $actions .= '<form action="'.route("backoffice.survey_response.destroy", [$survey, $response]).'" method="POST" style="display:inline;" onsubmit="return confirm(\'¿Seguro de eliminar?\');">';
                    $actions .= csrf_field();
                    $actions .= method_field('DELETE');
                    $actions .= '<button type="submit" class="btn btn-small red text-white" title="Eliminar"><i class="material-icons">delete</i></button>';
                    $actions .= '</form>';
                    $actions .= '</div>';
                    return $actions;
                })
                ->rawColumns(['action'])
                ->make(true);
        }

        return view('theme.backoffice.pages.survey_response.index', compact('survey'));
    }

    public function show(Survey $survey, SurveyResponse $survey_response)
    {
        $this->authorize('index', User::class);
        $answers = $survey_response->answers()->with('question')->get();
        return view('theme.backoffice.pages.survey_response.show', compact('survey', 'survey_response', 'answers'));
    }

    public function destroy(Survey $survey, SurveyResponse $survey_response)
    {
        $this->authorize('index', User::class);
        $survey_response->delete();
        alert()->success('Éxito', 'Respuesta eliminada');
        return redirect()->route('backoffice.survey_response.index', $survey);
    }
}
