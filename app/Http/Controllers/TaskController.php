<?php

namespace App\Http\Controllers;

use App\Models\Task;

class TaskController extends Controller
{
    public function today()
    {
        $tasks = Task::today()->orderBy('status')->orderBy('id')->get();
        $completedCount = $tasks->where('status', 'completed')->count();
        $progress = $tasks->isEmpty() ? 0 : (int) round(($completedCount / $tasks->count()) * 100);

        return view('tasks.today', compact('tasks', 'completedCount', 'progress'));
    }

    public function index()
    {
        $tasks = Task::orderBy('task_date')->orderBy('status')->orderBy('id')->get();

        return view('tasks.index', compact('tasks'));
    }
}
