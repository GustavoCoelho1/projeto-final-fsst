<?php
$ticket = $data['ticket'];
$fields = $data['fields'];
$actions = $data['actions'];
$action = $ticket === null ? '/chamado' : '/chamado?id=' . (int) $ticket['id'];
?>
<p><a href="<?= escape(homeFor($data['user'])) ?>">Voltar ao painel</a></p>
<?php if ($data['error'] !== null): ?>
    <p class="notice error" role="alert"><?= escape($data['error']) ?></p>
<?php endif; ?>

<?php if ($ticket !== null): ?>
    <dl class="details">
        <dt>Autor</dt><dd><?= escape($ticket['autor']) ?></dd>
        <dt>Abertura</dt><dd><time datetime="<?= escape($ticket['created_at']) ?>"><?= escape(date('d/m/Y H:i T', strtotime($ticket['created_at']))) ?></time></dd>
        <dt>Status</dt><dd><?= escape(TICKET_STATUSES[$ticket['status']]) ?></dd>
        <?php if (!$actions['salvar']): ?>
            <dt>Categoria</dt><dd><?= escape(TICKET_CATEGORIES[$ticket['categoria']]) ?></dd>
            <dt>Prioridade</dt><dd><?= escape(TICKET_PRIORITIES[$ticket['prioridade']]) ?></dd>
            <dt>Descrição</dt><dd class="preserve-lines"><?= escape($ticket['descricao']) ?></dd>
        <?php endif; ?>
        <?php if (!$data['admin']): ?>
            <dt>Resposta do suporte</dt>
            <dd class="preserve-lines"><?= escape($ticket['resposta'] ?? 'Aguardando resposta.') ?></dd>
        <?php endif; ?>
    </dl>
<?php endif; ?>

<?php if ($actions['salvar']): ?>
    <form method="post" action="<?= escape($action) ?>">
        <input type="hidden" name="csrf" value="<?= escape(csrfToken()) ?>">
        <label for="titulo">Título</label>
        <input id="titulo" name="titulo" value="<?= escape($fields['titulo']) ?>" required>
        <label for="descricao">Descrição</label>
        <textarea id="descricao" name="descricao" required><?= escape($fields['descricao']) ?></textarea>
        <?php foreach (['categoria' => TICKET_CATEGORIES, 'prioridade' => TICKET_PRIORITIES] as $key => $options): ?>
            <label for="<?= $key ?>"><?= $key === 'categoria' ? 'Categoria' : 'Prioridade' ?></label>
            <select id="<?= $key ?>" name="<?= $key ?>" required>
                <option value="">Selecione</option>
                <?php foreach ($options as $value => $label): ?>
                    <option value="<?= escape($value) ?>"<?= $fields[$key] === $value ? ' selected' : '' ?>><?= escape($label) ?></option>
                <?php endforeach; ?>
            </select>
        <?php endforeach; ?>
        <button type="submit" name="acao" value="salvar"><?= $ticket === null ? 'Abrir chamado' : 'Salvar alterações' ?></button>
    </form>
<?php elseif ($actions['responder']): ?>
    <?php $nextStatus = nextTicketStatus($ticket['status']); ?>
    <form method="post" action="<?= escape($action) ?>">
        <input type="hidden" name="csrf" value="<?= escape(csrfToken()) ?>">
        <label for="resposta">Resposta do suporte</label>
        <textarea id="resposta" name="resposta"><?= escape($data['response']) ?></textarea>
        <label for="status">Status após salvar</label>
        <select id="status" name="status">
            <option value="<?= escape($ticket['status']) ?>"><?= escape(TICKET_STATUSES[$ticket['status']]) ?></option>
            <?php if ($nextStatus !== null): ?>
                <option value="<?= escape($nextStatus) ?>"><?= escape(TICKET_STATUSES[$nextStatus]) ?></option>
            <?php endif; ?>
        </select>
        <button type="submit" name="acao" value="responder">Salvar atendimento</button>
    </form>
<?php endif; ?>

<?php if ($actions['excluir']): ?>
    <form class="delete-form" method="post" action="<?= escape($action) ?>">
        <input type="hidden" name="csrf" value="<?= escape(csrfToken()) ?>">
        <label><input type="checkbox" required> Confirmo a exclusão deste chamado.</label>
        <button class="danger" type="submit" name="acao" value="excluir">Excluir chamado</button>
    </form>
<?php endif; ?>
