<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class GameMatch extends Model
{
    protected $table = 'matches';

    const UPDATED_AT = null; // de tabel heeft alleen created_at

    protected $fillable = ['round_number', 'scheduled_at', 'field_number', 'status'];

    public function matchTeams()
    {
        return $this->hasMany(MatchTeam::class, 'match_id');
    }
}
