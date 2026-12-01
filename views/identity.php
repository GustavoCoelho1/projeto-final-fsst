<?php $isRegistration = $data['path'] === '/cadastro'; ?>
<?php if ($data['error'] !== null): ?>
    <p class="notice error" role="alert"><?= escape($data['error']) ?></p>
<?php elseif (!empty($data['registered'])): ?>
    <p class="notice" role="status">Conta criada. Entre com seu e-mail e senha.</p>
<?php endif; ?>
<form method="post" action="<?= escape($data['path']) ?>">
    <input type="hidden" name="csrf" value="<?= escape(csrfToken()) ?>">
    <?php if ($isRegistration): ?>
        <label for="nome">Nome</label>
        <input id="nome" name="nome" value="<?= escape($data['name']) ?>" autocomplete="name" required>
    <?php endif; ?>
    <label for="email">E-mail</label>
    <input id="email" type="email" name="email" value="<?= escape($data['email']) ?>" autocomplete="email" required>
    <label for="senha">Senha</label>
    <input id="senha" type="password" name="senha" autocomplete="<?= $isRegistration ? 'new-password' : 'current-password' ?>" required>
    <?php if ($isRegistration): ?>
        <label for="confirmacao">Confirme a senha</label>
        <input id="confirmacao" type="password" name="confirmacao" autocomplete="new-password" required>
    <?php endif; ?>
    <button type="submit"><?= $isRegistration ? 'Criar conta' : 'Entrar' ?></button>
</form>
<?php if ($isRegistration): ?>
    <p>Já tem conta? <a href="/login">Entre</a>.</p>
<?php else: ?>
    <p>Primeiro acesso? <a href="/cadastro">Crie uma conta</a>.</p>
<?php endif; ?>
