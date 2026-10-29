<?php

namespace App\Http\Controllers;
use App\Models\User;
use App\Models\Property;
use App\Models\Category;
use App\Exports\PropertyDetailExport;
use App\Imports\PropertyDetailImport;
use Maatwebsite\Excel\Facades\Excel;
use App\Http\Requests\PropertyDetail\StoreRequest;
use App\Http\Requests\PropertyDetail\UpdateRequest;
use App\Models\City;
use App\Models\Country;
use App\Models\Attribute;
use App\Models\Condition;
use App\Models\Entity;
use App\Models\Inspection;
use App\Models\Neighborhood;
use App\Models\State;
use App\Models\Status;
use App\Models\Stratum;
use App\Models\Zone;
use Auth;
use Intervention\Image\Facades\Image;
use DataTables;
use Illuminate\Support\Facades\DB;
use App\Models\PropertyDetails;
use Illuminate\Http\Request;

class PropertyDetailsController extends Controller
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
    public function index(Request $request)
    {
        $this->authorize('index', User::class);
        if ($request->ajax()) {
            $data = PropertyDetails::all();
            return Datatables::of($data)->addIndexColumn()
                ->addColumn('action', function($row){
                    $btn = "<a href=".route('backoffice.propertydetails.show', $row)."><i class='material-icons green-text' title='Ver'>remove_red_eye</i></a>
                        <a href=".route('backoffice.propertydetails.edit', $row)."><i class='material-icons black-text' title='Editar'>edit</i></a>
                        <a href='javascript:void(0);' onclick='enviar_formulario();'><i class='material-icons red-text sweet-5' title='Eliminar'>delete</i></a>";
                    return $btn;
                })
                ->rawColumns(['action'])
                ->make(true);
        }
        return view('theme.backoffice.pages.propertydetails.index');
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create(Request $request, Property $property)
    {
        $this->authorize('create',User::class);
        return view('theme.backoffice.pages.property.create', [
            'property' => $property,
        ]);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\PropertyDetails  $propertyDetails
     * @return \Illuminate\Http\Response
     */
    public function show(PropertyDetails $propertyDetails)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\PropertyDetails  $propertyDetails
     * @return \Illuminate\Http\Response
     */
    public function edit(PropertyDetails $propertyDetails)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\PropertyDetails  $propertyDetails
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, PropertyDetails $propertyDetails)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\PropertyDetails  $propertyDetails
     * @return \Illuminate\Http\Response
     */
    public function destroy(PropertyDetails $propertyDetails)
    {
        //
    }
}
