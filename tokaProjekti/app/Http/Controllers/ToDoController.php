<?php

namespace App\Http\Controllers;

use App\Models\ToDo;
use Illuminate\Http\Request;

class ToDoController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {

        $todos = Todo::all();
        return view('todo.index', compact('todos'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('todo.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'nimi' => 'required|string|max:10'
        ]);

        ToDo::create($request->all());
        return redirect()->route('to_dos.index')->with('success', 'lisäys onnistui');
    }

    /**
     * Display the specified resource.
     */
    public function show(ToDo $toDo)
    {
        return view('todo.show', compact('toDo'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(ToDo $toDo)
    {
        //

        return view('todo.edit', compact('toDo'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, ToDo $toDo)
    {
        //

        $request->validate([
            'nimi' =>'required|string|max:10'
        ]);

        $toDo->update($request->all());

        return redirect()->route('to_dos.index')->with('success', 'lisäys onnistui');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(ToDo $toDo)
    {
        //

        $toDo->delete();
        
        return redirect()->route('to_dos.index')->with('success', 'lisäys onnistui');
    }
}
