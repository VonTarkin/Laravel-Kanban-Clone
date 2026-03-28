<?php

namespace App\Http\Controllers;

use App\Models\Card;
use App\Models\Column;
use Illuminate\Http\Request;

class CardController extends Controller
{
    public function store(Request $request, Column $column)
    {
        $request->validate([
            'title' => 'required|max:255',
            'description' => 'nullable',
        ]);

        Card::create([
            'column_id' => $column->id,
            'title' => $request->title,
            'description' => $request->description,
            'position' => ($column->cards()->max('position') ?? -1) + 1,
        ]);

        return redirect()->back()->with('success', 'Card created successfully.');
    }

    public function edit(Card $card)
    {
        return view('cards.edit', compact('card'));
    }

    public function update(Request $request, Card $card)
    {
        $request->validate([
            'title' => 'required|max:255',
            'description' => 'nullable',
        ]);

        $card->update([
            'title' => $request->title,
            'description' => $request->description,
        ]);

        return redirect()->route('boards.show', $card->column->board_id)->with('success', 'Card updated successfully.');
    }

    public function destroy(Card $card)
    {
        $boardId = $card->column->board_id;

        $card->delete();

        return redirect()->route('boards.show', $boardId)->with('success', 'Card deleted successfully.');
    }

    public function reorder(Request $request)
    {
        $validated = $request->validate([
            'columns' => ['required', 'array'],
            'columns.*.column_id' => ['required', 'integer', 'exists:columns,id'],
            'columns.*.card_ids' => ['present', 'array'],
            'columns.*.card_ids.*' => ['integer', 'exists:cards,id'],
        ]);

        foreach ($validated['columns'] as $columnData) {
            $columnId = $columnData['column_id'];
            $cardIds = $columnData['card_ids'];

            foreach ($cardIds as $index => $cardId) {
                Card::where('id', $cardId)->update([
                    'column_id' => $columnId,
                    'position' => $index,
                ]);
            }
        }

        return response()->json([
            'message' => 'Cards reordered successfully.',
        ]);
    }
}