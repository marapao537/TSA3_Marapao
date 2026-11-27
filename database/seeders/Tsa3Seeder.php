<?php

namespace Database\Seeders;

use App\Models\Task;
use App\Models\User;
use Illuminate\Database\Seeder;
use Carbon\Carbon;

class Tsa3Seeder extends Seeder
{
    public function run(): void
    {
        $today = Carbon::today();
        $yesterday = Carbon::yesterday();
        $tomorrow = Carbon::tomorrow();

        Task::create([
            'title' => 'Review project requirements',
            'status' => 'completed',
            'task_date' => $today,
        ]);

        Task::create([
            'title' => 'Finish database design',
            'status' => 'pending',
            'task_date' => $today,
        ]);

        Task::create([
            'title' => 'Create Laravel models',
            'status' => 'pending',
            'task_date' => $today,
        ]);

        Task::create([
            'title' => 'Test the welcome page',
            'status' => 'pending',
            'task_date' => $today,
        ]);

        Task::create([
            'title' => 'Read MVC notes',
            'status' => 'completed',
            'task_date' => $yesterday,
        ]);

        Task::create([
            'title' => 'Prepare sample records',
            'status' => 'completed',
            'task_date' => $yesterday,
        ]);

        Task::create([
            'title' => 'Check application routes',
            'status' => 'pending',
            'task_date' => $tomorrow,
        ]);

        Task::create([
            'title' => 'Write the project README',
            'status' => 'pending',
            'task_date' => $tomorrow,
        ]);

        User::create([
            'username' => 'WassupWriends',
            'full_name' => 'Aldrin Brylle Marapao',
            'email' => 'aldrinmarapao@gmail.com',
        ]);
    }
}