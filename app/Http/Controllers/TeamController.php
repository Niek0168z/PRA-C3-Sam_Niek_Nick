<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreTeamRequest;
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
