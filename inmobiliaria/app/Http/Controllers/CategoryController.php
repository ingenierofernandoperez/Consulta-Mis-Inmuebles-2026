<?php

namespace App\Http\Controllers;
use App\Models\User;
use App\Models\Category;
use App\Exports\CategoryExport;
use App\Imports\CategoryImport;
use Maatwebsite\Excel\Facades\Excel;
use App\Http\Requests\Category\StoreRequest;
use App\Http\Requests\Category\UpdateRequest;
use Illuminate\Http\Request;
use Intervention\Image\Facades\Image;
use DataTables;

class CategoryController extends Controller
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
    public function index(Request $request)
    {
        $this->authorize('index', User::class);
        if ($request->ajax()) {
            $categories = Category::all();
            return Datatables::of($categories)->addIndexColumn()
                ->addColumn('action', function($category){
                    $actions = '<div class="divAcciones">';
                    $actions .= '<a href="'.route("backoffice.category.show", $category).'" data-category="'.$category.'" data-code="'.$category->code.'" data-id="'.$category->id.'" class="dt-button text-black">Ver</a>';
                    $actions .= '<a href="'.route("backoffice.category.edit", $category).'" data-category="'.$category.'" data-code="'.$category->code.'" data-id="'.$category->id.'" class="dt-button text-black">Editar</a>';
                    $actions .= '<a href="javascript:void(0)" data-name="'.$category->name.'" data-category="'.$category.'" data-id="'.$category->id.'" class="dt-button text-black botonEliminar">Eliminar</a>';
                    $actions .= '</div>';
                    return $actions;
                })
                ->rawColumns(['action'])
                ->make(true);
        }
        return view('theme.backoffice.pages.category.index');
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $this->authorize('create',Category::class);
        return view('theme.backoffice.pages.category.create');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(StoreRequest $request, Category $category)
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
        return redirect()->route('backoffice.category.show', $category);
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Category  $category
     * @return \Illuminate\Http\Response
     */
    public function show(Category $category)
    {
        $this->authorize('view',$category);
        return view('theme.backoffice.pages.category.show', [
            'category' => $category,
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Category  $category
     * @return \Illuminate\Http\Response
     */
    public function edit(Category $category)
    {
        $this->authorize('update', $category);
        return view('theme.backoffice.pages.category.edit', [
            'category' => $category,
        ]);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Category  $category
     * @return \Illuminate\Http\Response
     */
    public function update(UpdateRequest $request, Category $category)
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
        return redirect()->route('backoffice.category.show', $category);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Category  $category
     * @return \Illuminate\Http\Response
     */
    public function destroy(Category $category)
    {
        $this->authorize('delete', $category);
        $category->delete();
        return response()->json(['success' => true, 'message' => "Categoría eliminada exitosamente."], 200);
    }

    public function restore(Category $category, User $user)
    {
        $this->authorize('restore', $user);
        return view('backoffice.category.restore', [
            'categories' => Category::onlyTrashed()->get(),
        ]);
    }

    public function make_restore(Category $category, User $user)
    {
        $this->authorize('make-restore-category', $user);
        $category->restore();
        alert('Éxito','Categoria restaurada','success');
        return redirect()->route('backoffice.category.index');
    }

    public function forcedelete(Category $category)
    {
        //
    }

    public function print(Category $category)
    {
        //
    }

    public function export(Request $request, User $user)
    {
        $this->authorize('export', $user);
        return Excel::download(new CategoryExport, 'Categorías.xlsx');
        return redirect()->route('backoffice.category.index');
        alert('Éxito','Categorías exportadas','success');
    }

    public function import(Request $request, User $user)
    {
        $this->authorize('import', $user);
        return view('theme.backoffice.pages.category.import');
    }

    public function make_import(Request $request, User $user)
    {
        $this->authorize('import', $user);
        Excel::import(new CategoryImport, $request->file('excel'));
        return redirect()->route('backoffice.category.index');
        alert('Éxito','Categorías importadas','success');
    }
}
