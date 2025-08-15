<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreDemandeRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return auth()->user()->organisation_id !== null;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'soumettre' => 'boolean',
            'message' => 'nullable|string',
            'sapeurs' => 'array',
            'sapeurs.*.uuid' => 'string|max:50',
            'sapeurs.*.nom' => 'string|max:100',
            'sapeurs.*.prenom' => 'string|max:50',
            'sapeurs.*.adresse' => 'string|max:100',
            'sapeurs.*.email' => 'string|max:100',
            'sapeurs.*.npa' => 'string|max:10',
            'sapeurs.*.localite' => 'string|max:50',
            'sapeurs.*.fonction' => 'string|max:50',
            'sapeurs.*.date_naissance' => 'string',
            'sapeurs.*.groupes' => 'required|array|min:1',
            'sapeurs.*.groupes.*.id' => 'nullable|integer',
            'sapeurs.*.groupes.*.numero' => 'required|integer',
            'sapeurs.*.moyens_contact' => 'required|array|min:1',
            'sapeurs.*.moyens_contact.*.id' => 'nullable|integer',
            'sapeurs.*.moyens_contact.*.tri' => 'required|integer',
            'sapeurs.*.moyens_contact.*.type' => 'required|in:Mobile,Privé,Prof',
            'sapeurs.*.moyens_contact.*.numero' => 'required|string|max:20',
        ];
    }
}
