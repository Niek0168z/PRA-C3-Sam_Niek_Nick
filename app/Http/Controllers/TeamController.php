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
        $teams = Team::with('coach')->orderBy('name')->get();

        return view('teams.index', ['teams' => $teams]);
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
