<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ isset($election) ? __('Edit Election') : __('Create Election') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <form action="{{ isset($election) ? route('elections.update', $election) : route('elections.store') }}" method="POST">
                    @csrf
                    @if(isset($election))
                        @method('PUT')
                    @endif

                    <div class="mb-4">
                        <label class="block text-sm font-medium mb-1">Title</label>
                        <input type="text" name="title" required value="{{ $election->title ?? '' }}" class="w-full border rounded px-3 py-2 @error('title') border-red-500 @enderror">
                        @error('title')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label class="block text-sm font-medium mb-1">Description</label>
                        <textarea name="description" rows="4" class="w-full border rounded px-3 py-2 @error('description') border-red-500 @enderror">{{ $election->description ?? '' }}</textarea>
                        @error('description')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="grid grid-cols-2 gap-4 mb-4">
                        <div>
                            <label class="block text-sm font-medium mb-1">Start Date</label>
                            <input type="datetime-local" name="start_date" required value="{{ $election->start_date ? $election->start_date->format('Y-m-d\TH:i') : '' }}" class="w-full border rounded px-3 py-2 @error('start_date') border-red-500 @enderror">
                            @error('start_date')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label class="block text-sm font-medium mb-1">End Date</label>
                            <input type="datetime-local" name="end_date" required value="{{ $election->end_date ? $election->end_date->format('Y-m-d\TH:i') : '' }}" class="w-full border rounded px-3 py-2 @error('end_date') border-red-500 @enderror">
                            @error('end_date')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <div class="mb-6">
                        <label class="block text-sm font-medium mb-1">Status</label>
                        <select name="status" required class="w-full border rounded px-3 py-2">
                            <option value="Active" {{ isset($election) && $election->status === 'Active' ? 'selected' : '' }}>Active</option>
                            <option value="Closed" {{ isset($election) && $election->status === 'Closed' ? 'selected' : '' }}>Closed</option>
                        </select>
                        @error('status')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="flex gap-2">
                        <button type="submit" class="bg-blue-600 text-white px-6 py-2 rounded hover:bg-blue-700">
                            {{ isset($election) ? __('Update Election') : __('Create Election') }}
                        </button>
                        <a href="{{ route('elections.index') }}" class="bg-gray-600 text-white px-6 py-2 rounded hover:bg-gray-700">
                            {{ __('Cancel') }}
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
