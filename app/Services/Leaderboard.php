<?php

namespace App\Services;

use App\Models\Contest;
use App\Models\Submission;

class Leaderboard
{
    /** Ranking for one contest: best accepted score per problem, summed per participant. */
    public static function forContest(Contest $contest)
    {
        $problemIds = $contest->problems()->pluck('id');

        return self::rank(Submission::with('participant')
            ->whereIn('problem_id', $problemIds)->where('status', 'Accepted')->get());
    }

    /** Overall ranking across every contest. */
    public static function overall(int $limit = 10)
    {
        return self::rank(Submission::with('participant')->where('status', 'Accepted')->get())->take($limit)->values();
    }

    private static function rank($accepted)
    {
        return $accepted->groupBy('participant_id')
            ->map(fn ($subs) => [
                'participant' => $subs->first()->participant,
                'solved' => $subs->pluck('problem_id')->unique()->count(),
                'score' => $subs->groupBy('problem_id')->sum(fn ($g) => $g->max('score')),
            ])
            ->sortByDesc('score')
            ->values();
    }
}
