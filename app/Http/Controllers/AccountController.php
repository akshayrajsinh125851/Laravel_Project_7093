<?php

namespace App\Http\Controllers;

use App\Models\Contest;
use App\Models\Problem;
use App\Models\Submission;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class AccountController extends Controller
{
    private function participant()
    {
        $participant = auth()->user()->participant;
        abort_unless($participant, 403, 'A participant account is required for this page.');

        return $participant;
    }

    public function dashboard()
    {
        $participant = $this->participant();

        return view('account.dashboard', [
            'participant' => $participant,
            'contests' => $participant->contests()->withCount('problems')->latest('start_time')->get(),
            'submissions' => $participant->submissions()->with('problem')->latest()->take(8)->get(),
            'solved' => $participant->submissions()->where('status', 'Accepted')->distinct('problem_id')->count('problem_id'),
            'score' => $participant->submissions()->where('status', 'Accepted')->sum('score'),
        ]);
    }

    public function join(Contest $contest)
    {
        if ($contest->status === 'Ended') {
            return back()->with('error', 'This contest has already ended.');
        }
        $this->participant()->contests()->syncWithoutDetaching([$contest->id]);

        return back()->with('success', 'You are registered for "'.$contest->title.'". Good luck!');
    }

    public function leave(Contest $contest)
    {
        if ($contest->status !== 'Upcoming') {
            return back()->with('error', 'You can only withdraw before the contest starts.');
        }
        $this->participant()->contests()->detach($contest->id);

        return back()->with('success', 'Registration cancelled.');
    }

    public function submitForm(Problem $problem)
    {
        if ($error = $this->cannotSubmit($problem)) {
            return redirect()->route('problems.show', $problem)->with('error', $error);
        }

        return view('account.submit', ['problem' => $problem->load('contest'), 'languages' => Submission::LANGUAGES]);
    }

    public function submitStore(Request $request, Problem $problem)
    {
        if ($error = $this->cannotSubmit($problem)) {
            return redirect()->route('problems.show', $problem)->with('error', $error);
        }

        $data = $request->validate([
            'language' => ['required', Rule::in(Submission::LANGUAGES)],
            'code' => 'required|string|max:20000',
        ]);

        $submission = Submission::create($data + [
            'participant_id' => $this->participant()->id,
            'problem_id' => $problem->id,
            'status' => 'Pending',
            'score' => 0,
        ]);

        return redirect()->route('account.submissions.show', $submission)
            ->with('success', 'Solution submitted! The result will appear here once it is reviewed.');
    }

    public function submissions()
    {
        $submissions = $this->participant()->submissions()->with('problem.contest')->latest()->paginate(10);

        return view('account.submissions', compact('submissions'));
    }

    public function showSubmission(Submission $submission)
    {
        abort_unless($submission->participant_id === $this->participant()->id, 403);

        return view('account.submission', ['submission' => $submission->load('problem.contest')]);
    }

    /** Returns an error message, or null when the participant may submit. */
    private function cannotSubmit(Problem $problem): ?string
    {
        $contest = $problem->contest;

        if (! $this->participant()->contests()->whereKey($contest->id)->exists()) {
            return 'Register for "'.$contest->title.'" before submitting.';
        }
        if ($contest->status !== 'Running') {
            return 'Submissions are closed — this contest is '.strtolower($contest->status).'.';
        }

        return null;
    }
}
