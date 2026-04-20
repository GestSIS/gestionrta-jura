<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class StoreUserRequest extends FormRequest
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
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'name' => 'string|min:2',
            'lastname' => 'string|min:2',
            'fonction' => 'string|min:2',
            'email' => 'required|email',
            'admin' => 'required|boolean',
            'organisation_id' => 'nullable|integer|exists:organisations,id',
        ];
    }
}
