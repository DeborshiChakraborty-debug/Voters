<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <div>
                <h2 class="font-bold text-3xl text-gray-900 dark:text-white">{{ __('Voter Dashboard') }}</h2>
                <p class="text-gray-600 dark:text-gray-400 mt-1">Participate in elections and track your voting history</p>
            </div>
        </div>
    </x-slot>

    <div class="py-12 bg-gray-50 dark:bg-gray-900 min-h-screen">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <!-- Active Elections -->
            <div class="mb-12">
                <div class="flex items-center justify-between mb-8">
                    <div>
                        <h3 class="text-3xl font-bold text-gray-900 dark:text-white">📋 Active Elections</h3>
                        <p class="text-gray-600 dark:text-gray-400 mt-1">Cast your vote in these upcoming elections</p>
                    </div>
                    <div class="px-4 py-2 bg-blue-100 dark:bg-blue-900 rounded-lg">
                        <p class="text-blue-700 dark:text-blue-300 font-semibold">{{ count($activeElections) }} Elections</p>
                    </div>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    @forelse($activeElections as $election)
                        <div class="bg-white dark:bg-gray-800 rounded-xl shadow-md hover:shadow-xl transition-all duration-300 overflow-hidden border border-gray-200 dark:border-gray-700 group">
                            <div class="bg-gradient-to-r from-blue-500 to-blue-600 h-32 relative overflow-hidden">
                                <div class="absolute inset-0 opacity-10 group-hover:opacity-20 transition-opacity" style="background: radial-gradient(circle at 30% 70%, rgba(255,255,255,0.5), transparent 50%)"></div>
                            </div>
                            <div class="p-6 -mt-8 relative z-10">
                                <div class="flex items-start justify-between mb-4">
                                    <div>
                                        <h4 class="text-xl font-bold text-gray-900 dark:text-white mb-2">{{ $election->title }}</h4>
                                        <p class="text-sm text-gray-600 dark:text-gray-400">{{ $election->description }}</p>
                                    </div>
                                    @if($userVotes->has($election->id))
                                        <span class="bg-green-100 dark:bg-green-900 text-green-800 dark:text-green-200 px-3 py-1 rounded-full text-xs font-semibold whitespace-nowrap ml-2">✓ Voted</span>
                                    @else
                                        <span class="bg-yellow-100 dark:bg-yellow-900 text-yellow-800 dark:text-yellow-200 px-3 py-1 rounded-full text-xs font-semibold whitespace-nowrap ml-2">⏳ Pending</span>
                                    @endif
                                </div>
                                
                                <div class="mb-6 pt-4 border-t border-gray-200 dark:border-gray-700">
                                    <div class="flex items-center justify-between">
                                        <span class="text-sm text-gray-600 dark:text-gray-400">Total Votes</span>
                                        <span class="text-2xl font-bold text-blue-600 dark:text-blue-400">{{ $election->votes_count }}</span>
                                    </div>
                                </div>
                                
                                @if(!$userVotes->has($election->id))
                                    <a href="{{ route('elections.show', $election) }}" class="w-full inline-block bg-gradient-to-r from-blue-600 to-blue-700 text-white px-4 py-3 rounded-lg hover:shadow-lg transform hover:scale-105 transition-all font-semibold text-center">
                                        Cast Your Vote →
                                    </a>
                                @else
                                    <a href="{{ route('elections.show', $election) }}" class="w-full inline-block bg-gray-200 dark:bg-gray-700 text-gray-800 dark:text-gray-300 px-4 py-3 rounded-lg hover:shadow-lg transition-all font-semibold text-center">
                                        View Results
                                    </a>
                                @endif
                            </div>
                        </div>
                    @empty
                        <div class="col-span-full text-center py-16 bg-white dark:bg-gray-800 rounded-xl border border-gray-200 dark:border-gray-700">
                            <div class="text-5xl mb-4">🗳️</div>
                            <p class="text-gray-600 dark:text-gray-400 text-lg">No active elections at the moment</p>
                            <p class="text-gray-500 dark:text-gray-500 mt-2">Check back soon for new voting opportunities</p>
                        </div>
                    @endforelse
                </div>
            </div>

            <!-- Closed Elections -->
            <div>
                <div class="flex items-center justify-between mb-8">
                    <div>
                        <h3 class="text-3xl font-bold text-gray-900 dark:text-white">✅ Closed Elections</h3>
                        <p class="text-gray-600 dark:text-gray-400 mt-1">View results from past elections</p>
                    </div>
                    <div class="px-4 py-2 bg-gray-100 dark:bg-gray-700 rounded-lg">
                        <p class="text-gray-700 dark:text-gray-300 font-semibold">{{ count($closedElections) }} Elections</p>
                    </div>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    @forelse($closedElections as $election)
                        <div class="bg-white dark:bg-gray-800 rounded-xl shadow-md hover:shadow-xl transition-all duration-300 overflow-hidden border border-gray-200 dark:border-gray-700 opacity-75 hover:opacity-100 group">
                            <div class="bg-gradient-to-r from-gray-400 to-gray-500 h-32 relative overflow-hidden">
                                <div class="absolute inset-0 opacity-10 group-hover:opacity-20 transition-opacity" style="background: radial-gradient(circle at 30% 70%, rgba(255,255,255,0.5), transparent 50%)"></div>
                            </div>
                            <div class="p-6 -mt-8 relative z-10">
                                <div class="mb-4">
                                    <h4 class="text-xl font-bold text-gray-900 dark:text-white mb-2">{{ $election->title }}</h4>
                                    <p class="text-sm text-gray-600 dark:text-gray-400">{{ $election->description }}</p>
                                </div>
                                
                                <div class="mb-6 pt-4 border-t border-gray-200 dark:border-gray-700">
                                    <div class="flex items-center justify-between">
                                        <span class="text-sm text-gray-600 dark:text-gray-400">Total Votes</span>
                                        <span class="text-2xl font-bold text-gray-600 dark:text-gray-400">{{ $election->votes_count }}</span>
                                    </div>
                                </div>
                                
                                <a href="{{ route('elections.show', $election) }}" class="w-full inline-block bg-gray-200 dark:bg-gray-700 text-gray-800 dark:text-gray-300 px-4 py-3 rounded-lg hover:shadow-lg transition-all font-semibold text-center">
                                    View Final Results
                                </a>
                            </div>
                        </div>
                    @empty
                        <div class="col-span-full text-center py-16 bg-white dark:bg-gray-800 rounded-xl border border-gray-200 dark:border-gray-700">
                            <div class="text-5xl mb-4">🗳️</div>
                            <p class="text-gray-600 dark:text-gray-400 text-lg">No closed elections yet</p>
                            <p class="text-gray-500 dark:text-gray-500 mt-2">Your voting history will appear here</p>
                        </div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
