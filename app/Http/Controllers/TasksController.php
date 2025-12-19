<?php

namespace App\Http\Controllers;

use App\Models\tasks;
use App\Http\Requests\StoretasksRequest;
use App\Http\Requests\UpdatetasksRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class TasksController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        //
        if ($request->ajax()) {
            $tasks = tasks::latest()->get();
            return response()->json(['tasks' => $tasks]);
        }
        return view('task.task');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoretasksRequest $request)
    {
        //
        $validator = Validator::make($request->all(), [
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
        ]);
        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()]);
        }

        $task = tasks::create([
            'title' => $request->input('title'),
            'description' => $request->input('description'),
        ]);
        return response()->json(['success' => $task]);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
        $tasks = tasks::find($id);
        return response()->json(['task' => $tasks]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(tasks $tasks)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdatetasksRequest $request, string $id)
    {
        //
        $validator = Validator::make($request->all(), [
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
        ]);
        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()]);
        }

        $tasks = tasks::find($id);
        $tasks->title = $request->title;
        $tasks->description = $request->description;
        $tasks->save();
        return response()->json(['success' => $tasks]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
        $task = tasks::find($id);
        $task->delete();
        return response()->json(['success' => 1]);
    }
}
