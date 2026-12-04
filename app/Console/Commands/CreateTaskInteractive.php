<?php

namespace App\Console\Commands;

use App\Models\Task;
use Illuminate\Console\Command;

class CreateTaskInteractive extends Command
{
    protected $signature = 'tasks:create-interactive';

    protected $description = 'Інтерактивне створення нового завдання через консоль';

    public function handle(): int
    {
        $title = $this->ask('Введіть назву завдання');
        $description = $this->ask('Введіть опис завдання (можна залишити порожнім)');
        $projectId = $this->ask('Введіть ID проєкту');
        $authorId = $this->ask('Введіть ID автора', '1');
        $dueDate = $this->ask('Введіть дедлайн (наприклад, 2026-12-20 або залиште порожнім)');
        $assignedTo = $this->ask('Введіть ID виконавця (наприклад, 1 або залиште порожнім)');

        $status = $this->choice(
            'Оберіть статус завдання',
            ['new', 'in_progress', 'done'],
            0
        );

        $data = [
            'title' => $title,
            'description' => ($description !== null && $description !== '') ? $description : null,
            'project_id' => ($projectId !== null && $projectId !== '' && (int) $projectId > 0) ? (int) $projectId : null,
            'author_id' => ($authorId !== null && $authorId !== '' && (int) $authorId > 0) ? (int) $authorId : 1,
            'assigned_to' => ($assignedTo !== null && $assignedTo !== '' && (int) $assignedTo > 0) ? (int) $assignedTo : null,
            'due_date' => ($dueDate !== null && $dueDate !== '') ? $dueDate : null,
            'status' => $status,
        ];

        $this->newLine();
        $this->line('Перевірте введені дані:');
        foreach ($data as $key => $value) {
            $this->line(" - {$key}: " . ($value ?? 'null'));
        }

        if (!$this->confirm('Зберегти це завдання в базі даних?', true)) {
            $this->warn('Створення завдання скасовано.');

            return self::SUCCESS;
        }

        $task = Task::create($data);

        $this->info("Завдання успішно створено. ID: {$task->id}");

        return self::SUCCESS;
    }
}