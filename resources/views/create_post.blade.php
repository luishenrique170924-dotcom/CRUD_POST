<h1>Criar Post</h1>

<form method="POST" action="/posts">
    @csrf

    <label>Título:</label>
    <input type="text" name="titulo" required>

    <label>Conteúdo:</label>
    <textarea name="conteudo"></textarea>

    <button type="submit">Salvar</button>
</form>

<a href="/posts">Voltar</a>
