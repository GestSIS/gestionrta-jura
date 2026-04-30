<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class BulkUploadFichierRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return auth()->user()?->admin ?? false;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'id.*' => 'nullable|integer|exists:fichiers,id',
            'file.*' => 'required|file|mimes:pdf,xlsx,docx,ods,odt|max:10240',
            'organisation_id.*' => 'nullable|integer|exists:organisations,id',
        ];
    }

    /**
     * Get custom messages for validator errors.
     */
    public function messages(): array
    {
        return [
            'id.*.integer' => 'L\'ID du fichier doit être un entier.',
            'id.*.exists' => 'Le fichier avec cet ID n\'existe pas.',
            'file.*.required' => 'Chaque fichier est requis.',
            'file.*.file' => 'Le fichier doit être un fichier valide.',
            'file.*.mimes' => 'Le fichier doit être de type: pdf, xlsx, docs, odt, ods.',
            'file.*.max' => 'Le fichier ne doit pas dépasser 10 Mo.',
            'organisation_id.*.integer' => 'L\'ID de l\'organisation doit être un entier.',
            'organisation_id.*.exists' => 'L\'organisation avec cet ID n\'existe pas.',
        ];
    }
}
