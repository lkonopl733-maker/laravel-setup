<?php

namespace App\Listeners;

use App\Events\TaskCreated;
use App\Jobs\SendTelegramNotification;
use Illuminate\Support\Facades\Log;

class NotifyAssignee
{
    public function handle(TaskCreated $event): void
    {
        $task = $event->task;

        if (!empty($task->assigned_to)) {
            Log::info('Assignee notified about new task', [
                'task_id' => $task->id,
                'title' => $task->title,
                'assigned_to' => $task->assigned_to,
            ]);
        }

        SendTelegramNotification::dispatch($task);
    }
}