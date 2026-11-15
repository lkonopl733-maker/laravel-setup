<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Project;
use App\Models\Task;
use App\Models\Comment;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Створити 3 тестових користувачів
        $users = User::factory(3)->create();

        $users->each(function ($user) use ($users) {
            // 2. Для кожного користувача створити по 2 проєкти
            $projects = Project::factory(2)->create([
                'user_id' => $user->id,
            ]);

            $projects->each(function ($project) use ($users) {
                // 3. Для кожного проєкту створити по 5 задач
                $tasks = Task::factory(5)->create([
                    'project_id' => $project->id,
                    'author_id' => $project->user_id,
                    'assigned_to' => $users->random()->id,
                ]);

                $tasks->each(function ($task) use ($users) {
                    // 4. Додати по 2-3 коментарі до кожної задачі від різних користувачів
                    Comment::factory(rand(2, 3))->create([
                        'task_id' => $task->id,
                        'user_id' => $users->random()->id,
                    ]);
                });
            });
        });
    }
}