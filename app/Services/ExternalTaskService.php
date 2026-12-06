<?php

namespace App\Services;

use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use RuntimeException;
use Throwable;

class ExternalTaskService
{
    private const BASE_URL = 'https://jsonplaceholder.typicode.com/todos';

    public function getExternalTasks(): array
    {
        try {
            $response = Http::timeout(5)
                ->acceptJson()
                ->get(self::BASE_URL);

            if ($response->failed()) {
                Log::error('Failed to fetch external tasks', [
                    'url' => self::BASE_URL,
                    'status' => $response->status(),
                    'body' => $response->body(),
                ]);

                throw new RuntimeException(
                    "Не вдалося отримати список зовнішніх задач (HTTP {$response->status()})."
                );
            }

            Log::info('Fetched external tasks successfully', [
                'url' => self::BASE_URL,
                'status' => $response->status(),
            ]);

            $data = $response->json();

            return is_array($data) ? $data : [];
        } catch (ConnectionException $e) {
            Log::error('Connection error while fetching external tasks', [
                'url' => self::BASE_URL,
                'message' => $e->getMessage(),
            ]);

            throw new RuntimeException('Помилка з’єднання із зовнішнім сервісом задач.', 0, $e);
        } catch (Throwable $e) {
            if (!$e instanceof RuntimeException) {
                Log::error('Unexpected error while fetching external tasks', [
                    'url' => self::BASE_URL,
                    'message' => $e->getMessage(),
                ]);
            }

            throw $e;
        }
    }

    public function getExternalTaskById(int|string $id): array
    {
        $url = self::BASE_URL . '/' . $id;

        try {
            $response = Http::timeout(5)
                ->acceptJson()
                ->get($url);

            if ($response->failed()) {
                Log::error('Failed to fetch external task by ID', [
                    'url' => $url,
                    'task_id' => $id,
                    'status' => $response->status(),
                    'body' => $response->body(),
                ]);

                throw new RuntimeException(
                    "Не вдалося отримати зовнішню задачу з ID {$id} (HTTP {$response->status()})."
                );
            }

            Log::info('Fetched external task by ID successfully', [
                'url' => $url,
                'task_id' => $id,
                'status' => $response->status(),
            ]);

            $data = $response->json();

            return is_array($data) ? $data : [];
        } catch (ConnectionException $e) {
            Log::error('Connection error while fetching external task by ID', [
                'url' => $url,
                'task_id' => $id,
                'message' => $e->getMessage(),
            ]);

            throw new RuntimeException("Помилка з’єднання під час запиту задачі {$id}.", 0, $e);
        } catch (Throwable $e) {
            if (!$e instanceof RuntimeException) {
                Log::error('Unexpected error while fetching external task by ID', [
                    'url' => $url,
                    'task_id' => $id,
                    'message' => $e->getMessage(),
                ]);
            }

            throw $e;
        }
    }

    public function sendTaskData(array $data): array
    {
        $payload = [
            'title' => (string) ($data['title'] ?? ''),
            'completed' => (bool) ($data['completed'] ?? false),
            'userId' => (int) ($data['userId'] ?? 1),
        ];

        try {
            $response = Http::timeout(5)
                ->acceptJson()
                ->asJson()
                ->post(self::BASE_URL, $payload);

            if (!$response->successful() || $response->failed()) {
                Log::error('Failed to send external task data', [
                    'url' => self::BASE_URL,
                    'status' => $response->status(),
                    'payload' => $payload,
                    'body' => $response->body(),
                ]);

                throw new RuntimeException(
                    "Не вдалося експортувати задачу у зовнішній сервіс (HTTP {$response->status()})."
                );
            }

            Log::info('Sent external task data successfully', [
                'url' => self::BASE_URL,
                'status' => $response->status(),
                'title' => $payload['title'],
                'userId' => $payload['userId'],
            ]);

            $result = $response->json();

            return is_array($result) ? $result : [];
        } catch (ConnectionException $e) {
            Log::error('Connection error while sending external task data', [
                'url' => self::BASE_URL,
                'payload' => $payload,
                'message' => $e->getMessage(),
            ]);

            throw new RuntimeException('Помилка з’єднання під час експорту задачі.', 0, $e);
        } catch (Throwable $e) {
            if (!$e instanceof RuntimeException) {
                Log::error('Unexpected error while sending external task data', [
                    'url' => self::BASE_URL,
                    'payload' => $payload,
                    'message' => $e->getMessage(),
                ]);
            }

            throw $e;
        }
    }
}