<?php

namespace App\Models;

use Database\Factories\GameMatchFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class GameMatch extends Model
{
    /** @use HasFactory<GameMatchFactory> */
    use HasFactory;

    /**
     * The status of a match that has not been played yet.
     */
    public const STATUS_SCHEDULED = 'scheduled';

    protected $table = 'matches';

    const UPDATED_AT = null; // de tabel heeft alleen created_at

    protected $fillable = ['round_number', 'scheduled_at', 'field_number', 'status'];

    /**
     * Get the two teams of the match, with their goals.
     *
     * @return HasMany<MatchTeam, $this>
     */
    public function matchTeams(): HasMany
    {
        return $this->hasMany(MatchTeam::class, 'match_id');
    }

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'scheduled_at' => 'datetime',
        ];
    }
}
