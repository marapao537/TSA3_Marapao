<?php

namespace App\Http\Controllers;

use App\Models\Task;

class HomeController extends Controller
{
    public function index()
    {
        $tasks = Task::whereDate('task_date', today())
            ->orderBy('created_at')
            ->get();

        return view('home', compact('tasks'));
    }
}