<?php

declare(strict_types=1);

function ticketPage(PDO $db, array $user, string $method): never
{
    $admin = $user['perfil'] === 'administrador';
    $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT, ['options' => ['min_range' => 1, 'max_range' => 2147483647]]);
    $ticket = is_int($id) ? findTicket($db, $user, $id) : null;
    if ($id !== null && $ticket === null) {
        render('Chamado não encontrado', 'message', ['message' => 'Este chamado está indisponível.'], 404);
    }
    if ($id === null && $admin) {
        render('Acesso restrito', 'message', ['message' => 'A abertura de chamados é feita por funcionários.'], 403);
    }

    $editable = !$admin && ($ticket === null || $ticket['status'] === 'pendente');
    $defaults = ['titulo' => '', 'descricao' => '', 'categoria' => '', 'prioridade' => 'media'];
    $fields = array_replace($defaults, array_intersect_key($ticket ?? [], $defaults));
    $response = $ticket['resposta'] ?? '';
    $error = null;
    if ($method === 'POST') {
        $action = field('acao');
        if ($action === 'salvar' && $editable) {
            foreach ($fields as $key => $value) {
                $fields[$key] = trim(field($key));
            }
            if (!validTicketFields($fields)) {
                $error = 'Preencha o título e a descrição e selecione uma categoria e uma prioridade válidas.';
            } elseif ($id === null) {
                redirect('/chamado?id=' . createTicket($db, $user['id'], $fields));
            } elseif (editPendingTicket($db, $id, $user['id'], $fields)) {
                redirect('/chamado?id=' . $id);
            }
        } elseif ($action === 'responder' && $admin) {
            $response = trim(field('resposta'));
            $status = field('status');
            $previous = $ticket['status'];
            if (str_contains($response, "\0") || ($status !== $previous && $status !== nextTicketStatus($previous))) {
                $error = 'Informe uma resposta válida e respeite a ordem dos status.';
            } elseif (respondToTicket($db, $id, $previous, $status, $response)) {
                redirect('/chamado?id=' . $id);
            }
        } elseif ($action === 'excluir' && $ticket !== null && ($admin || $editable)) {
            if (deleteTicket($db, $user, $id)) {
                redirect(homeFor($user));
            }
        } else {
            render('Acesso restrito', 'message', ['message' => 'Seu perfil não pode realizar esta ação no chamado.'], 403);
        }
        if ($error === null) {
            render('Chamado atualizado', 'message', ['message' => 'O chamado mudou desde a consulta. Volte ao painel e tente novamente.'], 409);
        }
    }

    $title = $ticket === null ? 'Abrir chamado' : $ticket['titulo'];
    render($title, 'ticket', compact('ticket', 'user', 'fields', 'editable', 'admin', 'response', 'error'), $error === null ? 200 : 422);
}
