<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreAgriculteurRequest;
use App\Models\Agriculteur;
use App\Models\Demande;
use App\Models\DemandeStatut;
use App\Models\Groupe;
use App\Models\MoyenContact;
use App\Models\Organisation;
use App\Models\Sapeur;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Validation\UnauthorizedException;
use Str;


class AgriculteurController extends Controller
{

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        // L'organisation_id est injectée par le middleware RequireOrganisation
        // FIXME: optionnal organisationId
        $organisationId = $request->input('_resolved_organisation_id');

        $agriculteursRequest = Agriculteur::with(['moyensContact', 'capacites'])->where('reference', '=', False);
        if ($organisationId !== null) {
            $agriculteursRequest = $agriculteursRequest->where('organisation_id', '=', $organisationId);
        }

        return [
            "data" => $agriculteursRequest->get()
        ];
    }
}
