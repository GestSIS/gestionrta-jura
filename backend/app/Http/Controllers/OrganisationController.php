<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreOrganisationRequest;
use App\Http\Requests\UpdateOrganisationRequest;
use App\Models\Organisation;

class OrganisationController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return ["data" => Organisation::orderBy('type')->orderBy('nom')->get()];
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreOrganisationRequest $request)
    {
        $organisation = Organisation::create($request->validated());
        return ["data" => $organisation];
    }

    /**
     * Display the specified resource.
     */
    public function show(Organisation $organisation)
    {
        return ["data" => $organisation];
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateOrganisationRequest $request, Organisation $organisation)
    {
        $organisation->update($request->validated());
        return ["data" => $organisation];
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Organisation $organisation)
    {
        $organisation->delete();
        return ["data" => true];
    }
}
