<?php

namespace App\Http\Controllers;

use App\Models\TypeAppointment;
use Illuminate\Http\Request;

class TypeAppointmentController extends Controller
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
    public function index()
    {
        //
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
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
     * @param  \App\Models\TypeAppointment  $typeAppointment
     * @return \Illuminate\Http\Response
     */
    public function show(TypeAppointment $typeAppointment)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\TypeAppointment  $typeAppointment
     * @return \Illuminate\Http\Response
     */
    public function edit(TypeAppointment $typeAppointment)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\TypeAppointment  $typeAppointment
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, TypeAppointment $typeAppointment)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\TypeAppointment  $typeAppointment
     * @return \Illuminate\Http\Response
     */
    public function destroy(TypeAppointment $typeAppointment)
    {
        //
    }
}
