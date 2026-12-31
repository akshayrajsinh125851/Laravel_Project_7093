<?php

namespace App\Http\Controllers;

use App\Models\Participant;
use App\Models\Problem;
use App\Models\Submission;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class SubmissionController extends Controller
{
    public function index(Request $request)
    {
        $submissions = Submission::with(['participant', 'problem.contest'])
            ->when($request->q, fn ($q, $term) => $q->where(fn ($w) => $w
                ->whereHas('participant', fn ($p) => $p->where('name', 'like', "%{$term}%"))
                ->orWhereHas('problem', fn ($p) => $p->where('title', 'like', "%{$term}%"))))
            ->when($request->status, fn ($q, $s) => $q->where('status', $s))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.submissions.index', ['submissions' => $submissions, 'statuses' => Submission::STATUSES]);
    }

    public function create(Request $request)
    {
        return view('admin.submissions.form', $this->formData(new Submission(['problem_id' => $request->problem_id])));
    }

    public function store(Request $request)
    {
        $submission = Submission::create($this->validated($request));

        return redirect()->route('admin.submissions.show', $submission)->with('success', 'Submission recorded.');
    }

    public function show(Submission $submission)
    {
        $submission->load(['participant', 'problem.contest']);

        return view('admin.submissions.show', compact('submission'));
    }

    public function edit(Submission $submission)
    {
        return view('admin.submissions.form', $this->formData($submission));
    }

    public function update(Request $request, Submission $submission)
    {
        $submission->update($this->validated($request));

        return redirect()->route('admin.submissions.show', $submission)->with('success', 'Submission updated.');
    }

    public function destroy(Submission $submission)
    {
        $submission->delete();

        return redirect()->route('admin.submissions.index')->with('success', 'Submission deleted.');
    }

    private function formData(Submission $submission): array
    {
        return [
            'submission' => $submission,
            'participants' => Participant::orderBy('name')->get(),
            'problems' => Problem::with('contest')->orderBy('title')->get(),
            'statuses' => Submission::STATUSES,
            'languages' => Submission::LANGUAGES,
        ];
    }

    private function validated(Request $request): array
    {
        $data = $request->validate([
            'participant_id' => 'required|exists:participants,id',
            'problem_id' => 'required|exists:problems,id',
            'language' => ['required', Rule::in(Submission::LANGUAGES)],
            'code' => 'required|string',
            'status' => ['required', Rule::in(Submission::STATUSES)],
            'score' => 'nullable|integer|min:0',
        ]);

        // Accepted answers earn the problem's points unless a score is given.
        $data['score'] = $data['status'] === 'Accepted'
            ? ($data['score'] ?: Problem::find($data['problem_id'])->points)
            : 0;

        return $data;
    }
}
