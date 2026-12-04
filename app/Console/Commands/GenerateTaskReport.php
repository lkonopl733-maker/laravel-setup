<?php

namespace App\Console\Commands;

use App\Models\Task;
use Illuminate\Console\Command;

class GenerateTaskReport extends Command
{
    protected $signature = 'tasks:report {--project_id=}';

    protected $description = 'Виводить звіт за задачами з можливістю фільтрації за project_id';

    public function handle(): int
    {
        $projectId = $this->option('project_id');

        $query = Task::query()->orderBy('id');

        if (!is_null($projectId) && $projectId !== '') {
            $query->where('project_id', $projectId);
        }

        $tasks = $query->get();

        if ($tasks->isEmpty()) {
            $message = (!is_null($projectId) && $projectId !== '')
                ? "Задач для проєкту з ID={$projectId} не знайдено."
                : 'Задач у базі даних не знайдено.';

            $this->warn($message);

            return self::SUCCESS;
        }

        $headerMessage = (!is_null($projectId) && $projectId !== '')
            ? "Звіт за задачами (project_id={$projectId}):"
            : 'Звіт за всіма задачами:';

        $this->info($headerMessage);

        $rows = $tasks->map(function (Task $task) {
            return [
                $task->id,
                $task->title,
                $task->status,
                $task->due_date ?? '-',
            ];
        })->toArray();

        $this->table(
            ['ID', 'Назва', 'Статус', 'Дедлайн'],
            $rows
        );

        return self::SUCCESS;
    }
}