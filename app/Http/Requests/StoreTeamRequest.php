<?php

namespace App\Http\Requests;

use App\Models\Team;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

class StoreTeamRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'name' => ['bail', 'required', 'string', 'max:255', Rule::unique(Team::class)],
        ];
    }

    /**
     * Check that the user does not have a team yet: one team per account.
     *
     * @return array<int, callable>
     */
    public function after(): array
    {
        return [
            function (Validator $validator): void {
                if ($this->user()->team()->exists()) {
                    $validator->errors()->add('team', 'Je hebt al een team.');
                }
            },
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
            'name.required' => 'Vul een teamnaam in.',
            'name.string' => 'De teamnaam moet tekst zijn.',
            'name.max' => 'De teamnaam mag maximaal 255 tekens zijn.',
            'name.unique' => 'Deze teamnaam is al in gebruik.',
        ];
    }
}
