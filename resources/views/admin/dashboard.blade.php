<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <div>
                <h2 class="font-bold text-3xl text-gray-900 dark:text-white">{{ __('Admin Dashboard') }}</h2>
                <p class="text-gray-600 dark:text-gray-400 mt-1">Manage elections, monitor voting, and view analytics</p>
            </div>
            <a href="{{ route('elections.create') }}" class="bg-gradient-to-r from-purple-600 to-pink-600 text-white px-6 py-3 rounded-lg hover:shadow-lg transform hover:scale-105 transition-all font-semibold">
                + New Election
            </a>
        </div>
    </x-slot>

    <div class="py-12 bg-gray-50 dark:bg-gray-900 min-h-screen">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <!-- Stats Overview -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
                <div class="bg-white dark:bg-gray-800 rounded-xl shadow-md p-6 border border-gray-200 dark:border-gray-700 hover:shadow-xl transition-all">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-gray-600 dark:text-gray-400 text-sm font-semibold">Total Voters</p>
                            <p class="text-4xl font-bold text-gray-900 dark:text-white mt-2">{{ $totalVoters }}</p>
                        </div>
                        <div class="text-4xl">👥</div>
                    </div>
                    <div class="mt-4 pt-4 border-t border-gray-200 dark:border-gray-700">
                        <p class="text-xs text-gray-600 dark:text-gray-400">Active accounts</p>
                    </div>
                </div>

                <div class="bg-white dark:bg-gray-800 rounded-xl shadow-md p-6 border border-gray-200 dark:border-gray-700 hover:shadow-xl transition-all">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-gray-600 dark:text-gray-400 text-sm font-semibold">Total Votes</p>
                            <p class="text-4xl font-bold text-blue-600 dark:text-blue-400 mt-2">{{ $totalVotesCast }}</p>
                        </div>
                        <div class="text-4xl">🗳️</div>
                    </div>
                    <div class="mt-4 pt-4 border-t border-gray-200 dark:border-gray-700">
                        <p class="text-xs text-gray-600 dark:text-gray-400">Votes cast</p>
                    </div>
                </div>

                <div class="bg-white dark:bg-gray-800 rounded-xl shadow-md p-6 border border-gray-200 dark:border-gray-700 hover:shadow-xl transition-all">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-gray-600 dark:text-gray-400 text-sm font-semibold">Active Elections</p>
                            <p class="text-4xl font-bold text-green-600 dark:text-green-400 mt-2">{{ $activeElections }}</p>
                        </div>
                        <div class="text-4xl">📊</div>
                    </div>
                    <div class="mt-4 pt-4 border-t border-gray-200 dark:border-gray-700">
                        <p class="text-xs text-gray-600 dark:text-gray-400">In progress</p>
                    </div>
                </div>

                <div class="bg-white dark:bg-gray-800 rounded-xl shadow-md p-6 border border-gray-200 dark:border-gray-700 hover:shadow-xl transition-all">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-gray-600 dark:text-gray-400 text-sm font-semibold">Closed Elections</p>
                            <p class="text-4xl font-bold text-gray-600 dark:text-gray-400 mt-2">{{ $closedElections }}</p>
                        </div>
                        <div class="text-4xl">✅</div>
                    </div>
                    <div class="mt-4 pt-4 border-t border-gray-200 dark:border-gray-700">
                        <p class="text-xs text-gray-600 dark:text-gray-400">Completed</p>
                    </div>
                </div>
            </div>

            <!-- Top Elections by Turnout -->
            <div class="bg-white dark:bg-gray-800 rounded-xl shadow-md p-8 mb-8 border border-gray-200 dark:border-gray-700">
                <div class="mb-8">
                    <h3 class="text-2xl font-bold text-gray-900 dark:text-white">🏆 Top Elections by Turnout</h3>
                    <p class="text-gray-600 dark:text-gray-400 mt-1">Highest participation rates</p>
                </div>
                <div class="space-y-6">
                    @forelse($topElections as $index => $election)
                        <div class="flex items-center gap-6">
                            <div class="flex-shrink-0">
                                <div class="flex items-center justify-center w-12 h-12 rounded-full bg-gradient-to-br from-purple-500 to-pink-500 text-white text-xl font-bold">
                                    {{ $index + 1 }}
                                </div>
                            </div>
                            <div class="flex-1">
                                <div class="font-semibold text-gray-900 dark:text-white text-lg">{{ $election->title }}</div>
                                <div class="text-sm text-gray-600 dark:text-gray-400 mt-1">{{ $election->votes_count }} votes cast</div>
                                <div class="mt-3 w-full bg-gray-200 dark:bg-gray-700 rounded-full h-2">
                                    @php
                                        $percentage = $totalVoters > 0 ? round(($election->votes_count / $totalVoters) * 100, 1) : 0;
                                    @endphp
                                    <div class="bg-gradient-to-r from-purple-500 to-pink-500 h-2 rounded-full" style="width: {{ $percentage }}%"></div>
                                </div>
                            </div>
                            <div class="text-right">
                                <div class="text-2xl font-bold bg-gradient-to-br from-purple-600 to-pink-600 bg-clip-text text-transparent">{{ $percentage }}%</div>
                                <div class="text-xs text-gray-600 dark:text-gray-400 mt-1">participation</div>
                            </div>
                        </div>
                    @empty
                        <div class="text-center py-12">
                            <div class="text-5xl mb-4">📭</div>
                            <p class="text-gray-600 dark:text-gray-400">No elections yet. Create your first election!</p>
                        </div>
                    @endforelse
                </div>
            </div>

            <!-- Elections Management -->
            <div class="bg-white dark:bg-gray-800 rounded-xl shadow-md p-8 border border-gray-200 dark:border-gray-700">
                <div class="flex justify-between items-center mb-8">
                    <div>
                        <h3 class="text-2xl font-bold text-gray-900 dark:text-white">📋 Elections</h3>
                        <p class="text-gray-600 dark:text-gray-400 mt-1">Manage all elections and monitor participation</p>
                    </div>
                </div>
                
                <div class="overflow-x-auto">
                    <table class="w-full">
                        <thead>
                            <tr class="border-b-2 border-gray-200 dark:border-gray-700">
                                <th class="px-6 py-4 text-left text-sm font-bold text-gray-900 dark:text-white">Election Title</th>
                                <th class="px-6 py-4 text-left text-sm font-bold text-gray-900 dark:text-white">Status</th>
                                <th class="px-6 py-4 text-left text-sm font-bold text-gray-900 dark:text-white">Total Votes</th>
                                <th class="px-6 py-4 text-left text-sm font-bold text-gray-900 dark:text-white">Participation</th>
                                <th class="px-6 py-4 text-left text-sm font-bold text-gray-900 dark:text-white">Action</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                            @forelse($elections as $election)
                                <tr class="hover:bg-gray-50 dark:hover:bg-gray-700 transition-colors">
                                    <td class="px-6 py-4">
                                        <div class="font-semibold text-gray-900 dark:text-white">{{ $election->title }}</div>
                                        <div class="text-sm text-gray-600 dark:text-gray-400 mt-1">{{ substr($election->description, 0, 40) }}...</div>
                                    </td>
                                    <td class="px-6 py-4">
                                        <span class="px-3 py-1 rounded-full text-sm font-semibold {{ $election->status === 'Active' ? 'bg-green-100 dark:bg-green-900 text-green-800 dark:text-green-200' : 'bg-gray-100 dark:bg-gray-700 text-gray-800 dark:text-gray-300' }}">
                                            {{ $election->status }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-4">
                                        <div class="text-lg font-bold text-gray-900 dark:text-white">{{ $election->votes_count }}</div>
                                    </td>
                                    <td class="px-6 py-4">
                                        @php
                                            $participation = isset($electionParticipation[$election->id]) ? $electionParticipation[$election->id]['percentage'] : 0;
                                        @endphp
                                        <div class="flex items-center gap-2">
                                            <div class="w-24 bg-gray-200 dark:bg-gray-700 rounded-full h-2">
                                                <div class="bg-gradient-to-r from-blue-500 to-blue-600 h-2 rounded-full" style="width: {{ $participation }}%"></div>
                                            </div>
                                            <span class="font-semibold text-gray-900 dark:text-white">{{ $participation }}%</span>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4">
                                        <a href="{{ route('elections.show', $election) }}" class="text-purple-600 dark:text-purple-400 hover:text-pink-600 dark:hover:text-pink-400 font-semibold transition-colors">
                                            View Details →
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="px-6 py-12 text-center">
                                        <div class="text-5xl mb-4">📭</div>
                                        <p class="text-gray-600 dark:text-gray-400 text-lg">No elections found</p>
                                        <a href="{{ route('elections.create') }}" class="mt-4 inline-block text-purple-600 dark:text-purple-400 hover:text-pink-600 font-semibold">
                                            Create your first election →
                                        </a>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
