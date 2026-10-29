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
                    $btn = "<a href=".route('backoffice.categorypost.show', $categorypost)."><i class='material-icons green-text' title='Ver'>remove_red_eye</i></a>
                        <a href=".route('backoffice.categorypost.edit', $categorypost)."><i class='material-icons black-text' title='Editar'>edit</i></a>
                        <a href='javascript:void(0);' onclick='enviar_formulario();'><i class='material-icons red-text sweet-5' title='Eliminar'>delete</i></a>";
                    return $btn;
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
    public function store(StoreRequest $request, CategoryPost $category)
    {
        $category = $category->store($request);
        if ($request->hasFile('image'))
        {
            $image = $request->file('image');
            $namePhoto = $request->slug.'.'.$image->getClientOriginalExtension();
            $routeImagePhoto = 'images/categories/images/';
            $userPhoto = $image->move($routeImagePhoto, $namePhoto);
            Image::make($userPhoto)->resize(null, 200, function ($constraint) {
                $constraint->aspectRatio();
                $constraint->upsize();
            })->save($userPhoto);
            $category->image = $namePhoto;
        }
        $category->save();
        alert()->success('Éxito','La categoría se ha creado.');
        return redirect()->route('backoffice.categorypost.show', $category);
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\CategoryPost  $category
     * @return \Illuminate\Http\Response
     */
    public function show(CategoryPost $category)
    {
        $this->authorize('view',$category);
        return view('theme.backoffice.pages.categorypost.show', [
            'category' => $category,
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\CategoryPost  $category
     * @return \Illuminate\Http\Response
     */
    public function edit(CategoryPost $category)
    {
        $this->authorize('update', $category);
        return view('theme.backoffice.pages.categorypost.edit', [
            'category' => $category,
        ]);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\CategoryPost  $category
     * @return \Illuminate\Http\Response
     */
    public function update(UpdateRequest $request, CategoryPost $category)
    {
        $category->my_update($request);
        if ($request->hasFile('image'))
        {
            $image = $request->file('image');
            $namePhoto = $request->slug.'.'.$image->getClientOriginalExtension();
            $routeImagePhoto = 'images/categories/images/';
            $userPhoto = $image->move($routeImagePhoto, $namePhoto);
            Image::make($userPhoto)->resize(null, 200, function ($constraint) {
                $constraint->aspectRatio();
                $constraint->upsize();
            })->save($userPhoto);
            $category->image = $namePhoto;
        }
        $category->update();
        alert()->success('Éxito','La categoría se ha actualizado.');
        return redirect()->route('backoffice.categorypost.show', $category);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\CategoryPost  $category
     * @return \Illuminate\Http\Response
     */
    public function destroy(CategoryPost $category)
    {
        $this->authorize('delete', $category);
        $category->delete();
        return redirect()->route('backoffice.categorypost.index');
    }

    public function restore(CategoryPost $category, User $user)
    {
        $this->authorize('restore', $user);
        return view('backoffice.categorypost.restore', [
            'categories' => CategoryPost::onlyTrashed()->get(),
        ]);
    }

    public function make_restore(CategoryPost $category, User $user)
    {
        $this->authorize('make-restore-category', $user);
        $category->restore();
        alert('Éxito','Categoria restaurada','success');
        return redirect()->route('backoffice.categorypost.index');
    }

    public function forcedelete(CategoryPost $category)
    {
        //
    }

    public function print(CategoryPost $category)
    {
        //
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
