<?php

namespace App\Http\Controllers;

use App\Http\Requests\UpdateSapeurRequest;
use App\Models\Sapeur;

class SapeurController extends Controller
{

    /**
     * Store a newly created resource in storage.
     */
    public function traite(UpdateSapeurRequest $request, Sapeur $sapeur)
    {
        $sapeur->update(['traite' => $request->validated()['traite']]);
        $sapeur = Sapeur::with(['groupes', 'moyensContact'])->find($sapeur->id);
        return ["data" => $sapeur];
    }
}
