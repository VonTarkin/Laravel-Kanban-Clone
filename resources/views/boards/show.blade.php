@extends('layouts.app')

@section('content')
    <h1 class="text-3xl font-semibold mb-6">{{ $board->name }}</h1>

    @if($board->description)
        <p class="text-lg text-gray-700 mb-4">{{ $board->description }}</p>
    @endif

    <a href="{{ route('home') }}" class="text-blue-500 hover:underline">Back to boards</a>

    <h2 class="text-2xl font-semibold mt-6">Columns</h2>

    <form method="POST" action="{{ route('columns.store', $board) }}" class="mt-4 space-y-4">
        @csrf
        <div>
            <label for="name" class="text-lg font-semibold">Column Name:</label>
            <input type="text" id="name" name="name" class="w-full p-2 border rounded-md" placeholder="Enter column name"
                required>
        </div>

        <button type="submit"
            class="w-full py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700 transition duration-300">Add
            Column</button>
    </form>

    @if($board->columns->isEmpty())
        <p class="mt-2 text-gray-600">This board has no columns yet.</p>
    @else
        <div class="flex space-x-6 overflow-x-auto mt-4">
            @foreach($board->columns as $column)
                <div class="flex-shrink-0 bg-white p-6 rounded-lg shadow-md w-80">
                    <h3 class="text-xl font-semibold mb-4">{{ $column->name }}</h3>

                    <a href="{{ route('columns.edit', $column) }}" class="text-blue-500 hover:underline">Edit Column</a>

                    <form method="POST" action="{{ route('columns.destroy', $column) }}"
                        onsubmit="return confirm('Delete this column and all its cards?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="text-red-500 hover:underline">Delete Column</button>
                    </form>

                    <h4 class="text-lg font-semibold mt-4">Add Card</h4>
                    <form method="POST" action="{{ route('cards.store', $column) }}" class="mb-4">
                        @csrf
                        <input type="text" name="title" placeholder="Card title" class="border p-2 w-full mt-2 mb-4 rounded-md">
                        <textarea name="description" placeholder="Description" class="border p-2 w-full mb-4 rounded-md"></textarea>
                        <button type="submit" class="bg-blue-500 text-white py-2 px-4 rounded-md hover:bg-blue-600">
                            Add Card
                        </button>
                    </form>

                    <div class="card-list space-y-4 min-h-[120px] p-3 bg-gray-50 rounded-md border border-dashed border-gray-300"
                        data-column-id="{{ $column->id }}">
                        @forelse($column->cards as $card)
                            <div class="bg-gray-100 p-4 rounded-md cursor-move" data-card-id="{{ $card->id }}">
                                <strong>{{ $card->title }}</strong>

                                @if($card->description)
                                    <p>{{ $card->description }}</p>
                                @endif

                                <a href="{{ route('cards.edit', $card) }}" class="text-blue-500 hover:underline">Edit</a>

                                <form method="POST" action="{{ route('cards.destroy', $card) }}"
                                    onsubmit="return confirm('Delete this card?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-500 hover:underline">Delete</button>
                                </form>
                            </div>
                        @empty
                            <p class="text-sm text-gray-400">Drop cards here</p>
                        @endforelse
                    </div>
                </div>
            @endforeach
        </div>
    @endif
@endsection