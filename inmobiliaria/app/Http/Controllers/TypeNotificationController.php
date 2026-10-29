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
                    $btn = "<a href=".route('backoffice.typenotification.show', $row)."><i class='material-icons green-text' title='Ver'>remove_red_eye</i></a>
                        <a href=".route('backoffice.typenotification.edit', $row)."><i class='material-icons black-text' title='Editar'>edit</i></a>
                        <a href='javascript:void(0);' onclick='enviar_formulario();'><i class='material-icons red-text sweet-5' title='Eliminar'>delete</i></a>";
                    return $btn;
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
    public function destroy(TypeNotification $typenotification)
    {
        $this->authorize('delete', $typenotification);
        $typenotification->delete();
        return redirect()->route('backoffice.typenotification.index');
    }

    public function restore(TypeNotification $typenotification, User $user)
    {
        $this->authorize('restore', $user);
        return view('backoffice.typenotification.restore', [
            'typenotifications' => TypeNotification::onlyTrashed()->get(),
        ]);
    }

    public function make_restore(TypeNotification $typenotification, User $user)
    {
        $this->authorize('make-restore-typenotification', $user);
        $typenotification->restore();
        alert('Éxito','Tipo de notificación restaurada','success');
        return redirect()->route('backoffice.typenotification.index');
    }

    public function forcedelete(TypeNotification $typenotification)
    {
        //
    }

    public function print(TypeNotification $typenotification)
    {
        //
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
