<?php

namespace App\Http\Controllers;

use App\Models\Election;
use App\Models\Candidate;
use Illuminate\Http\Request;

class ElectionController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('role.admin')->except(['index', 'show']);
    }

    public function index()
    {
        $elections = Election::with('candidates')
            ->withCount('votes')
            ->orderBy('created_at', 'desc')
            ->paginate(10);
        return view('elections.index', compact('elections'));
    }

    public function create()
    {
        return view('elections.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after:start_date',
            'status' => 'required|in:Active,Closed',
        ]);

        Election::create($validated);
        return redirect()->route('elections.index')->with('success', 'Election created successfully!');
    }

    public function show(Election $election)
    {
        $election->load('candidates.votes');
        $election->loadCount('votes');
        return view('elections.show', compact('election'));
    }

    public function edit(Election $election)
    {
        return view('elections.edit', compact('election'));
    }

    public function update(Request $request, Election $election)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after:start_date',
            'status' => 'required|in:Active,Closed',
        ]);

        $election->update($validated);
        return redirect()->route('elections.show', $election)->with('success', 'Election updated successfully!');
    }

    public function destroy(Election $election)
    {
        $election->delete();
        return redirect()->route('elections.index')->with('success', 'Election deleted successfully!');
    }

    public function addCandidate(Request $request, Election $election)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'party' => 'nullable|string|max:255',
            'photo' => 'nullable|image|max:2048',
        ]);

        $photoPath = null;
        if ($request->hasFile('photo')) {
            $photoPath = $request->file('photo')->store('candidates', 'public');
        }

        Candidate::create([
            'election_id' => $election->id,
            'name' => $validated['name'],
            'party' => $validated['party'],
            'photo' => $photoPath,
        ]);

        return redirect()->route('elections.show', $election)->with('success', 'Candidate added successfully!');
    }
}
