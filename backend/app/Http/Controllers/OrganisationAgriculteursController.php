<?php

namespace App\Http\Controllers;

use App\Models\Agriculteur;

class OrganisationAgriculteursController extends Controller
{

    /**
     * Display a listing of the resource.
     */
    public function index(int $organisationId)
    {
        return [
            "data" => Agriculteur::with(['moyensContact', 'capacites'])
                ->where('organisation_id', '=', $organisationId)
                ->where('reference', '=', false)
                ->orderBy('communes')
                ->orderBy('tri')
                ->get()
        ];
    }
}
