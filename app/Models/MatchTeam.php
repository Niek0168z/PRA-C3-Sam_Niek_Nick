<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MatchTeam extends Model
{
    public $timestamps = false; // match_teams heeft geen created_at/updated_at

    protected $fillable = ['match_id', 'team_id', 'goals'];

    public function team()
    {
        return $this->belongsTo(Team::class);
    }

    public function match()
    {
        return $this->belongsTo(GameMatch::class, 'match_id');
    }
}
