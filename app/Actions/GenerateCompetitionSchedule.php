<?php

namespace App\Actions;

use App\Models\GameMatch;
use App\Models\MatchTeam;
use App\Models\Team;
use Carbon\CarbonImmutable;
use Illuminate\Support\Facades\DB;

class GenerateCompetitionSchedule
{
    /**
     * The number of fields when the administrator has not set one (US-07).
     */
    public const DEFAULT_FIELDS_COUNT = 30;

    /**
     * Replace the schedule with a round robin in which every team plays every other team once.
     *
     * Round 1 starts at $startsAt and each next round is one week later. When a round has more
     * matches than there are fields, the remaining matches are played one hour later.
     */
    public function handle(CarbonImmutable $startsAt): void
    {
        $teamIds = Team::orderBy('id')->pluck('id')->all();
        $fieldsCount = $this->fieldsCount();

        DB::transaction(function () use ($teamIds, $fieldsCount, $startsAt): void {
            MatchTeam::query()->delete();
            GameMatch::query()->delete();

            foreach ($this->rounds($teamIds) as $roundIndex => $pairs) {
                foreach ($pairs as $matchIndex => [$homeTeamId, $awayTeamId]) {
                    $match = GameMatch::create([
                        'round_number' => $roundIndex + 1,
                        'scheduled_at' => $startsAt->addWeeks($roundIndex)->addHours(intdiv($matchIndex, $fieldsCount)),
                        'field_number' => $matchIndex % $fieldsCount + 1,
                        'status' => GameMatch::STATUS_SCHEDULED,
                    ]);

                    $match->matchTeams()->createMany([
                        ['team_id' => $homeTeamId],
                        ['team_id' => $awayTeamId],
                    ]);
                }
            }
        });
    }

    /**
     * Pair the teams per round with the circle method: one team stays in place while the
     * others rotate one position each round. With an odd number of teams, an empty spot
     * is added and the team paired with it has a bye in that round.
     *
     * @param  list<int>  $teamIds
     * @return list<list<array{int, int}>>
     */
    public function rounds(array $teamIds): array
    {
        if (count($teamIds) % 2 === 1) {
            $teamIds[] = null;
        }

        $teamCount = count($teamIds);
        $rounds = [];

        for ($round = 0; $round < $teamCount - 1; $round++) {
            $pairs = [];

            for ($position = 0; $position < $teamCount / 2; $position++) {
                $homeTeamId = $teamIds[$position];
                $awayTeamId = $teamIds[$teamCount - 1 - $position];

                if ($homeTeamId !== null && $awayTeamId !== null) {
                    $pairs[] = [$homeTeamId, $awayTeamId];
                }
            }

            $rounds[] = $pairs;

            $lastTeamId = array_pop($teamIds);
            array_splice($teamIds, 1, 0, [$lastTeamId]);
        }

        return $rounds;
    }

    /**
     * Get the number of fields from the competition settings.
     */
    private function fieldsCount(): int
    {
        $fieldsCount = (int) DB::table('competition_settings')->value('fields_count');

        return $fieldsCount > 0 ? $fieldsCount : self::DEFAULT_FIELDS_COUNT;
    }
}
