<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ContenirRequest extends FormRequest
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
            'bulletins_id' => 'required',
            'matieres_id' => 'required',
            'note' => 'required',
            'observation' => 'required|string|max:191'
        ];
    }
}
