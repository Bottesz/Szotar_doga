<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoretemaRequest;
use App\Http\Requests\UpdatetemaRequest;
use App\Models\tema;

class TemaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return Tema::all();
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store($id)
    {
        return Tema::find($id);
    }

    /**
     * Display the specified resource.
     */
    public function show(tema $tema)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(tema $tema)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdatetemaRequest $request, tema $tema)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(tema $tema)
    {
        //
    }
}
