<h1>Lista de Posts</h1>

<a href="/posts/create">Criar novo post</a>

<ul>
@foreach($posts as $post)
    <li>
        <a href="/posts/{{ $post->id }}">{{ $post->titulo }}</a>

        <!-- Botão deletar -->
        <form action="/posts/{{ $post->id }}" method="POST" style="display:inline;">
            @csrf
            @method('DELETE')
            <button type="submit">Excluir</button>
        </form>

        <!-- Editar -->
        <a href="/posts/{{ $post->id }}/edit">Editar</a>
    </li>
@endforeach
</ul>
