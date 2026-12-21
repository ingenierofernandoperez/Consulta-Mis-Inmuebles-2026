<?php

namespace App\Http\Controllers;

use App\Exports\FormExport;
use App\Imports\FormImport;
use App\Models\Form;
use App\Models\User;
use DataTables;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;

class FormController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth', 'verified']);
    }

    public function index(Request $request)
    {
        $this->authorize('index', User::class);
        Form::ensureTableExists();

        if ($request->ajax()) {
            $forms = Form::all();
            return Datatables::of($forms)->addIndexColumn()
                ->addColumn('action', function ($form) {
                    $nameEsc = e($form->name);
                    $actions = '<div class="divAcciones">';
                    $actions .= '<a href="' . route('backoffice.form.show', $form) . '" class="dt-button text-black">Ver</a>';
                    $actions .= '<a href="' . route('backoffice.form.edit', $form) . '" class="dt-button text-black">Editar</a>';
                    $actions .= '<a href="javascript:void(0)" data-name="' . $nameEsc . '" data-id="' . $form->id . '" class="dt-button text-black botonEliminar">Eliminar</a>';
                    $actions .= '</div>';
                    return $actions;
                })
                ->rawColumns(['action'])
                ->make(true);
        }

        return view('theme.backoffice.pages.form.index');
    }

    public function create()
    {
        $this->authorize('index', User::class);
        Form::ensureTableExists();
        return view('theme.backoffice.pages.form.create');
    }

    public function store(Request $request)
    {
        $this->authorize('index', User::class);
        Form::ensureTableExists();

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'symbol' => 'nullable|string|max:60',
            'active' => 'nullable|in:Si,No',
        ]);

        $form = Form::create([
            'name' => $validated['name'],
            'symbol' => $validated['symbol'] ?? null,
            'active' => $validated['active'] ?? 'Si',
        ]);

        alert()->success('Éxito', 'El formulario se ha creado correctamente.');
        return redirect()->route('backoffice.form.show', $form);
    }

    public function show(Form $form)
    {
        $this->authorize('index', User::class);
        return view('theme.backoffice.pages.form.show', [
            'form' => $form,
        ]);
    }

    public function edit(Form $form)
    {
        $this->authorize('index', User::class);
        return view('theme.backoffice.pages.form.edit', [
            'form' => $form,
        ]);
    }

    public function update(Request $request, Form $form)
    {
        $this->authorize('index', User::class);

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'symbol' => 'nullable|string|max:60',
            'active' => 'nullable|in:Si,No',
        ]);

        $form->update([
            'name' => $validated['name'],
            'symbol' => $validated['symbol'] ?? $form->symbol,
            'active' => $validated['active'] ?? 'Si',
        ]);

        alert()->success('Éxito', 'El formulario se ha actualizado correctamente.');
        return redirect()->route('backoffice.form.show', $form);
    }

    public function destroy(Request $request, Form $form)
    {
        $this->authorize('index', User::class);
        $form->delete();

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json(['success' => true, 'message' => 'Formulario eliminado exitosamente.'], 200);
        }
        alert()->success('Éxito', 'Formulario eliminado exitosamente.');
        return redirect()->route('backoffice.form.index');
    }

    public function restore(Request $request)
    {
        Form::ensureTableExists();
        return \App\Support\BackofficeCrudHelper::renderRestoreView(
            Form::class,
            'Formularios Web',
            'backoffice.form.index',
            'backoffice.form.make_restore'
        );
    }

    public function make_restore(Request $request, $id = null)
    {
        return \App\Support\BackofficeCrudHelper::handleMakeRestore(
            $request,
            Form::class,
            'backoffice.form.index',
            'Formularios Web',
            $id
        );
    }

    public function import(Request $request)
    {
        $this->authorize('index', User::class);
        return view('theme.backoffice.pages.form.import');
    }

    public function make_import(Request $request)
    {
        $this->authorize('index', User::class);
        $request->validate(['excel' => 'required|file|mimes:xlsx,xls,csv']);
        Excel::import(new FormImport, $request->file('excel'));
        alert()->success('Éxito', 'Formularios importados correctamente.');
        return redirect()->route('backoffice.form.index');
    }

    public function export(Request $request)
    {
        $this->authorize('index', User::class);
        Form::ensureTableExists();
        return Excel::download(new FormExport, 'Formularios_Web.xlsx');
    }

    public function print()
    {
        return redirect()->route('backoffice.form.index', ['auto_print' => 1]);
    }
}
