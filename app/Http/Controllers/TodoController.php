<?php

namespace App\Http\Controllers;

use App\Models\Todo;
use Illuminate\Http\Request;
use Carbon\Carbon;

class TodoController extends Controller
{
    public function index()
    {
        $todos = Todo::latest()->get();
        return view('todos.index', compact('todos'));
    }

    public function create()
    {
        return view('todos.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|max:255',
        ]);

        $todo = new Todo([
            'title' => $request->title,
            'description' => $request->description,
            'is_done' => $request->has('is_done'),
            'completed_at' => $request->has('is_done') ? Carbon::now() : null,
        ]);

        $todo->save();

        return redirect()->route('todos.index')->with('success', 'To-Do berhasil ditambahkan!');
    }

    public function destroy(Todo $todo)
    {
        $todo->delete();
        return redirect()->route('todos.index')->with('success', 'To-Do berhasil dihapus!');
    }

    public function toggle(Todo $todo)
    {
        $todo->is_done = !$todo->is_done;
        $todo->completed_at = $todo->is_done ? now() : null;
        $todo->save();

        return back()->with('success', 'Status To-Do diperbarui!');
    }
}
