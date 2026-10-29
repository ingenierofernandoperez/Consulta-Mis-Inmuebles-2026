<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Survey;
use App\Http\Requests\Survey\StoreRequest;
use App\Http\Requests\Survey\UpdateRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use DataTables;

class SurveyController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth', 'verified']);
    }

    public function index(Request $request)
    {
        $this->authorize('index', User::class); // using generic policy for admin access
        if ($request->ajax()) {
            $surveys = Survey::all();
            return DataTables::of($surveys)->addIndexColumn()
                ->addColumn('action', function($survey){
                    $actions = '<div class="divAcciones">';
                    $actions .= '<a href="'.route("backoffice.survey_response.index", $survey).'" class="btn btn-small green text-white" style="margin-right: 3px;" title="Ver Resultados"><i class="material-icons">bar_chart</i></a>';
                    $actions .= '<a href="'.route("backoffice.survey.show", $survey).'" class="btn btn-small blue text-white" style="margin-right: 3px;" title="Ver / Preguntas"><i class="material-icons">help_outline</i></a>';
                    $actions .= '<a href="'.route("backoffice.survey.edit", $survey).'" class="btn btn-small orange text-white" style="margin-right: 3px;" title="Editar"><i class="material-icons">edit</i></a>';
                    $actions .= '<a href="javascript:void(0)" data-name="'.$survey->name.'" data-id="'.$survey->id.'" class="btn btn-small red text-white botonEliminar" title="Eliminar"><i class="material-icons">delete</i></a>';
                    $actions .= '</div>';
                    return $actions;
                })
                ->rawColumns(['action'])
                ->make(true);
        }
        return view('theme.backoffice.pages.survey.index');
    }

    public function create()
    {
        $this->authorize('create', User::class);
        return view('theme.backoffice.pages.survey.create');
    }

    public function store(StoreRequest $request)
    {
        $survey = Survey::create([
            'name' => $request->name,
            'slug' => Str::slug($request->name),
            'description' => $request->description,
            'active' => $request->active ?? 'Si',
        ]);
        alert()->success('Éxito','La encuesta se ha creado.');
        return redirect()->route('backoffice.survey.show', $survey);
    }

    public function show(Survey $survey)
    {
        $this->authorize('index', User::class);
        $questions = $survey->questions()->orderBy('order', 'asc')->get();
        return view('theme.backoffice.pages.survey.show', compact('survey', 'questions'));
    }

    public function edit(Survey $survey)
    {
        $this->authorize('index', User::class);
        return view('theme.backoffice.pages.survey.edit', compact('survey'));
    }

    public function update(UpdateRequest $request, Survey $survey)
    {
        $survey->update([
            'name' => $request->name,
            'slug' => Str::slug($request->name),
            'description' => $request->description,
            'active' => $request->active ?? 'Si',
        ]);
        alert()->success('Éxito','La encuesta se ha actualizado.');
        return redirect()->route('backoffice.survey.index');
    }

    public function destroy(Survey $survey)
    {
        $this->authorize('index', User::class);
        $survey->delete();
        alert()->success('Éxito', 'Encuesta eliminada');
        return redirect()->route('backoffice.survey.index');
    }
}
