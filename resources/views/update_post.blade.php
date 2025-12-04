<h1>Editar Post</h1>

<form action="/posts/{{ $post->id }}" method="POST">
    @csrf
    @method('PATCH')

    <label>Título:</label>
    <input type="text" name="titulo" value="{{ $post->titulo }}" required>

    <label>Conteúdo:</label>
    <textarea name="conteudo">{{ $post->conteudo }}</textarea>

    <button type="submit">Atualizar</button>
</form>

<a href="/posts">Voltar</a>
