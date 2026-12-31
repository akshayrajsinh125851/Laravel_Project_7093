<?php

namespace App\Http\Controllers;

use App\Models\Contest;
use App\Models\Participant;
use App\Models\Problem;
use App\Models\Submission;
use App\Services\Leaderboard;
use Illuminate\Http\Request;

class SiteController extends Controller
{
    public function home()
    {
        return view('site.home', [
            'running' => Contest::where('start_time', '<=', now())->where('end_time', '>=', now())->withCount('problems')->get(),
            'upcoming' => Contest::where('start_time', '>', now())->orderBy('start_time')->withCount('problems')->take(3)->get(),
            'top' => Leaderboard::overall(5),
            'stats' => [
                'Contests' => Contest::count(),
                'Problems' => Problem::count(),
                'Participants' => Participant::count(),
                'Submissions' => Submission::count(),
            ],
        ]);
    }

    public function contests(Request $request)
    {
        $contests = Contest::withCount(['problems', 'participants'])
            ->search($request->q)
            ->when($request->status === 'upcoming', fn ($q) => $q->where('start_time', '>', now()))
            ->when($request->status === 'running', fn ($q) => $q->where('start_time', '<=', now())->where('end_time', '>=', now()))
            ->when($request->status === 'ended', fn ($q) => $q->where('end_time', '<', now()))
            ->latest('start_time')->paginate(9)->withQueryString();

        return view('site.contests', compact('contests'));
    }

    public function contest(Contest $contest)
    {
        $contest->load('problems')->loadCount('participants');

        $participant = auth()->user()?->participant;
        $joined = $participant ? $contest->participants()->whereKey($participant->id)->exists() : false;

        return view('site.contest', [
            'contest' => $contest,
            'leaderboard' => Leaderboard::forContest($contest),
            'canJoin' => (bool) $participant,
            'joined' => $joined,
        ]);
    }

    public function problem(Problem $problem)
    {
        $problem->load('contest');

        $participant = auth()->user()?->participant;
        $joined = $participant ? $problem->contest->participants()->whereKey($participant->id)->exists() : false;

        return view('site.problem', [
            'problem' => $problem,
            'isParticipant' => (bool) $participant,
            'joined' => $joined,
        ]);
    }

    public function leaderboard()
    {
        return view('site.leaderboard', ['leaderboard' => Leaderboard::overall(50)]);
    }
}
