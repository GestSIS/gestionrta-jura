<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateAgriculteurRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        // Authorization handled by middleware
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
            'agriculteur' => 'required|string|max:50',
            'communes' => 'required|string|max:100',
            'lieudit' => 'string|nullable|max:50',
            'capacites' => 'required|array|min:1',
            'capacites.*.id' => 'nullable|integer',
            'capacites.*.capacite' => 'required|integer',
            'moyens_contact' => 'required|array|min:1',
            'moyens_contact.*.id' => 'nullable|integer',
            'moyens_contact.*.tri' => 'required|integer',
            'moyens_contact.*.type' => 'required|in:Mobile,Privé,Prof',
            'moyens_contact.*.numero' => 'required|string|max:20',
        ];
    }
}
