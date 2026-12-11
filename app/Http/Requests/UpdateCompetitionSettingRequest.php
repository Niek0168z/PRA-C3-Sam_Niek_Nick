<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class UpdateCompetitionSettingRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * The route already checks that the user is an administrator.
     */
    public function authorize(): bool
    {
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
            'fields_count' => ['required', 'integer', 'min:1', 'max:1000'],
        ];
    }

    /**
     * Get the error messages for the validation rules.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'fields_count.required' => 'Vul het aantal velden in.',
            'fields_count.integer' => 'Het aantal velden moet een heel getal zijn.',
            'fields_count.min' => 'Er moet minimaal 1 veld zijn.',
            'fields_count.max' => 'Er kunnen maximaal 1000 velden zijn.',
        ];
    }
}
