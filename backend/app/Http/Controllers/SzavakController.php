<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreszavakRequest;
use App\Http\Requests\UpdateszavakRequest;
use App\Models\szavak;

class SzavakController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return Szavak::all();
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
    public function store(StoreszavakRequest $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(szavak $szavak)
    {
        return Szavak::find('temaId');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(szavak $szavak)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateszavakRequest $request, szavak $szavak)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(szavak $szavak)
    {
        //
    }
}
