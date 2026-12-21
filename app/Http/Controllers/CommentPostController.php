<?php

namespace App\Http\Controllers;
use App\Models\User;
use App\Models\CommentPost;
use App\Exports\CommentPostExport;
use App\Imports\CommentPostImport;
use Maatwebsite\Excel\Facades\Excel;
use App\Http\Requests\CommentPost\StoreRequest;
use App\Http\Requests\CommentPost\UpdateRequest;
use Illuminate\Http\Request;
use Intervention\Image\Facades\Image;
use DataTables;

class CommentPostController extends Controller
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
            $data = CommentPost::all();
            return Datatables::of($data)->addIndexColumn()
                ->addColumn('action', function($row){
                    $btn = "<a href=".route('backoffice.commentpost.show', $row)."><i class='material-icons green-text' title='Ver'>remove_red_eye</i></a>
                        <a href=".route('backoffice.commentpost.edit', $row)."><i class='material-icons black-text' title='Editar'>edit</i></a>
                        <a href='javascript:void(0);' onclick='enviar_formulario();'><i class='material-icons red-text sweet-5' title='Eliminar'>delete</i></a>";
                    return $btn;
                })
                ->rawColumns(['action'])
                ->make(true);
        }
        return view('theme.backoffice.pages.commentpost.index');
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $this->authorize('create',CommentPost::class);
        return view('theme.backoffice.pages.commentpost.create');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(StoreRequest $request, CommentPost $commentpost)
    {
        $commentpost = $commentpost->store($request);
        if ($request->hasFile('image'))
        {
            $image = $request->file('image');
            $namePhoto = $request->slug.'.'.$image->getClientOriginalExtension();
            $routeImagePhoto = 'images/categories/images/';
            $userPhoto = $image->move($routeImagePhoto, $namePhoto);
            \App\Support\BackofficeCrudHelper::safeResize($userPhoto, null, 200);
            $commentpost->image = $namePhoto;
        }
        $commentpost->save();
        alert()->success('Éxito','El Comentarios de Entrada se ha creado.');
        return redirect()->route('backoffice.commentpost.show', $commentpost);
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\CommentPost  $commentpost
     * @return \Illuminate\Http\Response
     */
    public function show(CommentPost $commentpost)
    {
        $this->authorize('view',$commentpost);
        return view('theme.backoffice.pages.commentpost.show', [
            'commentpost' => $commentpost,
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\CommentPost  $commentpost
     * @return \Illuminate\Http\Response
     */
    public function edit(CommentPost $commentpost)
    {
        $this->authorize('update', $commentpost);
        return view('theme.backoffice.pages.commentpost.edit', [
            'commentpost' => $commentpost,
        ]);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\CommentPost  $commentpost
     * @return \Illuminate\Http\Response
     */
    public function update(UpdateRequest $request, CommentPost $commentpost)
    {
        $commentpost->my_update($request);
        if ($request->hasFile('image'))
        {
            $image = $request->file('image');
            $namePhoto = $request->slug.'.'.$image->getClientOriginalExtension();
            $routeImagePhoto = 'images/categories/images/';
            $userPhoto = $image->move($routeImagePhoto, $namePhoto);
            \App\Support\BackofficeCrudHelper::safeResize($userPhoto, null, 200);
            $commentpost->image = $namePhoto;
        }
        $commentpost->update();
        alert()->success('Éxito','El Comentario de Entrada se ha actualizado.');
        return redirect()->route('backoffice.commentpost.show', $commentpost);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\CommentPost  $commentpost
     * @return \Illuminate\Http\Response
     */
    public function destroy(CommentPost $commentpost)
    {
        $this->authorize('delete', $commentpost);
        $commentpost->delete();
        return redirect()->route('backoffice.commentpost.index');
    }

    public function restore(Request $request)
    {
        return \App\Support\BackofficeCrudHelper::renderRestoreView(\App\Models\CommentPost::class, 'Comentarios de Noticias', 'backoffice.commentpost.index', 'backoffice.commentpost.make_restore');
    }

    public function make_restore(Request $request, $id = null)
    {
        return \App\Support\BackofficeCrudHelper::handleMakeRestore($request, \App\Models\CommentPost::class, 'backoffice.commentpost.index', 'Comentarios de Noticias', $id);
    }

    public function forcedelete(CommentPost $commentpost)
    {
        //
    }

    public function print()
    {
        return redirect()->route('backoffice.commentpost.index', ['auto_print' => 1]);
    }

    public function export(Request $request, User $user)
    {
        $this->authorize('export', $user);
        return Excel::download(new CommentPostExport, 'Comentarios de Entradas.xlsx');
        return redirect()->route('backoffice.commentpost.index');
        alert('Éxito','Comentarios de Entradas exportadas','success');
    }

    public function import(Request $request, User $user)
    {
        $this->authorize('import', $user);
        return view('theme.backoffice.pages.commentpost.import');
    }

    public function make_import(Request $request, User $user)
    {
        $this->authorize('import', $user);
        Excel::import(new CommentPostImport, $request->file('excel'));
        return redirect()->route('backoffice.commentpost.index');
        alert('Éxito','Comentarios de Entradas importadas','success');
    }
}
