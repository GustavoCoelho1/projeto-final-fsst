<p>Olá, <?= escape($data['user']['nome']) ?>.</p>
<form method="post" action="/logout">
    <input type="hidden" name="csrf" value="<?= escape(csrfToken()) ?>">
    <button type="submit">Sair</button>
</form>
