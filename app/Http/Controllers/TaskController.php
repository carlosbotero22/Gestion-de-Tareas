<?php

namespace App\Http\Controllers;

use App\Models\Task;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Notifications\TaskCreated;
use App\Http\Requests\StoreTaskRequest;

class TaskController extends Controller
{
    public function index(Request $request)
    {
        $query = Auth::user()->tasks();

        if ($request->has('search')) {
            $query->where('titulo', 'like', '%' . $request->search . '%');
        }

        $tasks = $query->orderBy('fecha_vencimiento', 'asc')->paginate(5);

        return view('tasks.index', compact('tasks'));
    }

    public function create()
    {
        return view('tasks.create');
    }

    
    public function store(StoreTaskRequest $request) 
    {
        $task = Auth::user()->tasks()->create($request->validated());
        Auth::user()->notify(new \App\Notifications\TaskCreated($task));

        return redirect()->route('tasks.index')->with('success', 'Tarea creada exitosamente.');
    }

    public function complete($id)
    {
        $task = Task::findOrFail($id);
        $task->completado = true;
        $task->save();

        Auth::user()->notify(new \App\Notifications\TaskCompletedNotification($task));
        return redirect()->route('tasks.index')->with('success', '¡Tarea completada!');
    }

    public function destroy($id)
    {
        $task = \App\Models\Task::findOrFail($id);
        $task->delete();
        return back()->with('success', 'Tarea eliminada.');
    }
}