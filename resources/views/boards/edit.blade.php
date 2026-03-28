@extends('layouts.app')

@section('content')
    <h1 class="text-3xl font-semibold mb-6">Edit Board</h1>

    <form method="POST" action="{{ route('boards.update', $board) }}" class="space-y-4">
        @csrf
        @method('PUT')

        <div>
            <label for="name" class="text-lg font-semibold">Name:</label>
            <input type="text" id="name" name="name" value="{{ old('name', $board->name) }}"
                class="w-full p-2 border rounded-md" required>
        </div>

        <div>
            <label for="description" class="text-lg font-semibold">Description:</label>
            <textarea id="description" name="description" class="w-full p-2 border rounded-md"
                rows="4">{{ old('description', $board->description) }}</textarea>
        </div>

        <button type="submit"
            class="w-full py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700 transition duration-300">Update
            Board</button>
    </form>
@endsection