@extends('layouts.app')

@section('content')
    <div class="card">
        <h2>Criar Novo Post</h2>

        <form action="{{ route('posts.store') }}" method="POST">
            @csrf

            <div class="form-group">
                <label for="conteudo">O que voce esta pensando?</label>
                <textarea name="conteudo" id="conteudo" rows="5" class="form-control" placeholder="Escreva seu post aqui..." required>{{ old('conteudo') }}</textarea>

                @error('conteudo')
                    <div class="error-message">{{ $message }}</div>
                @enderror
            </div>

            <button type="submit" class="btn btn-primary">Publicar Post</button>
            <a href="{{ route('posts.index') }}" class="btn btn-secondary">Cancelar</a>
        </form>
    </div>

    @if ($posts->isEmpty())
        <div style="background-color: var(--card-bg); border: 1px solid var(--border-color); padding: 40px; text-align: center; border-radius: 12px; margin-top: 20px;">
            <h2>Nenhum post por aqui...</h2>
        </div>
    @else
        <div class="songs-list">
            @foreach ($posts as $index => $post)
                <div class="song-item" style="align-items: flex-start;">
                    <div class="song-details" style="width: 100%;">
                        <span class="song-index">{{ $index + 1 }}</span>

                        <div style="width: 100%;">
                            <span class="song-title">{{ $post->conteudo }}</span>

                            <div class="song-album-info">
                                Autor:
                                @if ($post->user)
                                    {{ $post->user->name }}
                                @else
                                    <span style="color: var(--text-muted);">Usuario removido</span>
                                @endif

                                @if(auth()->check() && auth()->id() === $post->user_id)
                                    <form action="{{ route('posts.destroy', $post) }}" method="POST" style="display: inline; margin-left: 8px;">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger" style="padding: 4px 8px; font-size: 0.75rem;">Deletar Post</button>
                                    </form>

                                    <a href="{{ route('posts.edit', $post) }}" class="btn btn-secondary" style="padding: 4px 8px; font-size: 0.75rem; margin-left: 4px;">Editar</a>
                                @endif
                            </div>

                            <div style="margin-top: 18px; padding-left: 15px; border-left: 2px solid var(--border-color);">
                                <strong style="display: block; margin-bottom: 10px;">Comentarios</strong>

                                @forelse ($post->comentarios as $comentario)
                                    <div style="margin-bottom: 12px;">
                                        <p style="margin-bottom: 4px;">{{ $comentario->conteudo }}</p>
                                        <span style="font-size: 0.8rem; color: var(--text-muted);">
                                            Por {{ $comentario->user->name ?? 'Usuario removido' }}
                                        </span>

                                        @if(auth()->id() === $comentario->user_id)
                                            <form action="{{ route('comentarios.destroy', $comentario) }}" method="POST" style="display: inline; margin-left: 8px;">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-danger" style="padding: 4px 8px; font-size: 0.75rem;">Deletar Comentario</button>
                                            </form>
                                        @endif
                                    </div>
                                @empty
                                    <p style="font-size: 0.85rem;">Nenhum comentario ainda.</p>
                                @endforelse

                                <form action="{{ route('comentarios.store', $post) }}" method="POST" style="margin-top: 12px;">
                                    @csrf

                                    <div class="form-group" style="margin-bottom: 10px;">
                                        <label for="comentario-{{ $post->id }}">Comentar</label>
                                        <textarea
                                            name="conteudo"
                                            id="comentario-{{ $post->id }}"
                                            rows="2"
                                            class="form-control"
                                            placeholder="Escreva um comentario..."
                                            required
                                        ></textarea>

                                        @error('conteudo')
                                            <div class="error-message">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <button type="submit" class="btn btn-primary" style="padding: 6px 12px; font-size: 0.8rem;">Enviar Comentario</button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @endif
@endsection
