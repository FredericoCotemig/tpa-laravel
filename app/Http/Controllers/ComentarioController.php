<?php

namespace App\Http\Controllers;

use App\Models\Comentario;
use App\Models\Post;
use Illuminate\Http\Request;

class ComentarioController extends Controller
{
    public function store(Request $request, Post $post)
    {
        $request->validate([
            'conteudo' => 'required|string|max:1000',
        ], [
            'conteudo.required' => 'O campo comentario e obrigatorio.',
            'conteudo.max' => 'O comentario nao pode ter mais de 1000 caracteres.',
        ]);

        Comentario::create([
            'conteudo' => $request->conteudo,
            'user_id' => auth()->id(),
            'post_id' => $post->id,
        ]);

        return redirect()->route('posts.index')->with('success', 'Comentario criado com sucesso!');
    }

    public function destroy(Comentario $comentario)
    {
        if ($comentario->user_id !== auth()->id()) {
            abort(403);
        }

        $comentario->delete();

        return redirect()->route('posts.index')->with('success', 'Comentario deletado com sucesso!');
    }
}
