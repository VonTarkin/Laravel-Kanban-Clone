@extends('layouts.app')

@section('content')
    <h1 class="text-3xl font-semibold mb-6">Edit Card</h1>

    <form method="POST" action="{{ route('cards.update', $card) }}" class="space-y-4">
        @csrf
        @method('PUT')

        <div>
            <label for="title" class="text-lg font-semibold">Title:</label>
            <input type="text" id="title" name="title" value="{{ old('title', $card->title) }}"
                class="w-full p-2 border rounded-md" required>
        </div>

        <div>
            <label for="description" class="text-lg font-semibold">Description:</label>
            <textarea id="description" name="description" class="w-full p-2 border rounded-md"
                rows="4">{{ old('description', $card->description) }}</textarea>
        </div>

        <button type="submit"
            class="w-full py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700 transition duration-300">Update
            Card</button>
    </form>
@endsection