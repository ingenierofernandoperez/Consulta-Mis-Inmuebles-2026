<?php

namespace App\Http\Controllers;
use App\Models\User;
use App\Models\Status;
use App\Exports\StatusExport;
use App\Imports\StatusImport;
use Maatwebsite\Excel\Facades\Excel;
use App\Http\Requests\Status\StoreRequest;
use App\Http\Requests\Status\UpdateRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use Intervention\Image\Facades\Image;
use DataTables;

class StatusController extends Controller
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

    public function viewAny(Request $request, Status $status)
    {
        $this->authorize('viewAny', User::class);
        return view('index')->with('status', $status);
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
            $status = Status::all();
            return Datatables::of($status)->addIndexColumn()
                ->addColumn('action', function($statu){
                    $actions = '<div class="divAcciones">';
                    $actions .= '<a href="'.route("backoffice.status.show", $statu).'" data-statu="'.$statu.'" data-code="'.$statu->code.'" data-id="'.$statu->id.'" class="dt-button text-black">Ver</a>';
                    $actions .= '<a href="'.route("backoffice.status.edit", $statu).'" data-statu="'.$statu.'" data-code="'.$statu->code.'" data-id="'.$statu->id.'" class="dt-button text-black">Editar</a>';
                    $actions .= '<a href="javascript:void(0)" data-name="'.$statu->name.'" data-statu="'.$statu.'" data-id="'.$statu->id.'" class="dt-button text-black botonEliminar">Eliminar</a>';
                    $actions .= '</div>';
                    return $actions;
                })
                ->rawColumns(['action'])
                ->make(true);
        }
        return view('theme.backoffice.pages.status.index');
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $this->authorize('create',Status::class);
        return view('theme.backoffice.pages.status.create');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(StoreRequest $request, Status $status)
    {
        $status = $status->store($request);
        if ($request->hasFile('watermark'))
        {
            $watermark = $request->file('watermark');
            $namePhoto = $request->slug.'.'.$watermark->getClientOriginalExtension();
            $routeImagePhoto = 'images/status/watermarks/';
            $statusPhoto = $watermark->move($routeImagePhoto, $namePhoto);
            Image::make($statusPhoto)->resize(900, 250, function ($constraint) {
                $constraint->aspectRatio();
                $constraint->upsize();
            })->save($statusPhoto);
            $status->watermark = $namePhoto;
            $status->save();
        }
        return redirect()->route('backoffice.status.show', $status);
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Status  $status
     * @return \Illuminate\Http\Response
     */
    public function show(Status $status)
    {
        $this->authorize('view',$status);
        return view('theme.backoffice.pages.status.show', [
            'status' => $status,
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Status  $status
     * @return \Illuminate\Http\Response
     */
    public function edit(Status $status)
    {
        $this->authorize('update', $status);
        return view('theme.backoffice.pages.status.edit', [
            'status' => $status,
        ]);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Status  $status
     * @return \Illuminate\Http\Response
     */
    public function update(UpdateRequest $request, Status $status)
    {
        $status->my_update($request);
        if ($request->hasFile('watermark'))
        {
            $watermark = $request->file('watermark');
            $namePhoto = $request->slug.'.'.$watermark->getClientOriginalExtension();
            $routeImagePhoto = 'images/status/watermarks/';
            $statusPhoto = $watermark->move($routeImagePhoto, $namePhoto);
            Image::make($statusPhoto)->resize(900, 250, function ($constraint) {
                $constraint->aspectRatio();
                $constraint->upsize();
            })->save($statusPhoto);
            $status->watermark = $namePhoto;
            $status->update();
        }
        alert()->success('Éxito','El estado se ha actualizado.');
        return redirect()->route('backoffice.status.show', $status);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Status  $status
     * @return \Illuminate\Http\Response
     */
    public function destroy(Status $status)
    {
        $this->authorize('delete', $status);
        $status->delete();
        return response()->json(['success' => true, 'message' => "Estado eliminado exitosamente."], 200);
    }

    public function restore(Status $status, User $user)
    {
        $this->authorize('restore', $user);
        return view('backoffice.status.restore', [
            'status' => Status::onlyTrashed()->get(),
        ]);
    }

    public function make_restore(Status $status, User $user)
    {
        $this->authorize('make-restore-status', $user);
        $status->restore();
        alert('Éxito','Categoria restaurada','success');
        return redirect()->route('backoffice.status.index');
    }

    public function forcedelete(Status $status)
    {
        //
    }

    public function print(Status $status)
    {
        //
    }

    public function export(Request $request, User $user)
    {
        $this->authorize('export', $user);
        return Excel::download(new StatusExport, 'Estados.xlsx');
        return redirect()->route('backoffice.status.index');
        alert('Éxito','Estados exportados','success');
    }

    public function import(Request $request, User $user)
    {
        $this->authorize('import', $user);
        return view('theme.backoffice.pages.status.import');
    }

    public function make_import(Request $request, User $user)
    {
        $this->authorize('import', $user);
        Excel::import(new StatusImport, $request->file('excel'));
        return redirect()->route('backoffice.status.index');
        alert('Éxito','Estados importados','success');
    }
}
