<?php

namespace App\Http\Controllers;

use App\Models\TagPost;
use Illuminate\Http\Request;

class TagPostController extends Controller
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
     * @param  \App\Models\TagPost  $tagpost
     * @return \Illuminate\Http\Response
     */
    public function show(TagPost $tagpost)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\TagPost  $tagpost
     * @return \Illuminate\Http\Response
     */
    public function edit(TagPost $tagpost)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\TagPost  $tagpost
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, TagPost $tagpost)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\TagPost  $tagpost
     * @return \Illuminate\Http\Response
     */
    public function destroy(TagPost $tagpost)
    {
        //
    }
}
