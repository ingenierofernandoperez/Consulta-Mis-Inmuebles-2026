<?php

namespace App\Http\Controllers;
use App\Models\User;
use App\Models\CategoryPost;
use App\Exports\CategoryPostExport;
use App\Imports\CategoryPostImport;
use Maatwebsite\Excel\Facades\Excel;
use App\Http\Requests\CategoryPost\StoreRequest;
use App\Http\Requests\CategoryPost\UpdateRequest;
use Illuminate\Http\Request;
use Intervention\Image\Facades\Image;
use DataTables;

class CategoryPostController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth', 'verified']);
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */

    public function viewany()
    {
        //
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request, CategoryPost $categorypost)
    {
        $this->authorize('index', User::class);
        if ($request->ajax()) {
            $categoryposts = CategoryPost::all();
            return Datatables::of($categoryposts)->addIndexColumn()
                ->addColumn('action', function($categorypost){
                    $nameEsc = e($categorypost->name);
                    $actions = '<div class="divAcciones">';
                    $actions .= '<a href="'.route('backoffice.categorypost.show', $categorypost).'" class="dt-button text-black">Ver</a>';
                    $actions .= '<a href="'.route('backoffice.categorypost.edit', $categorypost).'" class="dt-button text-black">Editar</a>';
                    $actions .= '<a href="javascript:void(0)" data-name="'.$nameEsc.'" data-id="'.$categorypost->id.'" class="dt-button text-black botonEliminar">Eliminar</a>';
                    $actions .= '</div>';
                    return $actions;
                })
                ->rawColumns(['action'])
                ->make(true);
        }
        return view('theme.backoffice.pages.categorypost.index');
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $this->authorize('create',CategoryPost::class);
        return view('theme.backoffice.pages.categorypost.create');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(StoreRequest $request, CategoryPost $categorypost)
    {
        $categorypost = $categorypost->store($request);
        if ($request->hasFile('image'))
        {
            $image = $request->file('image');
            $namePhoto = ($categorypost->slug ?: \Illuminate\Support\Str::slug($categorypost->name)).'.'.$image->getClientOriginalExtension();
            $routeImagePhoto = 'images/categories/images/';
            $userPhoto = $image->move($routeImagePhoto, $namePhoto);
            \App\Support\BackofficeCrudHelper::safeResize($userPhoto, null, 200);
            $categorypost->image = $namePhoto;
        }
        $categorypost->save();
        alert()->success('Éxito','La categoría de noticias se ha creado.');
        return redirect()->route('backoffice.categorypost.show', $categorypost);
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\CategoryPost  $categorypost
     * @return \Illuminate\Http\Response
     */
    public function show(CategoryPost $categorypost)
    {
        $this->authorize('view',$categorypost);
        return view('theme.backoffice.pages.categorypost.show', [
            'categorypost' => $categorypost,
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\CategoryPost  $categorypost
     * @return \Illuminate\Http\Response
     */
    public function edit(CategoryPost $categorypost)
    {
        $this->authorize('update', $categorypost);
        return view('theme.backoffice.pages.categorypost.edit', [
            'categorypost' => $categorypost,
        ]);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\CategoryPost  $categorypost
     * @return \Illuminate\Http\Response
     */
    public function update(UpdateRequest $request, CategoryPost $categorypost)
    {
        $categorypost->my_update($request);
        if ($request->hasFile('image'))
        {
            $image = $request->file('image');
            $namePhoto = ($categorypost->slug ?: \Illuminate\Support\Str::slug($categorypost->name)).'.'.$image->getClientOriginalExtension();
            $routeImagePhoto = 'images/categories/images/';
            $userPhoto = $image->move($routeImagePhoto, $namePhoto);
            \App\Support\BackofficeCrudHelper::safeResize($userPhoto, null, 200);
            $categorypost->image = $namePhoto;
        }
        $categorypost->update();
        alert()->success('Éxito','La categoría de noticias se ha actualizado.');
        return redirect()->route('backoffice.categorypost.show', $categorypost);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\CategoryPost  $categorypost
     * @return \Illuminate\Http\Response
     */
    public function destroy(Request $request, CategoryPost $categorypost)
    {
        $this->authorize('delete', $categorypost);
        $categorypost->delete();
        if ($request->ajax() || $request->wantsJson()) {
            return response()->json(['success' => true, 'message' => 'Categoría de noticias eliminada exitosamente.'], 200);
        }
        return redirect()->route('backoffice.categorypost.index');
    }

    public function restore(Request $request)
    {
        return \App\Support\BackofficeCrudHelper::renderRestoreView(\App\Models\CategoryPost::class, 'Categorías de Noticias', 'backoffice.categorypost.index', 'backoffice.categorypost.make_restore');
    }

    public function make_restore(Request $request, $id = null)
    {
        return \App\Support\BackofficeCrudHelper::handleMakeRestore($request, \App\Models\CategoryPost::class, 'backoffice.categorypost.index', 'Categorías de Noticias', $id);
    }

    public function forcedelete(CategoryPost $category)
    {
        //
    }

    public function print()
    {
        return redirect()->route('backoffice.categorypost.index', ['auto_print' => 1]);
    }

    public function export(Request $request, User $user)
    {
        $this->authorize('export', $user);
        return Excel::download(new CategoryPostExport, 'Categorías.xlsx');
        return redirect()->route('backoffice.categorypost.index');
        alert('Éxito','Categorías exportadas','success');
    }

    public function import(Request $request, User $user)
    {
        $this->authorize('import', $user);
        return view('theme.backoffice.pages.categorypost.import');
    }

    public function make_import(Request $request, User $user)
    {
        $this->authorize('import', $user);
        Excel::import(new CategoryPostImport, $request->file('excel'));
        return redirect()->route('backoffice.categorypost.index');
        alert('Éxito','Categorías importadas','success');
    }
}
