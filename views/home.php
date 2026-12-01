<?php $admin = $data['user']['perfil'] === 'administrador'; ?>
<div class="toolbar">
    <p>Olá, <?= escape($data['user']['nome']) ?>.</p>
    <form method="post" action="/logout">
        <input type="hidden" name="csrf" value="<?= escape(csrfToken()) ?>">
        <button type="submit">Sair</button>
    </form>
</div>

<dl class="counts" aria-label="Totais por status">
    <?php foreach (TICKET_STATUSES as $status => $label): ?>
        <div><dt><?= escape($label) ?></dt><dd><?= $data['counts'][$status] ?></dd></div>
    <?php endforeach; ?>
</dl>

<div class="toolbar">
    <h2><?= $admin ? 'Todos os chamados' : 'Meus chamados' ?></h2>
    <?php if (!$admin): ?><a class="button" href="/chamado">Abrir chamado</a><?php endif; ?>
</div>
<?php if ($data['tickets'] === []): ?>
    <p>Nenhum chamado registrado.</p>
<?php else: ?>
    <div class="table-scroll">
        <table>
            <thead>
                <tr>
                    <th scope="col">Título</th>
                    <?php if ($admin): ?><th scope="col">Autor</th><?php endif; ?>
                    <th scope="col">Prioridade</th>
                    <th scope="col">Status</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($data['tickets'] as $ticket): ?>
                    <tr>
                        <td><a href="/chamado?id=<?= (int) $ticket['id'] ?>"><?= escape($ticket['titulo']) ?></a></td>
                        <?php if ($admin): ?><td><?= escape($ticket['autor']) ?></td><?php endif; ?>
                        <td><?= escape(TICKET_PRIORITIES[$ticket['prioridade']]) ?></td>
                        <td><?= escape(TICKET_STATUSES[$ticket['status']]) ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
<?php endif; ?>
