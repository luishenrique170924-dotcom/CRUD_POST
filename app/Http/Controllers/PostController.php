<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\Request;

class PostController extends Controller
{
    public function index() {
        $posts = Post::all();
        return view('posts', compact('posts'));
    }

    public function show($id) {
        $post = Post::findOrFail($id);
        return view('post_detalhe', compact('post'));
    }

    public function create() {
        return view('create_post');
    }

    public function store(Request $request) {
        Post::create($request->only('titulo', 'conteudo'));
        return redirect('/posts');
    }

    public function edit($id) {
        $post = Post::findOrFail($id);
        return view('update_post', compact('post'));
    }

    public function update(Request $request, $id) {
        $post = Post::findOrFail($id);
        $post->update($request->only('titulo', 'conteudo'));
        return redirect('/posts');
    }

    public function destroy($id) {
        Post::destroy($id);
        return redirect('/posts');
    }
}

