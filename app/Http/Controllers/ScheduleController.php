<?php

namespace App\Http\Controllers;

use App\Actions\GenerateCompetitionSchedule;
use App\Http\Requests\StoreScheduleRequest;
use Illuminate\Http\RedirectResponse;

class ScheduleController extends Controller
{
    /**
     * Create the competition schedule, replacing the current one.
     */
    public function store(StoreScheduleRequest $request, GenerateCompetitionSchedule $generateSchedule): RedirectResponse
    {
        $generateSchedule->handle($request->date('starts_at')->toImmutable());

        return redirect()->route('matches.index')->with('status', 'Het wedstrijdschema is gemaakt.');
    }
}
