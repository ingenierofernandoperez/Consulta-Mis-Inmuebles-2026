<?php

namespace App\Http\Controllers;

use App\Exports\TagPostExport;
use App\Imports\TagPostImport;
use App\Models\TagPost;
use App\Models\User;
use DataTables;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Maatwebsite\Excel\Facades\Excel;

class TagPostController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth', 'verified']);
    }

    public function index(Request $request)
    {
        $this->authorize('index', User::class);
        TagPost::ensureTableExists();

        if ($request->ajax()) {
            $tags = TagPost::all();
            return Datatables::of($tags)->addIndexColumn()
                ->addColumn('action', function ($tagpost) {
                    $nameEsc = e($tagpost->name);
                    $actions = '<div class="divAcciones">';
                    $actions .= '<a href="' . route('backoffice.tagpost.show', $tagpost) . '" class="dt-button text-black">Ver</a>';
                    $actions .= '<a href="' . route('backoffice.tagpost.edit', $tagpost) . '" class="dt-button text-black">Editar</a>';
                    $actions .= '<a href="javascript:void(0)" data-name="' . $nameEsc . '" data-id="' . $tagpost->id . '" class="dt-button text-black botonEliminar">Eliminar</a>';
                    $actions .= '</div>';
                    return $actions;
                })
                ->rawColumns(['action'])
                ->make(true);
        }

        return view('theme.backoffice.pages.tagpost.index');
    }

    public function create()
    {
        $this->authorize('index', User::class);
        TagPost::ensureTableExists();
        return view('theme.backoffice.pages.tagpost.create');
    }

    public function store(Request $request)
    {
        $this->authorize('index', User::class);
        TagPost::ensureTableExists();

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'slug' => 'nullable|string|max:255',
            'active' => 'nullable|in:Si,No',
        ]);

        $tagpost = TagPost::create([
            'name' => $validated['name'],
            'slug' => !empty($validated['slug']) ? Str::slug($validated['slug'], '-') : Str::slug($validated['name'], '-'),
            'active' => $validated['active'] ?? 'Si',
        ]);

        alert()->success('Éxito', 'La etiqueta de noticia se ha creado correctamente.');
        return redirect()->route('backoffice.tagpost.show', $tagpost);
    }

    public function show(TagPost $tagpost)
    {
        $this->authorize('index', User::class);
        return view('theme.backoffice.pages.tagpost.show', [
            'tagpost' => $tagpost,
        ]);
    }

    public function edit(TagPost $tagpost)
    {
        $this->authorize('index', User::class);
        return view('theme.backoffice.pages.tagpost.edit', [
            'tagpost' => $tagpost,
        ]);
    }

    public function update(Request $request, TagPost $tagpost)
    {
        $this->authorize('index', User::class);

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'slug' => 'nullable|string|max:255',
            'active' => 'nullable|in:Si,No',
        ]);

        $tagpost->update([
            'name' => $validated['name'],
            'slug' => !empty($validated['slug']) ? Str::slug($validated['slug'], '-') : Str::slug($validated['name'], '-'),
            'active' => $validated['active'] ?? 'Si',
        ]);

        alert()->success('Éxito', 'La etiqueta de noticia se ha actualizado correctamente.');
        return redirect()->route('backoffice.tagpost.show', $tagpost);
    }

    public function destroy(Request $request, TagPost $tagpost)
    {
        $this->authorize('index', User::class);
        $tagpost->delete();

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json(['success' => true, 'message' => 'Etiqueta eliminada exitosamente.'], 200);
        }
        alert()->success('Éxito', 'Etiqueta eliminada exitosamente.');
        return redirect()->route('backoffice.tagpost.index');
    }

    public function restore(Request $request)
    {
        TagPost::ensureTableExists();
        return \App\Support\BackofficeCrudHelper::renderRestoreView(
            TagPost::class,
            'Etiquetas de Noticias',
            'backoffice.tagpost.index',
            'backoffice.tagpost.make_restore'
        );
    }

    public function make_restore(Request $request, $id = null)
    {
        return \App\Support\BackofficeCrudHelper::handleMakeRestore(
            $request,
            TagPost::class,
            'backoffice.tagpost.index',
            'Etiquetas de Noticias',
            $id
        );
    }

    public function import(Request $request)
    {
        $this->authorize('index', User::class);
        return view('theme.backoffice.pages.tagpost.import');
    }

    public function make_import(Request $request)
    {
        $this->authorize('index', User::class);
        $request->validate(['excel' => 'required|file|mimes:xlsx,xls,csv']);
        Excel::import(new TagPostImport, $request->file('excel'));
        alert()->success('Éxito', 'Etiquetas importadas correctamente.');
        return redirect()->route('backoffice.tagpost.index');
    }

    public function export(Request $request)
    {
        $this->authorize('index', User::class);
        TagPost::ensureTableExists();
        return Excel::download(new TagPostExport, 'Etiquetas_Noticias.xlsx');
    }

    public function print()
    {
        return redirect()->route('backoffice.tagpost.index', ['auto_print' => 1]);
    }
}
