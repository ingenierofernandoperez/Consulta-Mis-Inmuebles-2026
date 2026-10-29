<?php

namespace App\Http\Controllers;

use App\Models\TypeInvoice;
use Illuminate\Http\Request;

class TypeInvoiceController extends Controller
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
     * @param  \App\Models\TypeInvoice  $typeInvoice
     * @return \Illuminate\Http\Response
     */
    public function show(TypeInvoice $typeInvoice)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\TypeInvoice  $typeInvoice
     * @return \Illuminate\Http\Response
     */
    public function edit(TypeInvoice $typeInvoice)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\TypeInvoice  $typeInvoice
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, TypeInvoice $typeInvoice)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\TypeInvoice  $typeInvoice
     * @return \Illuminate\Http\Response
     */
    public function destroy(TypeInvoice $typeInvoice)
    {
        //
    }
}
