<?php

namespace Database\Seeders;

use App\Models\Task;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'username' => 'vincentluke',
            'full_name' => 'Vincent Luke',
            'email' => 'vincent.luke@example.com',
        ]);

        Task::insert([
            ['title' => 'Review the daily priority list', 'status' => 'completed', 'task_date' => today(), 'created_at' => now(), 'updated_at' => now()],
            ['title' => 'Finish the Laravel assessment', 'status' => 'pending', 'task_date' => today(), 'created_at' => now(), 'updated_at' => now()],
            ['title' => 'Check project routes and tests', 'status' => 'pending', 'task_date' => today(), 'created_at' => now(), 'updated_at' => now()],
            ['title' => 'Organize submission files', 'status' => 'completed', 'task_date' => today(), 'created_at' => now(), 'updated_at' => now()],
            ['title' => 'Prepare the task database plan', 'status' => 'completed', 'task_date' => today()->subDay(), 'created_at' => now(), 'updated_at' => now()],
            ['title' => 'Write the project reflection', 'status' => 'pending', 'task_date' => today()->addDay(), 'created_at' => now(), 'updated_at' => now()],
            ['title' => 'Capture final application screenshots', 'status' => 'pending', 'task_date' => today()->addDay(), 'created_at' => now(), 'updated_at' => now()],
            ['title' => 'Submit the hosted application link', 'status' => 'pending', 'task_date' => today()->addWeek(), 'created_at' => now(), 'updated_at' => now()],
        ]);
    }
}
