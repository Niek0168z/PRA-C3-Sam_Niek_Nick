<?php

namespace App\Http\Controllers;

use App\Http\Requests\StorePlayerRequest;
use App\Models\Team;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class PlayerController extends Controller
{
    /**
     * Show the players of the team and the form to add a player.
     */
    public function create(Team $team): View
    {
        $players = $team->players()->orderBy('name')->get();

        return view('players.create', ['team' => $team, 'players' => $players]);
    }

    /**
     * Add a player to the team.
     */
    public function store(StorePlayerRequest $request, Team $team): RedirectResponse
    {
        $team->players()->create($request->validated());

        return redirect()->route('teams.players.create', $team)->with('status', 'De speler is toegevoegd.');
    }

    public function show(Team $team)
    {
        $players = $team->players;

        return view('players.show', compact('team', 'players'));
    }
}
