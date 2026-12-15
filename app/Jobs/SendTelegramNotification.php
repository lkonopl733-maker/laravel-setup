<?php

namespace App\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class SendTelegramNotification implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public function __construct(public readonly mixed $task)
    {
    }

    public function handle(): void
    {
        $token = env('TELEGRAM_BOT_TOKEN');
        $chatId = env('TELEGRAM_CHAT_ID');

        if (empty($token) || empty($chatId)) {
            Log::warning('TELEGRAM_BOT_TOKEN or TELEGRAM_CHAT_ID is missing');
            return;
        }

        $title = is_array($this->task)
            ? ($this->task['title'] ?? 'Без назви')
            : ($this->task->title ?? 'Без назви');

        $id = is_array($this->task)
            ? ($this->task['id'] ?? '-')
            : ($this->task->id ?? '-');

        $status = is_array($this->task)
            ? ($this->task['status'] ?? '-')
            : ($this->task->status ?? '-');

        $assignedTo = is_array($this->task)
            ? ($this->task['assigned_to'] ?? '-')
            : ($this->task->assigned_to ?? '-');

        $dueDateRaw = is_array($this->task)
            ? ($this->task['due_date'] ?? null)
            : ($this->task->due_date ?? null);

        $dueDate = '-';
        if (!empty($dueDateRaw)) {
            if (is_object($dueDateRaw) && method_exists($dueDateRaw, 'format')) {
                $dueDate = $dueDateRaw->format('Y-m-d');
            } else {
                $dueDate = (string) $dueDateRaw;
            }
        }

        $text = "<b>Нова задача #{$id}</b>\n"
            . "Назва: " . e((string) $title) . "\n"
            . "Статус: " . e((string) $status) . "\n"
            . "Виконавець: " . e((string) $assignedTo) . "\n"
            . "Дедлайн: " . e($dueDate);

        $response = Http::post("https://api.telegram.org/bot{$token}/sendMessage", [
            'chat_id' => $chatId,
            'text' => $text,
            'parse_mode' => 'HTML',
        ]);

        if ($response->failed()) {
            Log::error('Failed to send Telegram notification', [
                'status' => $response->status(),
                'body' => $response->body(),
            ]);
            return;
        }

        Log::info('Telegram notification sent', [
            'task_id' => $id,
            'chat_id' => $chatId,
        ]);
    }
}