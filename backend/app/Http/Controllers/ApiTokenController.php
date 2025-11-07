<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreApiTokenRequest;
use Illuminate\Http\Request;

class ApiTokenController extends Controller
{
    /**
     * Display a listing of the user's API tokens.
     */
    public function index(Request $request)
    {
        $user = $request->user();

        return [
            'data' => $user->tokens->map(function ($token) {
                return [
                    'id' => $token->id,
                    'name' => $token->name,
                    'last_used_at' => $token->last_used_at,
                    'created_at' => $token->created_at,
                    'updated_at' => $token->updated_at,
                ];
            })
        ];
    }

    /**
     * Store a newly created API token.
     */
    public function store(StoreApiTokenRequest $request)
    {
        $user = $request->user();

        // Récupérer l'organisation_id depuis la requête (peut être mergé par le middleware)
        $organisationId = $request->input('organisation_id');

        // Définir les abilities automatiquement en fonction de l'organisation
        $abilities = ['*'];
        if ($organisationId !== null && $organisationId !== '') {
            $abilities[] = "organisation:{$organisationId}";
        }

        $token = $user->createToken($request->name, $abilities);

        return [
            'data' => [
                'token' => $token->plainTextToken,
                'id' => $token->accessToken->id,
                'name' => $token->accessToken->name,
                'organisation_id' => $organisationId !== '' ? $organisationId : null,
                'created_at' => $token->accessToken->created_at,
            ]
        ];
    }

    /**
     * Display the specified API token (without sensitive data).
     */
    public function show(Request $request, string $token)
    {
        $user = $request->user();
        $tokenModel = $user->tokens()->findOrFail($token);

        return [
            'data' => [
                'id' => $tokenModel->id,
                'name' => $tokenModel->name,
                'last_used_at' => $tokenModel->last_used_at,
                'created_at' => $tokenModel->created_at,
                'updated_at' => $tokenModel->updated_at,
            ]
        ];
    }

    /**
     * Remove the specified API token.
     */
    public function destroy(Request $request, string $token)
    {
        $user = $request->user();
        $tokenModel = $user->tokens()->findOrFail($token);

        $tokenModel->delete();

        return ['data' => 'ok'];
    }
}
