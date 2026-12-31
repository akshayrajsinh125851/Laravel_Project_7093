<?php

namespace App\Http\Controllers;

use App\Models\Contest;
use App\Models\Participant;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ParticipantController extends Controller
{
    public function index(Request $request)
    {
        $participants = Participant::withCount(['contests', 'submissions'])
            ->search($request->q)
            ->orderBy('name')
            ->paginate(10)
            ->withQueryString();

        return view('admin.participants.index', compact('participants'));
    }

    public function create()
    {
        return view('admin.participants.form', ['participant' => new Participant(), 'contests' => Contest::orderBy('title')->get()]);
    }

    public function store(Request $request)
    {
        $participant = Participant::create($this->validated($request));
        $participant->contests()->sync($request->input('contests', []));

        return redirect()->route('admin.participants.show', $participant)->with('success', 'Participant registered.');
    }

    public function show(Participant $participant)
    {
        $participant->load(['contests', 'submissions.problem']);

        return view('admin.participants.show', compact('participant'));
    }

    public function edit(Participant $participant)
    {
        return view('admin.participants.form', ['participant' => $participant, 'contests' => Contest::orderBy('title')->get()]);
    }

    public function update(Request $request, Participant $participant)
    {
        $participant->update($this->validated($request, $participant));
        $participant->contests()->sync($request->input('contests', []));

        return redirect()->route('admin.participants.show', $participant)->with('success', 'Participant updated.');
    }

    public function destroy(Participant $participant)
    {
        $participant->delete();

        return redirect()->route('admin.participants.index')->with('success', 'Participant deleted.');
    }

    private function validated(Request $request, ?Participant $participant = null): array
    {
        $request->validate(['contests' => 'nullable|array', 'contests.*' => 'exists:contests,id']);

        return $request->validate([
            'name' => 'required|string|max:100',
            'email' => ['required', 'email', Rule::unique('participants', 'email')->ignore($participant?->id)],
            'college' => 'nullable|string|max:150',
        ]);
    }
}
