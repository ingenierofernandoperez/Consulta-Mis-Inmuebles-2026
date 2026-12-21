<?php

namespace App\Http\Controllers;
use App\Models\User;
use App\Models\TypeNotification;
use App\Exports\TypeNotificationExport;
use App\Imports\TypeNotificationImport;
use Maatwebsite\Excel\Facades\Excel;
use App\Http\Requests\TypeNotification\StoreRequest;
use App\Http\Requests\TypeNotification\UpdateRequest;
use Illuminate\Http\Request;
use DataTables;

class TypeNotificationController extends Controller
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
            $data = TypeNotification::all();
            return Datatables::of($data)->addIndexColumn()
                ->addColumn('action', function($row){
                    $nameEsc = e($row->name ?? ('#' . $row->id));
                    $actions = '<div class="divAcciones">';
                    $actions .= '<a href="'.route('backoffice.typenotification.show', $row).'" class="dt-button text-black">Ver</a>';
                    $actions .= '<a href="'.route('backoffice.typenotification.edit', $row).'" class="dt-button text-black">Editar</a>';
                    $actions .= '<a href="javascript:void(0)" data-name="'.$nameEsc.'" data-id="'.$row->id.'" class="dt-button text-black botonEliminar">Eliminar</a>';
                    $actions .= '</div>';
                    return $actions;
                })
                ->rawColumns(['action'])
                ->make(true);
        }
        return view('theme.backoffice.pages.typenotification.index');
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $this->authorize('create',TypeNotification::class);
        return view('theme.backoffice.pages.typenotification.create');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(StoreRequest $request, TypeNotification $typenotification)
    {
        $typenotification = $typenotification->store($request);
        $typenotification->save();
        alert()->success('Éxito','El tipo de notificación se ha creado.');
        return redirect()->route('backoffice.typenotification.show', $typenotification);
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\TypeNotification  $typenotification
     * @return \Illuminate\Http\Response
     */
    public function show(TypeNotification $typenotification)
    {
        $this->authorize('view',$typenotification);
        return view('theme.backoffice.pages.typenotification.show', [
            'typenotification' => $typenotification,
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\TypeNotification  $typenotification
     * @return \Illuminate\Http\Response
     */
    public function edit(TypeNotification $typenotification)
    {
        $this->authorize('update', $typenotification);
        return view('theme.backoffice.pages.typenotification.edit', [
            'typenotification' => $typenotification,
        ]);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\TypeNotification  $typenotification
     * @return \Illuminate\Http\Response
     */
    public function update(UpdateRequest $request, TypeNotification $typenotification)
    {
        $typenotification->my_update($request);
        $typenotification->update();
        alert()->success('Éxito','El tipo de notificación se ha actualizado.');
        return redirect()->route('backoffice.typenotification.show', $typenotification);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\TypeNotification  $typenotification
     * @return \Illuminate\Http\Response
     */
    public function destroy(Request $request, TypeNotification $typenotification)
    {
        $this->authorize('delete', $typenotification);
        $typenotification->delete();
        if ($request->ajax() || $request->wantsJson()) {
            return response()->json(['success' => true, 'message' => 'Tipo de notificación eliminado exitosamente.'], 200);
        }
        return redirect()->route('backoffice.typenotification.index');
    }

    public function restore(Request $request)
    {
        return \App\Support\BackofficeCrudHelper::renderRestoreView(\App\Models\TypeNotification::class, 'Tipos de Notificación', 'backoffice.typenotification.index', 'backoffice.typenotification.make_restore');
    }

    public function make_restore(Request $request, $id = null)
    {
        return \App\Support\BackofficeCrudHelper::handleMakeRestore($request, \App\Models\TypeNotification::class, 'backoffice.typenotification.index', 'Tipos de Notificación', $id);
    }

    public function forcedelete(TypeNotification $typenotification)
    {
        //
    }

    public function print()
    {
        return redirect()->route('backoffice.typenotification.index', ['auto_print' => 1]);
    }

    public function export(Request $request, User $user)
    {
        $this->authorize('export', $user);
        return Excel::download(new TypeNotificationExport, 'Tipo de Notificaciones.xlsx');
        return redirect()->route('backoffice.typenotification.index');
        alert('Éxito','Tipo de notificaciones exportadas','success');
    }

    public function import(Request $request, User $user)
    {
        $this->authorize('import', $user);
        return view('theme.backoffice.pages.typenotification.import');
    }

    public function make_import(Request $request, User $user)
    {
        $this->authorize('import', $user);
        Excel::import(new TypeNotificationImport, $request->file('excel'));
        return redirect()->route('backoffice.typenotification.index');
        alert('Éxito','Tipo de notificaciones importadas','success');
    }
}
