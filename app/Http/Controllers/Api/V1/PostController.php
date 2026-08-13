<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Http\Requests\StorePostRequest;
use App\Http\Requests\UpdatePostRequest;
use App\Http\Resources\PostResource;
use App\Models\Post;
use Illuminate\Support\Str;

class PostController extends Controller
{
    public function index(Request $request)
    {
        $posts = Post::query()
            ->with([
                'user',
                'tags',
            ])
            ->withCount('comments')
            ->latest()
            ->paginate(15);

        return PostResource::collection($posts);
    }

    
    public function store(StorePostRequest $request)
    {
        $validated = $request->validated();

        $post = Post::create([
            'user_id' => $request->user()->id,
            'title' => $validated['title'],
            'slug' => Str::slug($validated['title']),
            'body' => $validated['body'],
            'status' => $validated['status'],
        ]);

        if (!empty($validated['tags'])) {
            $post->tags()->sync($validated['tags']);
        }

        return response()->json([
            'data' => $post->load('tags'),
        ], 201);

    }


    public function show(Post $post)
    {

        $post->load(['user', 'comments']);

        return response()->json([
            'status' => 'success',
            'data' => $post,
        ]);
    }


    public function destroy(Post $post)
    {
        $post->delete();

        return response()->json([
            'status' => 'success',
            'message' => 'Post deleted successfully.',
        ]);
    }


    public function update(UpdatePostRequest $request, Post $post)
    {
        $validated = $request->validated();

        $post->update([
            'title' => $validated['title'] ?? $post->title,
            'body' => $validated['body'] ?? $post->body,
            'status' => $validated['status'] ?? $post->status,
        ]);

        if (array_key_exists('tags', $validated)) {
            $post->tags()->sync($validated['tags']);
        }

        $post->load([
            'user',
            'tags',
        ])->loadCount('comments');

        return new PostResource($post);
    }
}
