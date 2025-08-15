<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateDemandeSapeurRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'uuid' => 'string|max:50',
            'nom' => 'string|max:100',
            'prenom' => 'string|max:50',
            'email' => 'string|max:100',
            'fonction' => 'string|max:50',
            'npa' => 'string|max:10',
            'localite' => 'string|max:50',
            'adresse' => 'string|max:100',
            'date_naissance' => 'date',
            'groupes' => 'required|array|min:1',
            'groupes.*.id' => 'nullable|integer',
            'groupes.*.numero' => 'required|integer',
            'moyens_contact' => 'required|array|min:1',
            'moyens_contact.*.id' => 'nullable|integer',
            'moyens_contact.*.tri' => 'required|integer',
            'moyens_contact.*.type' => 'required|in:Mobile,Privé,Prof',
            'moyens_contact.*.numero' => 'required|string|max:20',
        ];
    }
}
