<?php

namespace App\Http\Controllers;
use App\Models\Invoice;
use App\Models\Speciality;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;

class AjaxController extends Controller
{
    public function user_speciality(Request $request)
    {
    	if($request->ajax()) {
    		$speciality = Speciality::findOrFail($request->speciality);
    		$users = $speciality->users;
    		return response()->json($users);
    	}
    }

    public function invoice_info(Request $request)
    {
    	if($request->ajax())
    	{
    		$invoice = Invoice::findOrFail($request->invoice_id);
    		$invoice_metas = $invoice->metas;
    		return response()->json([
    			'invoice' => $invoice,
    			'agente' => $invoice->agente('No aplica'),
    			'concept' => $invoice->concept(),
    		]);
    	}
    }

    public function disable_dates(Request $request)
    {
        if($request->ajax()){
            $user = User::findOrFail($request->agente);
            return response()->json([
                'disable_dates' => $user->manual_disabled_dates(),
                'days_off' => $user->days_off(),
            ]);
        }
    }

    public function disable_times(Request $request)
    {
        if($request->ajax()){
            // Detemrinar el usuario
            $user = User::findOrFail($request->agente);

            // Determinar el día
            $date = Carbon::parse($request->date);
            $day = $date->dayOfWeek + 1;

            //Arreglo de horarios
            $hours = json_decode($user->hours(), true);

            return response()->json([
                'hours' => $hours,
                'day' => $day
            ]);
        }
    }
}
