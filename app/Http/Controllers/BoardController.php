<?php

namespace App\Http\Controllers;

use App\Models\Board;
use Illuminate\Http\Request;

class BoardController extends Controller
{
    public function index()
    {
        $boards = Board::latest()->get();

        return view('boards.index', compact('boards'));
    }

    public function create()
    {
        return view('boards.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|max:255',
            'description' => 'nullable',
        ]);

        Board::create([
            'name' => $request->name,
            'description' => $request->description,
        ]);

        return redirect()->route('home')->with('success', 'Board created successfully.');
    }

    public function show($id)
    {
        $board = Board::with('columns.cards')->findOrFail($id);

        return view('boards.show', compact('board'));
    }

    public function edit(Board $board)
    {
        return view('boards.edit', compact('board'));
    }

    public function update(Request $request, Board $board)
    {
        $request->validate([
            'name' => 'required|max:255',
            'description' => 'nullable',
        ]);

        $board->update([
            'name' => $request->name,
            'description' => $request->description,
        ]);

        return redirect()->route('boards.show', $board)->with('success', 'Board updated successfully.');
    }

    public function destroy(Board $board)
    {
        $board->delete();

        return redirect()->route('home')->with('success', 'Board deleted successfully.');
    }
}