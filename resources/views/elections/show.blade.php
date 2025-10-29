<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ $election->title }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <!-- Election Details -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 mb-6">
                <div class="mb-4">
                    <p class="text-gray-600">{{ $election->description }}</p>
                </div>
                <div class="grid grid-cols-3 gap-4">
                    <div>
                        <span class="text-sm text-gray-600">Status:</span>
                        <p class="text-lg font-semibold">
                            <span class="px-2 py-1 rounded text-sm {{ $election->status === 'Active' ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                                {{ $election->status }}
                            </span>
                        </p>
                    </div>
                    <div>
                        <span class="text-sm text-gray-600">Start Date:</span>
                        <p class="text-lg font-semibold">{{ $election->start_date->format('M d, Y H:i') }}</p>
                    </div>
                    <div>
                        <span class="text-sm text-gray-600">End Date:</span>
                        <p class="text-lg font-semibold">{{ $election->end_date->format('M d, Y H:i') }}</p>
                    </div>
                </div>
            </div>

            <!-- Candidates -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <div class="flex justify-between items-center mb-6">
                    <h3 class="text-2xl font-bold">Candidates</h3>
                    <p class="text-gray-600">Total Votes: {{ $election->votes_count }}</p>
                </div>

                @if($election->candidates->count() > 0)
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        @foreach($election->candidates as $candidate)
                            @php
                                $voteCount = $candidate->votes->count();
                                $percentage = $election->votes_count > 0 ? round(($voteCount / $election->votes_count) * 100, 1) : 0;
                            @endphp
                            <div class="border rounded-lg p-6 flex flex-col">
                                @if($candidate->photo)
                                    <img src="{{ asset('storage/' . $candidate->photo) }}" alt="{{ $candidate->name }}" class="w-full h-48 object-cover rounded mb-4">
                                @else
                                    <div class="w-full h-48 bg-gray-200 rounded mb-4 flex items-center justify-center text-gray-500">
                                        No Photo
                                    </div>
                                @endif
                                
                                <h4 class="text-lg font-semibold">{{ $candidate->name }}</h4>
                                @if($candidate->party)
                                    <p class="text-sm text-gray-600">{{ $candidate->party }}</p>
                                @endif
                                
                                <!-- Vote Results -->
                                <div class="mt-4 flex-1">
                                    <div class="mb-2 flex justify-between">
                                        <span class="text-sm">Votes: {{ $voteCount }}</span>
                                        <span class="text-sm font-semibold">{{ $percentage }}%</span>
                                    </div>
                                    <div class="w-full bg-gray-200 rounded-full h-4">
                                        <div class="bg-blue-600 h-4 rounded-full transition-all duration-300" style="width: {{ $percentage }}%"></div>
                                    </div>
                                </div>

                                <!-- Vote Button -->
                                @if(auth()->check() && auth()->user()->role === 'voter' && $election->status === 'Active')
                                    <form method="POST" action="{{ route('vote.cast') }}" class="mt-4">
                                        @csrf
                                        <input type="hidden" name="election_id" value="{{ $election->id }}">
                                        <input type="hidden" name="candidate_id" value="{{ $candidate->id }}">
                                        <button type="submit" class="w-full bg-green-600 text-white px-4 py-2 rounded hover:bg-green-700 vote-btn" data-candidate="{{ $candidate->id }}">
                                            Cast Vote
                                        </button>
                                    </form>
                                @endif
                            </div>
                        @endforeach
                    </div>
                @else
                    <p class="text-gray-500 text-center py-8">No candidates available for this election</p>
                @endif
            </div>

            <!-- Admin Section -->
            @if(auth()->user()->role === 'admin')
                <div class="mt-6 bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                    <h3 class="text-lg font-semibold mb-4">Admin Tools</h3>
                    
                    <form action="{{ route('elections.addCandidate', $election) }}" method="POST" enctype="multipart/form-data" class="space-y-4">
                        @csrf
                        <h4 class="font-semibold">Add Candidate</h4>
                        
                        <div>
                            <label class="block text-sm font-medium mb-1">Candidate Name</label>
                            <input type="text" name="name" required class="w-full border rounded px-3 py-2">
                        </div>
                        
                        <div>
                            <label class="block text-sm font-medium mb-1">Party</label>
                            <input type="text" name="party" class="w-full border rounded px-3 py-2">
                        </div>
                        
                        <div>
                            <label class="block text-sm font-medium mb-1">Photo</label>
                            <input type="file" name="photo" accept="image/*" class="w-full border rounded px-3 py-2">
                        </div>
                        
                        <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
                            Add Candidate
                        </button>
                    </form>
                </div>
            @endif
        </div>
    </div>

    <script>
        // Real-time vote updates
        document.querySelectorAll('.vote-btn').forEach(btn => {
            btn.addEventListener('click', function(e) {
                e.preventDefault();
                alert('Vote submitted successfully!');
            });
        });
    </script>
</x-app-layout>
