<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreCommentRequest;
use App\Http\Resources\CommentResource;
use App\Models\Comment;
use App\Models\Task;
use Illuminate\Http\Request;

class CommentController extends Controller
{
    // GET /api/tasks/{task}/comments
    public function index(Task $task)
    {
        $comments = $task->comments()->with('user')->paginate(15);

        return CommentResource::collection($comments);
    }

    // POST /api/tasks/{task}/comments
    public function store(StoreCommentRequest $request, Task $task)
    {
        $comment = $task->comments()->create($request->validated());

        return new CommentResource($comment->load('user'));
    }

    // GET /api/comments/{comment}   (shallow)
    public function show(Comment $comment)
    {
        $comment->load(['user', 'task']);

        return new CommentResource($comment);
    }

    // PUT/PATCH /api/comments/{comment}
    public function update(Request $request, Comment $comment)
    {
        $validated = $request->validate([
            'content' => ['sometimes', 'required', 'string', 'max:1000'],
            'user_id' => ['sometimes', 'required', 'exists:users,id'],
        ]);

        $comment->update($validated);

        return new CommentResource($comment->load('user'));
    }

    // DELETE /api/comments/{comment}
    public function destroy(Comment $comment)
    {
        $comment->delete();

        return response()->json(null, 204);
    }
}