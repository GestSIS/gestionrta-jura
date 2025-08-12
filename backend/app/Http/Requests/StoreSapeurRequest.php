<?php

namespace App\Http\Requests;

use App\Models\Demande;
use Illuminate\Foundation\Http\FormRequest;

class StoreSapeurRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
        // return false;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'demande_id' => 'integer|exists:demande,id',
            'uuid' => 'string|max:50',
            'nom' => 'string|max:100',
            'prenom' => 'string|max:50',
            'email' => 'string|max:100',
            'fonction' => 'string|max:50',
            'adresse' => 'string|max:100',
            'npa' => 'string|max:10',
            'localite' => 'string|max:50',
            'date_naissance' => 'date'
        ];
    }
}
