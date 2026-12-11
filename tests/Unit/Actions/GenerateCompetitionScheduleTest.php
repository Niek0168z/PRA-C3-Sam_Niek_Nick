<?php

namespace Tests\Unit\Actions;

use App\Actions\GenerateCompetitionSchedule;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

class GenerateCompetitionScheduleTest extends TestCase
{
    public function test_pairs_four_teams_in_three_known_rounds(): void
    {
        $rounds = (new GenerateCompetitionSchedule)->rounds([1, 2, 3, 4]);

        $this->assertSame([
            [[1, 4], [2, 3]],
            [[1, 3], [4, 2]],
            [[1, 2], [3, 4]],
        ], $rounds);
    }

    public function test_gives_each_of_three_teams_one_bye(): void
    {
        $rounds = (new GenerateCompetitionSchedule)->rounds([1, 2, 3]);

        $this->assertSame([
            [[2, 3]],
            [[1, 3]],
            [[1, 2]],
        ], $rounds);
    }

    /**
     * @return array<string, array{int, int}>
     */
    public static function teamCounts(): array
    {
        return [
            '2 teams' => [2, 1],
            '3 teams' => [3, 3],
            '4 teams' => [4, 3],
            '5 teams' => [5, 5],
            '8 teams' => [8, 7],
            '11 teams' => [11, 11],
        ];
    }

    #[DataProvider('teamCounts')]
    public function test_every_team_plays_every_other_team_exactly_once(int $teamCount, int $expectedRounds): void
    {
        $rounds = (new GenerateCompetitionSchedule)->rounds(range(1, $teamCount));

        $playedPairs = [];
        foreach ($rounds as $pairs) {
            foreach ($pairs as [$homeTeamId, $awayTeamId]) {
                $playedPairs[] = min($homeTeamId, $awayTeamId).'-'.max($homeTeamId, $awayTeamId);
            }
        }
        $expectedPairs = [];
        for ($first = 1; $first <= $teamCount; $first++) {
            for ($second = $first + 1; $second <= $teamCount; $second++) {
                $expectedPairs[] = $first.'-'.$second;
            }
        }
        sort($playedPairs);
        sort($expectedPairs);

        $this->assertCount($expectedRounds, $rounds);
        $this->assertSame($expectedPairs, $playedPairs);
    }

    #[DataProvider('teamCounts')]
    public function test_no_team_plays_twice_in_one_round(int $teamCount): void
    {
        $rounds = (new GenerateCompetitionSchedule)->rounds(range(1, $teamCount));

        foreach ($rounds as $pairs) {
            $teamsInRound = array_merge(...$pairs);

            $this->assertSame(count($teamsInRound), count(array_unique($teamsInRound)));
        }
    }
}
