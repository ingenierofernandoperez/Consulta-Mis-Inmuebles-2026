<?php

namespace App\Http\Controllers;
use App\Models\User;
use App\Models\Appointment;
use App\Models\Invoice;
use App\Models\Speciality;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Input;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Http\Request;

class AgenteController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth', 'verified']);
    }

    public function schedule()
    {
    	return view('theme.frontoffice.pages.user.agente.schedule',[
            'user' => user(),
            'specialities' => Speciality::all(),
        ]);
    }

    public function store_schedule(Request $request, Appointment $appointment, Invoice $invoice)
    {
        $invoice = $invoice->store($request);
        $appointment = $appointment->store($request, $invoice);
        alert('Éxito', 'Evento creado', 'success')->showConfirmButton();
        return redirect()->route('frontoffice.agente.appointments');
    }

    public function back_schedule(User $user)
    {
        return view('theme.backoffice.pages.user.agente.schedule',  [
            'user' => $user,
            'specialities' => Speciality::all(),
        ]);
    }

    // Ver si se puede unificar los metodos de store_schedule y store_back_schedule

    public function store_back_schedule(Request $request, User $user, Appointment $appointment, Invoice $invoice)
    {
        $invoice = $invoice->store($request);
        $appointment = $appointment->store($request, $invoice);
        alert('Éxito', 'Evento creado', 'success')->showConfirmButton();
        return redirect()->route('backoffice.user.show', $user);
    }

    public function appointments()
    {
    	return view('theme.frontoffice.pages.user.agente.appointments', [
            'appointments' => user()->appointments->sortBy('date'),
        ]);
    }

    public function back_appointments(User $user)
    {
        $user = User::auth();
        if($user->has_role(config('app.cliente_role')))
        {
            $appointments = $user->appointments->where('cliente_id', $user->id)->sortBy('date');
        }
        else
        {
            $appointments = $user->appointments->sortBy('date');
        }
        return view('theme.backoffice.pages.user.agente.appointments',  [
            'user' => $user,
            'appointments' => $appointments
        ]);
    }

    public function show_appointments()
    {
        $appointments_collection = Appointment::all();
        $appointments = [];
        foreach ($appointments_collection as $key => $appointment)
        {
            $appointments[] = [
                'title' => $appointment->user->name.' evento con '.$appointment->cliente()->name,
                'start' => $appointment->date->format('Y-m-d\TH:i:s'),
                'url' => route('backoffice.agente.appointments.edit', [$appointment->user, $appointment])
            ];
        }
        return view('theme.backoffice.pages.appointment.show',[
            'appointments' => json_encode($appointments)
        ]);
    }

    public function show_cliente_appointments(User $user)
    {
        $this->authorize('view_appointments_calendar', $user);
        $appointments_collection = Appointment::where('cliente_id', $user->id)->get();
        $appointments = [];
        foreach ($appointments_collection as $key => $appointment)
        {
            $appointments[] = [
                'title' => $appointment->user->name.' evento con '.$appointment->cliente()->name,
                'start' => $appointment->date->format('Y-m-d\TH:i:s'),
                'url' => route('backoffice.agente.appointments.edit', [$appointment->user, $appointment])
            ];
        }
        return view('theme.backoffice.pages.appointment.show',[
            'user' => $user,
            'appointments' => json_encode($appointments)
        ]);
    }

    public function back_appointments_edit(User $user, Appointment $appointment)
    {
        $this->authorize('edit_back_appointment',$appointment);
        return view('theme.backoffice.pages.user.agente.appointment_edit',[
            'user' => $user,
            'appointment' => $appointment
        ]);
    }

    public function back_appointments_update(Request $request, User $user, Appointment $appointment)
    {
        $appointment->my_update($request);
        alert('Éxito', 'Evento actualizado', 'success')->showConfirmButton();
        return redirect()->route('backoffice.user.show', $user);
    }

    public function prescriptions()
    {
    	return view('theme.frontoffice.pages.user.agente.prescriptions');
    }

    public function invoices()
    {
    	return view('theme.frontoffice.pages.user.agente.invoices', [
            'invoices' => user()->invoices,
        ]);
    }

    public function back_invoice(User $user)
    {
        return view('theme.backoffice.pages.user.agente.invoices',  [
            'user' => $user,
            'invoices' => $user->invoices
        ]);
    }

    public function back_invoice_edit(User $user, Invoice $invoice)
    {
        $this->authorize('edit_back_invoice',$invoice);
        return view('theme.backoffice.pages.invoice.edit',[
            'user' => $user,
            'invoice' => $invoice
        ]);
    }

    public function back_invoice_update(Request $request, User $user, Invoice $invoice)
    {
        $this->authorize('edit_back_invoice',$invoice);
        $invoice->my_update($request);
        alert('Éxito', 'Factura actualizada', 'success')->showConfirmButton();
        return redirect()->route('backoffice.user.show', $user);
    }
}
