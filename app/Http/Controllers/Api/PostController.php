<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Post;
use Illuminate\Http\Request;

/*
 * Simple API Controller for Beginners
 * This handles all CRUD operations for Posts
 */
class PostController extends Controller
{
    // Get all posts
    public function index()
    {
        // Get all posts, newest first, 10 per page
        $posts = Post::latest()->paginate(10);
        return response()->json($posts);
    }

    // Create a new post
    public function store(Request $request)
    {
        // Validate input data
        $request->validate([
            'title' => 'required|max:255',
            'content' => 'required',
        ]);

        // Create new post
        $post = Post::create($request->all());
        return response()->json($post, 201);
    }

    // Get a single post by ID
    public function show($id)
    {
        $post = Post::find($id);
        if (!$post) {
            return response()->json(['message' => 'Post not found'], 404);
        }
        return response()->json($post);
    }

    // Update an existing post
    public function update(Request $request, $id)
    {
        // Find the post
        $post = Post::find($id);
        if (!$post) {
            return response()->json(['message' => 'Post not found'], 404);
        }

        // Validate input data
        $request->validate([
            'title' => 'required|max:255',
            'content' => 'required',
        ]);

        // Update the post
        $post->update($request->all());
        return response()->json($post);
    }

    // Delete a post
    public function destroy($id)
    {
        // Find the post
        $post = Post::find($id);
        if (!$post) {
            return response()->json(['message' => 'Post not found'], 404);
        }

        // Delete the post
        $post->delete();
        return response()->json(['message' => 'Post deleted successfully']);
    }
}
