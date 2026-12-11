<?php

namespace App\Http\Requests;

use App\Models\MatchTeam;
use App\Models\Team;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Validator;

class StoreScheduleRequest extends FormRequest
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
            'starts_at' => ['required', 'date'],
        ];
    }

    /**
     * Check that there are enough teams and that the current schedule may be replaced.
     *
     * @return array<int, callable>
     */
    public function after(): array
    {
        return [
            function (Validator $validator): void {
                if (Team::count() < 2) {
                    $validator->errors()->add('schedule', 'Er zijn minimaal 2 teams nodig.');
                }

                if (MatchTeam::whereNotNull('goals')->exists() || DB::table('bets')->exists()) {
                    $validator->errors()->add('schedule', 'Er zijn al uitslagen of gokken, het schema kan niet opnieuw worden gemaakt.');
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
            'starts_at.required' => 'Vul de startdatum in.',
            'starts_at.date' => 'De startdatum is geen geldige datum.',
        ];
    }
}
