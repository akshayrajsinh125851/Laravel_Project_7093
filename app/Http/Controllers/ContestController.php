<?php

namespace App\Http\Controllers;

use App\Models\Contest;
use App\Models\Participant;
use App\Models\Submission;
use Illuminate\Http\Request;

class ContestController extends Controller
{
    // READ (list) + SEARCH
    public function index(Request $request)
    {
        $contests = Contest::withCount(['problems', 'participants'])
            ->search($request->q)
            ->when($request->status === 'upcoming', fn ($q) => $q->where('start_time', '>', now()))
            ->when($request->status === 'running', fn ($q) => $q->where('start_time', '<=', now())->where('end_time', '>=', now()))
            ->when($request->status === 'ended', fn ($q) => $q->where('end_time', '<', now()))
            ->latest('start_time')
            ->paginate(8)
            ->withQueryString();

        return view('admin.contests.index', compact('contests'));
    }

    // CREATE (form)
    public function create()
    {
        return view('admin.contests.form', ['contest' => new Contest()]);
    }

    // CREATE (save)
    public function store(Request $request)
    {
        $contest = Contest::create($this->validated($request));

        return redirect()->route('admin.contests.show', $contest)->with('success', 'Contest created successfully.');
    }

    // READ (details) + leaderboard
    public function show(Contest $contest)
    {
        $contest->load(['problems', 'participants']);

        $leaderboard = \App\Services\Leaderboard::forContest($contest);

        $availableParticipants = Participant::whereNotIn('id', $contest->participants->pluck('id'))->orderBy('name')->get();

        return view('admin.contests.show', compact('contest', 'leaderboard', 'availableParticipants'));
    }

    // UPDATE (form)
    public function edit(Contest $contest)
    {
        return view('admin.contests.form', compact('contest'));
    }

    // UPDATE (save)
    public function update(Request $request, Contest $contest)
    {
        $contest->update($this->validated($request));

        return redirect()->route('admin.contests.show', $contest)->with('success', 'Contest updated successfully.');
    }

    // DELETE
    public function destroy(Contest $contest)
    {
        $contest->delete();

        return redirect()->route('admin.contests.index')->with('success', 'Contest deleted.');
    }

    // Register a participant for a contest
    public function addParticipant(Request $request, Contest $contest)
    {
        $data = $request->validate(['participant_id' => 'required|exists:participants,id']);
        $contest->participants()->syncWithoutDetaching([$data['participant_id']]);

        return back()->with('success', 'Participant registered for this contest.');
    }

    // Remove a participant from a contest
    public function removeParticipant(Contest $contest, Participant $participant)
    {
        $contest->participants()->detach($participant->id);

        return back()->with('success', 'Participant removed from this contest.');
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'title' => 'required|string|max:150',
            'description' => 'nullable|string',
            'start_time' => 'required|date',
            'end_time' => 'required|date|after:start_time',
        ]);
    }
}
