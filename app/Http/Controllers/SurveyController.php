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
        if (!$request->ajax()) {
            \App\Services\RealEstateSurveyCatalog::syncCatalog(false);
        }
        if ($request->ajax()) {
            $surveys = Survey::withCount(['questions', 'responses'])->orderBy('id', 'DESC')->get();
            return DataTables::of($surveys)->addIndexColumn()
                ->addColumn('stats', function($survey) {
                    return '<span style="display:inline-flex;gap:6px;flex-wrap:wrap;justify-content:center;">'
                        . '<span style="background:#eff6ff;color:#1d4ed8;padding:3px 9px;border-radius:999px;font-size:11.5px;font-weight:700;">' . (int) $survey->questions_count . ' preguntas</span>'
                        . '<span style="background:#f0fdf4;color:#15803d;padding:3px 9px;border-radius:999px;font-size:11.5px;font-weight:700;">' . (int) $survey->responses_count . ' respuestas</span>'
                        . '</span>';
                })
                ->addColumn('action', function($survey){
                    $actions = '<div class="divAcciones">';
                    $actions .= '<a href="'.url('encuestas/' . $survey->slug).'" target="_blank" class="btn btn-small teal darken-2 text-white" style="margin-right: 3px;" title="Ver en Sitio Web"><i class="material-icons">open_in_new</i></a>';
                    $actions .= '<a href="'.route("backoffice.survey_response.index", $survey).'" class="btn btn-small green text-white" style="margin-right: 3px;" title="Ver Resultados"><i class="material-icons">assessment</i></a>';
                    $actions .= '<a href="'.route("backoffice.survey.show", $survey).'" class="btn btn-small blue text-white" style="margin-right: 3px;" title="Ver / Preguntas"><i class="material-icons">help_outline</i></a>';
                    $actions .= '<a href="'.route("backoffice.survey.edit", $survey).'" class="btn btn-small orange text-white" style="margin-right: 3px;" title="Editar"><i class="material-icons">edit</i></a>';
                    $actions .= '<a href="javascript:void(0)" data-name="'.$survey->name.'" data-id="'.$survey->id.'" class="btn btn-small red text-white botonEliminar" title="Eliminar"><i class="material-icons">delete</i></a>';
                    $actions .= '</div>';
                    return $actions;
                })
                ->rawColumns(['stats', 'action'])
                ->make(true);
        }
        $totalSurveys = Survey::count();
        $activeSurveys = Survey::where('active', 'Si')->count();
        $totalResponses = \App\Models\SurveyResponse::count();
        return view('theme.backoffice.pages.survey.index', compact('totalSurveys', 'activeSurveys', 'totalResponses'));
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

    public function seedDefaults()
    {
        $this->authorize('create', User::class);
        $sync = \App\Services\RealEstateSurveyCatalog::syncCatalog(true);
        $extra = Survey::seedRecommended(false);
        $totalCreated = (int) ($sync['created'] ?? 0) + (int) $extra;
        $editedNote = !empty($sync['edited_sdsdsds']) ? ' Además se corrigió la encuesta de prueba [sdsdsds].' : '';
        if ($totalCreated > 0 || !empty($sync['edited_sdsdsds'])) {
            alert()->success('¡Catálogo sincronizado!', "Se cargaron {$totalCreated} encuestas inmobiliarias nuevas ({$sync['total']} totales en el portal).{$editedNote}");
        } else {
            alert()->info('Catálogo completo', "Todas las encuestas inmobiliarias sugeridas ya están cargadas ({$sync['total']} en total).");
        }
        return redirect()->route('backoffice.survey.index');
    }
}
