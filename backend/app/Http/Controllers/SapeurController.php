<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreSapeurRequest;
use App\Http\Requests\UpdateSapeurRequest;
use App\Models\Sapeur;

class SapeurController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreSapeurRequest $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(Sapeur $sapeur)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateSapeurRequest $request, Sapeur $sapeur)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Sapeur $sapeur)
    {
        //
    }
}
