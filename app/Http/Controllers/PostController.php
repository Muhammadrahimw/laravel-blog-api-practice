<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\Request;

class PostController extends Controller
{
    public function index() {
        $posts = Post::all();
        return response()->json($posts);
    }

    public function getOnePost($id) {
        $post = Post::findOrFail($id);
        return response()->json($post);
    }

    public function store() {
        $post = Post::create([
            'title' => 'test',
            'content' => 'Hello'
        ]);

        return response()->json($post);
    }

    public function deletePost($id) {
        Post::destroy($id);
        return response()->json('successfully deleted');
    }
}
