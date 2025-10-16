<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ToDoList;

class ToDoListController extends Controller
{
    public function index()
    {
        $toDoList = ToDoList::all();
        return view('toDoLists.index', compact('toDoList'));
    }

    public function create()
    {
        return view('toDoLists.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|max:255',
            'description' => 'required',
        ]);

        $toDoList = new ToDoList();
        $toDoList->title = $request->input('title');
        $toDoList->description = $request->input('description');
        $toDoList->save();

        return redirect()->route('toDoList.index')
            ->with('success', 'Task created successfully!');
    }

 
    public function edit($id)
    {
        $toDoList = ToDoList::findOrFail($id);
        return view('toDoLists.edit', compact('toDoList'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'title' => 'required|max:255',
            'description' => 'required',
        ]);

        $toDoList = ToDoList::findOrFail($id);
        $toDoList->title = $request->input('title');
        $toDoList->description = $request->input('description');
        $toDoList->save();

        return redirect()->route('toDoList.index')
            ->with('success', 'Task updated successfully!');
    }

    public function destroy($id)
    {
        $toDoList = ToDoList::findOrFail($id);
        $toDoList->delete();

        return redirect()->route('toDoList.index')
            ->with('success', 'Task deleted successfully!');
    }
}
