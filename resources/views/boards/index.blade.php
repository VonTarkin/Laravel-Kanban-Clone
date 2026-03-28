@extends('layouts.app')

@section('content')
    <h1 class="text-3xl font-semibold mb-6">Boards</h1>

    <div class="space-y-4">
        @foreach($boards as $board)
            <div class="bg-white p-6 rounded-lg shadow-md hover:shadow-lg transition duration-300">
                <a href="{{ route('boards.show', $board) }}"
                    class="text-2xl font-semibold text-blue-600 hover:underline">{{ $board->name }}</a>
                <p class="text-gray-500 mt-2">{{ $board->description ?? 'No description' }}</p>

                <div class="mt-4 flex justify-between items-center">
                    <a href="{{ route('boards.edit', $board) }}" class="text-blue-500 hover:underline">Edit</a>

                    <form method="POST" action="{{ route('boards.destroy', $board) }}"
                        onsubmit="return confirm('Delete this board and all its columns and cards?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="text-red-500 hover:underline">Delete</button>
                    </form>
                </div>
            </div>
        @endforeach
    </div>
@endsection