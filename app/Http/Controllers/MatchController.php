<?php

namespace App\Http\Controllers;

use App\Models\GameMatch;
use Illuminate\View\View;

class MatchController extends Controller
{
    /**
     * Display the competition schedule per round, with the teams that have a bye.
     */
    public function index(): View
    {
        $matches = GameMatch::with('matchTeams.team')
            ->orderBy('round_number')
            ->orderBy('scheduled_at')
            ->orderBy('field_number')
            ->get();

        $scheduledTeams = $matches->flatMap->matchTeams->pluck('team')->unique('id');

        $rounds = $matches->groupBy('round_number')->map(fn ($roundMatches) => [
            'matches' => $roundMatches,
            'teamsWithBye' => $scheduledTeams
                ->whereNotIn('id', $roundMatches->flatMap->matchTeams->pluck('team_id'))
                ->sortBy('name'),
        ]);

        return view('matches.index', ['rounds' => $rounds]);
    }
}
