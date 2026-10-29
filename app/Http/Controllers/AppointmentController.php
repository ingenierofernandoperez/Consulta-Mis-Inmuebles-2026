<?php

namespace App\Http\Controllers;
use App\Models\Appointment;
use App\Models\Invoice;
use App\Models\User;
use App\Exports\AppointmentExport;
use App\Imports\AppointmentImport;
use Maatwebsite\Excel\Facades\Excel;
use App\Http\Requests\Appointment\StoreRequest;
use App\Http\Requests\Appointment\UpdateRequest;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Input;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Http\Request;

class AppointmentController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth', 'verified']);
    }

    public function viewany()
    {
        //
    }
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $this->authorize('index', Appointment::class);
        return view('theme.backoffice.pages.appointment.index', [
            'appointments' => Appointment::all(),
            'invoices' => Invoice::all(),
            'users' => User::all(),
        ]);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $this->authorize('create', Appointment::class);
        return view('theme.backoffice.pages.appointment.create', [
            'appointments' => Appointment::all(),
            'invoices' => Invoice::all(),
            'users' => User::all(),
        ]);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(StoreRequest $request, Appointment $appointment)
    {
        $appointment = $appointment->store($request, $appointment);
        return redirect()->route('backoffice.appointment.show', $appointment);
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Appointment  $appointment
     * @return \Illuminate\Http\Response
     */
    public function show(Appointment $appointment)
    {
        $this->authorize('view', $appointment);
        return view('theme.backoffice.pages.appointment.show', [
            'appointment' => $appointment,
            'invoices' => Invoice::all(),
            'users' => User::all(),
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Appointment  $appointment
     * @return \Illuminate\Http\Response
     */
    public function edit(Appointment $appointment)
    {
        $this->authorize('update', $appointment);
        return view('theme.backoffice.pages.appointment.edit', [
            'appointment' => $appointment,
            'invoices' => Invoice::all(),
            'users' => User::all(),
        ]);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Appointment  $appointment
     * @return \Illuminate\Http\Response
     */
    public function update(UpdateRequest $request, Appointment $appointment)
    {
        $appointment->my_update($request);
        return redirect()->route('backoffice.appointment.show',$appointment);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Appointment  $appointment
     * @return \Illuminate\Http\Response
     */
    public function destroy(Appointment $appointment)
    {
        $this->authorize('delete', $appointment);
        $appointment->delete();
        alert('Éxito','Cita eliminada', 'success')->showConfirmButton();
        return redirect()->route('backoffice.appointment.index');
    }

    public function restore(Appointment $appointment)
    {
        //
    }

    public function forcedelete(Appointment $appointment)
    {
        //
    }

    public function print(Appointment $appointment)
    {
        //
    }

    public function import(Request $request, User $user)
    {
        $this->authorize('import', $user);
        return view('theme.backoffice.pages.appointment.import');
    }

    public function make_import(Request $request, User $user)
    {
        $this->authorize('import', $user);
        Excel::import(new AppointmentImport, $request->file('excel'));
        return redirect()->route('backoffice.appointment.index');
        alert('Éxito','Citas importadas','success');
    }

    public function export(Request $request, User $user)
    {
        $this->authorize('export', $user);
        return Excel::download(new AppointmentExport, 'Eventos.xlsx');
        return redirect()->route('back-office.appointment.index');
        alert('Éxito','Citas exportadas','success');
    }
}
