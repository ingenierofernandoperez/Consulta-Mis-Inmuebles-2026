<?php

namespace App\Http\Controllers;

use App\Models\Pqrsf;
use Illuminate\Http\Request;
use DataTables;
use App\Models\User;

class PqrsfController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth']);
    }

    public function index(Request $request)
    {
        if ($request->ajax()) {
            $pqrsfs = Pqrsf::select('id', 'type', 'name', 'email', 'subject', 'status', 'created_at');
            return Datatables::of($pqrsfs)->addIndexColumn()
                ->addColumn('action', function($pqrsf){
                    $actions = '<div class="divAcciones">';
                    $actions .= '<a href="'.route("backoffice.pqrsf.show", $pqrsf).'" class="dt-button text-black"><i class="material-icons" style="font-size: 15px;">remove_red_eye</i></a>';
                    $actions .= '<a href="'.route("backoffice.pqrsf.edit", $pqrsf).'" class="dt-button text-black"><i class="material-icons" style="font-size: 15px;">edit</i></a>';
                    $actions .= '</div>';
                    return $actions;
                })
                ->rawColumns(['action'])
                ->make(true);
        }
        return view('theme.backoffice.pages.pqrsf.index');
    }

    public function show(Pqrsf $pqrsf)
    {
        return view('theme.backoffice.pages.pqrsf.show', compact('pqrsf'));
    }

    public function edit(Pqrsf $pqrsf)
    {
        return view('theme.backoffice.pages.pqrsf.edit', compact('pqrsf'));
    }

    public function update(Request $request, Pqrsf $pqrsf)
    {
        $request->validate([
            'status' => 'required|in:Pendiente,En Proceso,Resuelto',
        ]);

        $pqrsf->update(['status' => $request->status]);
        
        return redirect()->route('backoffice.pqrsf.index')->with('success', 'Estado de la PQRSF actualizado exitosamente.');
    }
}
