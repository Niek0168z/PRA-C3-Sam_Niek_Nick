<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreTeamRequest;
use App\Models\GameMatch;
use App\Models\Team;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TeamController extends Controller
{
    /**
     * Display a listing of the teams.
     */
    public function index(): View
    {
        $teams = Team::with('coach')->withGoalsScored()->orderBy('name')->get();

        return view('teams.index', ['teams' => $teams]);
    }

    /**
     * Display the number of goals scored per team.
     */
    public function goals(): View
    {
        $teams = Team::withGoalsScored()
            ->orderByDesc('goals_scored')
            ->get();

        return view('teams.goals', ['teams' => $teams]);
    }

    /**
     * Toon de homepagina met de ranglijst van alle teams.
     */
    public function standings(): View
    {
        // Elk team start op 0.
        $standings = [];
        foreach (Team::all() as $team) {
            $standings[$team->id] = [
                'team' => $team,
                'played' => 0,
                'won' => 0,
                'drawn' => 0,
                'lost' => 0,
                'goals_for' => 0,
                'goals_against' => 0,
                'points' => 0,
            ];
        }

        // Uitslagen optellen.
        $matches = GameMatch::with('matchTeams')->get();

        foreach ($matches as $match) {
            $teamsInMatch = $match->matchTeams->values();

            if ($teamsInMatch->count() !== 2) {
                continue;
            }

            $teamA = $teamsInMatch[0];
            $teamB = $teamsInMatch[1];

            // Nog niet gespeeld.
            if ($teamA->goals === null || $teamB->goals === null) {
                continue;
            }

            $this->addMatchResult($standings[$teamA->team_id], $teamA->goals, $teamB->goals);
            $this->addMatchResult($standings[$teamB->team_id], $teamB->goals, $teamA->goals);
        }

        // Beste team bovenaan.
        usort($standings, fn (array $standingTeamA, array $standingTeamB) => $this->compareStandings($standingTeamA, $standingTeamB));

        return view('home', ['standings' => $standings]);
    }

    /**
     * Tel één uitslag op bij een team. Winst 3, gelijk 1, verlies 0 punten.
     *
     * @param  array<string, mixed>  $standing
     */
    private function addMatchResult(array &$standing, int $goalsScored, int $goalsConceded): void
    {
        $standing['played']++;
        $standing['goals_for'] += $goalsScored;
        $standing['goals_against'] += $goalsConceded;

        if ($goalsScored > $goalsConceded) {
            $standing['won']++;
            $standing['points'] += 3;
        } elseif ($goalsScored === $goalsConceded) {
            $standing['drawn']++;
            $standing['points'] += 1;
        } else {
            $standing['lost']++;
        }
    }

    /**
     * Bepaal of team A of team B hoger staat.
     *
     * @param  array<string, mixed>  $standingTeamA
     * @param  array<string, mixed>  $standingTeamB
     */
    private function compareStandings(array $standingTeamA, array $standingTeamB): int
    {
        // 1. Punten
        if ($standingTeamA['points'] !== $standingTeamB['points']) {
            return $standingTeamB['points'] <=> $standingTeamA['points'];
        }

        // 2. Doelsaldo
        $goalDifferenceTeamA = $standingTeamA['goals_for'] - $standingTeamA['goals_against'];
        $goalDifferenceTeamB = $standingTeamB['goals_for'] - $standingTeamB['goals_against'];

        if ($goalDifferenceTeamA !== $goalDifferenceTeamB) {
            return $goalDifferenceTeamB <=> $goalDifferenceTeamA;
        }

        // 3. Gescoorde doelpunten
        if ($standingTeamA['goals_for'] !== $standingTeamB['goals_for']) {
            return $standingTeamB['goals_for'] <=> $standingTeamA['goals_for'];
        }

        // 4. Teamnaam (A-Z)
        return $standingTeamA['team']->name <=> $standingTeamB['team']->name;
    }

    /**
     * Show the form for creating a new team.
     */
    public function create(Request $request): View|RedirectResponse
    {
        if ($request->user()->team()->exists()) {
            return redirect()->route('teams.index')->with('status', 'Je hebt al een team.');
        }

        return view('teams.create');
    }

    /**
     * Store a new team with the logged-in user as coach.
     */
    public function store(StoreTeamRequest $request): RedirectResponse
    {
        $request->user()->team()->create($request->validated());

        return redirect()->route('teams.index')->with('status', 'Je team is aangemaakt.');
    }
}
