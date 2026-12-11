<?php

namespace App\Models;

use Database\Factories\TeamFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['name'])]
class Team extends Model
{
    /** @use HasFactory<TeamFactory> */
    use HasFactory;

    /**
     * The teams table has no updated_at column.
     */
    public const UPDATED_AT = null;

    /**
     * Get the user that coaches the team.
     *
     * @return BelongsTo<User, $this>
     */
    public function coach(): BelongsTo
    {
        return $this->belongsTo(User::class, 'coach_user_id');
    }

    /**
     * Get the per-match results (including goals) of the team.
     *
     * @return HasMany<MatchTeam, $this>
     */
    public function matchTeams(): HasMany
    {
        return $this->hasMany(MatchTeam::class);
    }

    /** voeg een scope toe om het aantal gescoorde doelpunten per team op te halen */
    public function scopeWithGoalsScored(Builder $query): void
    {
        $query->withSum('matchTeams as goals_scored', 'goals');
    }

    /**
     * Get the players of the team.
     *
     * @return HasMany<Player, $this>
     */
    public function players(): HasMany
    {
        return $this->hasMany(Player::class);
    }
}
