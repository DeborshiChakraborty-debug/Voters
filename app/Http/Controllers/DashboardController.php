<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Election;
use App\Models\Vote;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $user = Auth::guard()->user();
        if ($user && $user->role === 'admin') {
            return $this->adminDashboard();
        }
        return $this->voterDashboard();
    }

    private function adminDashboard()
    {
        $totalVoters = User::where('role', 'voter')->count();
        $totalVotesCast = Vote::count();
        $activeElections = Election::where('status', 'Active')->count();
        $closedElections = Election::where('status', 'Closed')->count();

        // Get participation data for each election
        $elections = Election::withCount('votes')
            ->with('candidates.votes')
            ->orderBy('created_at', 'desc')
            ->get();

        $topElections = Election::whereHas('votes')
            ->withCount('votes')
            ->orderBy('votes_count', 'desc')
            ->limit(3)
            ->get();

        $recentVotes = Vote::with('election', 'voter', 'candidate')
            ->orderBy('created_at', 'desc')
            ->limit(10)
            ->get();

        // Calculate participation percentages
        $electionParticipation = [];
        foreach ($elections as $election) {
            $totalVoters = User::where('role', 'voter')->count();
            $votesCount = $election->votes_count;
            $percentage = $totalVoters > 0 ? round(($votesCount / $totalVoters) * 100, 2) : 0;
            $electionParticipation[$election->id] = [
                'election' => $election,
                'percentage' => $percentage,
                'voteCount' => $votesCount
            ];
        }

        return view('admin.dashboard', [
            'totalVoters' => $totalVoters,
            'totalVotesCast' => $totalVotesCast,
            'activeElections' => $activeElections,
            'closedElections' => $closedElections,
            'elections' => $elections,
            'topElections' => $topElections,
            'recentVotes' => $recentVotes,
            'electionParticipation' => $electionParticipation,
        ]);
    }

    private function voterDashboard()
    {
        $user = Auth::guard()->user();
        
        $activeElections = Election::where('status', 'Active')
            ->with('candidates')
            ->withCount('votes')
            ->orderBy('created_at', 'desc')
            ->get();

        $closedElections = Election::where('status', 'Closed')
            ->with('candidates')
            ->withCount('votes')
            ->orderBy('created_at', 'desc')
            ->get();

        // Get user's votes
        $userVotes = Vote::where('voter_id', $user->id)
            ->with('election', 'candidate')
            ->get()
            ->keyBy('election_id');

        return view('voter.dashboard', [
            'activeElections' => $activeElections,
            'closedElections' => $closedElections,
            'userVotes' => $userVotes,
        ]);
    }
}
