<?php

namespace App\Http\Controllers;

use App\Models\Contest;
use App\Models\Participant;
use App\Models\Problem;
use App\Models\Submission;
use App\Services\Leaderboard;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'contests' => Contest::count(),
            'problems' => Problem::count(),
            'participants' => Participant::count(),
            'submissions' => Submission::count(),
        ];

        $statusCounts = Submission::selectRaw('status, count(*) as total')->groupBy('status')->pluck('total', 'status');
        $recent = Submission::with(['participant', 'problem'])->latest()->take(6)->get();
        $upcoming = Contest::where('end_time', '>=', now())->orderBy('start_time')->take(5)->get();
        $top = Leaderboard::overall(5);

        return view('admin.dashboard', compact('stats', 'statusCounts', 'recent', 'upcoming', 'top'));
    }
}
