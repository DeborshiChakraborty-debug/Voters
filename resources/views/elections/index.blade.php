<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Elections') }}
            </h2>
            @if(auth()->user()->role === 'admin')
                <a href="{{ route('elections.create') }}" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
                    {{ __('Create Election') }}
                </a>
            @endif
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            @if($elections->count() > 0)
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    @foreach($elections as $election)
                        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                            <div class="flex justify-between items-start mb-4">
                                <div>
                                    <h3 class="text-lg font-semibold">{{ $election->title }}</h3>
                                    <p class="text-sm text-gray-600">{{ $election->description }}</p>
                                </div>
                                <span class="px-2 py-1 rounded text-sm {{ $election->status === 'Active' ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                                    {{ $election->status }}
                                </span>
                            </div>
                            
                            <div class="mb-4">
                                <p class="text-sm text-gray-600">
                                    <strong>Candidates:</strong> {{ $election->candidates->count() }}
                                </p>
                                <p class="text-sm text-gray-600">
                                    <strong>Votes:</strong> {{ $election->votes_count }}
                                </p>
                            </div>
                            
                            <div class="flex gap-2">
                                <a href="{{ route('elections.show', $election) }}" class="flex-1 text-center bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
                                    View
                                </a>
                                @if(auth()->user()->role === 'admin')
                                    <a href="{{ route('elections.edit', $election) }}" class="flex-1 text-center bg-gray-600 text-white px-4 py-2 rounded hover:bg-gray-700">
                                        Edit
                                    </a>
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>

                <!-- Pagination -->
                <div class="mt-6">
                    {{ $elections->links() }}
                </div>
            @else
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 text-center">
                    <p class="text-gray-500">No elections found</p>
                    @if(auth()->user()->role === 'admin')
                        <a href="{{ route('elections.create') }}" class="inline-block mt-4 bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
                            Create First Election
                        </a>
                    @endif
                </div>
            @endif
        </div>
    </div>
</x-app-layout>
