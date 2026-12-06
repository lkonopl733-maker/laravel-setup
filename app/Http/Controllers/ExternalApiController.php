<?php

namespace App\Http\Controllers;

use App\Services\ExternalTaskService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Throwable;

class ExternalApiController extends Controller
{
    public function __construct(
        private readonly ExternalTaskService $externalTaskService
    ) {}

    public function index(): JsonResponse
    {
        try {
            $tasks = $this->externalTaskService->getExternalTasks();

            return response()->json([
                'success' => true,
                'data' => $tasks,
            ]);
        } catch (Throwable $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 502);
        }
    }

    public function show(int $id): JsonResponse
    {
        try {
            $task = $this->externalTaskService->getExternalTaskById($id);

            return response()->json([
                'success' => true,
                'data' => $task,
            ]);
        } catch (Throwable $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 502);
        }
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'completed' => ['sometimes', 'boolean'],
            'userId' => ['sometimes', 'integer', 'min:1'],
        ]);

        try {
            $created = $this->externalTaskService->sendTaskData($validated);

            return response()->json([
                'success' => true,
                'data' => $created,
            ], 201);
        } catch (Throwable $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 502);
        }
    }
}