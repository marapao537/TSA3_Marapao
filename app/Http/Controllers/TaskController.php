<?php

namespace App\Http\Controllers;

use App\Models\Task;

class TaskController extends Controller
{
    public function index()
    {
        $tasks = Task::orderBy('task_date')
            ->orderBy('created_at')
            ->get();

        return view('tasks.index', compact('tasks'));
    }
}