<?php

namespace App\Http\Controllers;

use App\Http\Requests\UpdateCompetitionSettingRequest;
use App\Models\CompetitionSetting;
use Illuminate\Http\RedirectResponse;

class CompetitionSettingController extends Controller
{
    /**
     * Save the competition settings in their single row.
     */
    public function update(UpdateCompetitionSettingRequest $request): RedirectResponse
    {
        CompetitionSetting::current()->fill($request->validated())->save();

        return redirect()->route('admin.index')->with('status', 'Het aantal velden is opgeslagen.');
    }
}
