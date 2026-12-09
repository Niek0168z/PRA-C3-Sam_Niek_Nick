<?php

namespace App\Http\Requests;

use App\Models\Player;
use Closure;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Str;

class StorePlayerRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * The route already checks that the user is the coach of the team.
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
            'name' => [
                'bail',
                'required',
                'string',
                'max:255',
                function (string $attribute, string $value, Closure $fail): void {
                    if ($this->isNameInUse($value)) {
                        $fail('Deze speler zit al in een team.');
                    }
                },
            ],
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
            'name.required' => 'Vul de naam van de speler in.',
            'name.string' => 'De naam van de speler moet tekst zijn.',
            'name.max' => 'De naam van de speler mag maximaal 255 tekens zijn.',
        ];
    }

    /**
     * Check whether a player with this name already exists in any team, ignoring upper and lower case.
     */
    private function isNameInUse(string $name): bool
    {
        return Player::whereRaw('LOWER(name) = ?', [Str::lower($name)])->exists();
    }
}
