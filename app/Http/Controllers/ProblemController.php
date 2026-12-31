<?php

namespace App\Http\Controllers;

use App\Models\Contest;
use App\Models\Problem;
use Illuminate\Http\Request;

class ProblemController extends Controller
{
    public function index(Request $request)
    {
        $problems = Problem::with('contest')
            ->search($request->q)
            ->when($request->contest_id, fn ($q, $id) => $q->where('contest_id', $id))
            ->when($request->difficulty, fn ($q, $d) => $q->where('difficulty', $d))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        $contests = Contest::orderBy('title')->get();

        return view('admin.problems.index', compact('problems', 'contests'));
    }

    public function create(Request $request)
    {
        return view('admin.problems.form', [
            'problem' => new Problem(['contest_id' => $request->contest_id]),
            'contests' => Contest::orderBy('title')->get(),
        ]);
    }

    public function store(Request $request)
    {
        $problem = Problem::create($this->validated($request));

        return redirect()->route('admin.problems.show', $problem)->with('success', 'Problem created successfully.');
    }

    public function show(Problem $problem)
    {
        $problem->load('contest')->loadCount('submissions');

        return view('admin.problems.show', compact('problem'));
    }

    public function edit(Problem $problem)
    {
        return view('admin.problems.form', ['problem' => $problem, 'contests' => Contest::orderBy('title')->get()]);
    }

    public function update(Request $request, Problem $problem)
    {
        $problem->update($this->validated($request));

        return redirect()->route('admin.problems.show', $problem)->with('success', 'Problem updated successfully.');
    }

    public function destroy(Problem $problem)
    {
        $contestId = $problem->contest_id;
        $problem->delete();

        return redirect()->route('admin.contests.show', $contestId)->with('success', 'Problem deleted.');
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'contest_id' => 'required|exists:contests,id',
            'title' => 'required|string|max:150',
            'statement' => 'required|string',
            'sample_input' => 'nullable|string',
            'sample_output' => 'nullable|string',
            'difficulty' => 'required|in:Easy,Medium,Hard',
            'points' => 'required|integer|min:1|max:1000',
        ]);
    }
}
