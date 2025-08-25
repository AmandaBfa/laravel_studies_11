<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class MainController extends Controller
{
    public function index(): View
    {
        // get all posts and the data of the user who create the post
        $posts = Post::with('user')->get();
        return view('dashboard', ['posts' => $posts]);
    }

    public function createPost()
    {
        // gate -- aqui ele informara se existe a permissão para realizar as funções
        if (Gate::denies('post.create')) {
            abort(403, 'Voçê não tem permissão para criar um post.');
        }

        // retorna a view criada
        return view('create-post');
    }

    public function storePost(Request $request)
    {
        // gate -- aqui ele informara se existe a permissão para realizar as funções
        if (Gate::denies('post.create')) {
            abort(403, 'Voçê não tem permissão para criar um post.');
        }

        // validate the request
        $request->validate(
            [
                'title' => 'required|min:3|max:100',
                'content' => 'required|min:3|max:1000',
            ],
            [
                'title.required' => 'O campo título é obrigatório.',
                'title.min' => 'O campo título deve ter no mínimo :min caracteres.',
                'title.max' => 'O campo título deve ter no máximo :max caracteres.',
                'content.required' => 'O campo conteúdo é obrigatório.',
                'content.min' => 'O campo conteúdo deve ter no mínimo :min caracteres.',
                'content.max' => 'O campo conteúdo deve ter no máximo :max caracteres.',
            ]
        );

        // create the post
        Post::create([
            'title' => $request->title,
            'content' => $request->content,
            'user_id' => Auth::user()->id
        ]);

        return redirect()->route('dashboard');
    }

    public function deletePost($id)
    {
        $post = Post::find($id);

        // gate
        if (Gate::denies('post.delete', $post)) {
            abort(403, 'Voçê não tem permissão para eliminar um post.');
        }

        // delete the post
        $post->delete();

        return redirect()->route('dashboard');
    }
}
