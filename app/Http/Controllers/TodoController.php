<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Todo;

class TodoController extends Controller
{
    // Show all todos
    public function index()
    {
        $todos = Todo::orderBy('order')->get();
        return view('todos.index', compact('todos'));
    }

    // Add a new todo
    public function store(Request $request)
    {
        $todo = Todo::create([
            'title' => $request->title,
            'order' => Todo::count(),
        ]);
        return response()->json($todo);
    }

    // Update a todo (for marking completed or updating title)
    public function update(Request $request, $id)
    {
        $todo = Todo::findOrFail($id);
        $todo->update($request->all());
        return response()->json($todo);
    }

    // Delete a todo
    public function destroy($id)
    {
        Todo::destroy($id);
        return response()->json(['success' => true]);
    }

    // Reorder todos after drag-and-drop
    public function reorder(Request $request)
    {
        foreach ($request->order as $index => $id) {
            $todo = Todo::find($id);
            $todo->order = $index;
            $todo->save();
        }
        return response()->json(['success' => true]);
    }
}
