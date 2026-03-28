<?php

namespace App\Http\Controllers;

use App\Models\Board;
use App\Models\Column;
use Illuminate\Http\Request;

class ColumnController extends Controller
{
    public function store(Request $request, Board $board)
    {
        $request->validate([
            'name' => 'required|max:255',
        ]);

        Column::create([
            'board_id' => $board->id,
            'name' => $request->name,
            'position' => ($board->columns()->max('position') ?? -1) + 1,
        ]);

        return redirect()->back()->with('success', 'Column created successfully.');
    }

    public function edit(Column $column)
    {
        return view('columns.edit', compact('column'));
    }

    public function update(Request $request, Column $column)
    {
        $request->validate([
            'name' => 'required|max:255',
        ]);

        $column->update([
            'name' => $request->name,
        ]);

        return redirect()->route('boards.show', $column->board_id)->with('success', 'Column updated successfully.');
    }

    public function destroy(Column $column)
    {
        $boardId = $column->board_id;

        $column->delete();

        return redirect()->route('boards.show', $boardId)->with('success', 'Column deleted successfully.');
    }
}