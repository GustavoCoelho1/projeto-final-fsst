<?php

declare(strict_types=1);

const TICKET_CATEGORIES = ['hardware' => 'Hardware', 'software' => 'Software', 'rede' => 'Rede', 'outros' => 'Outros'];
const TICKET_PRIORITIES = ['baixa' => 'Baixa', 'media' => 'Média', 'alta' => 'Alta'];
const TICKET_STATUSES = ['pendente' => 'Pendente', 'em_atendimento' => 'Em atendimento', 'resolvido' => 'Resolvido'];

function ticketScope(array $user): array
{
    return $user['perfil'] === 'administrador'
        ? ['TRUE', []]
        : ['t.user_id = :autor', ['autor' => $user['id']]];
}

function ticketDashboard(PDO $db, array $user): array
{
    [$scope, $params] = ticketScope($user);
    $query = $db->prepare(
        "SELECT t.id, t.titulo, t.prioridade, t.status, u.nome AS autor,
                COUNT(*) OVER (PARTITION BY t.status) AS total_status
         FROM tickets t JOIN users u ON u.id = t.user_id
         WHERE {$scope} ORDER BY t.created_at DESC, t.id DESC"
    );
    $query->execute($params);
    $tickets = $query->fetchAll();
    $counts = array_fill_keys(array_keys(TICKET_STATUSES), 0);
    foreach ($tickets as $ticket) {
        $counts[$ticket['status']] = (int) $ticket['total_status'];
    }

    return compact('tickets', 'counts');
}

function findTicket(PDO $db, array $user, int $id): ?array
{
    [$scope, $params] = ticketScope($user);
    $query = $db->prepare(
        "SELECT t.*, u.nome AS autor FROM tickets t JOIN users u ON u.id = t.user_id
         WHERE t.id = :id AND {$scope}"
    );
    $query->execute(['id' => $id] + $params);
    return $query->fetch() ?: null;
}

function nextTicketStatus(string $status): ?string
{
    return match ($status) {
        'pendente' => 'em_atendimento',
        'em_atendimento' => 'resolvido',
        default => null,
    };
}

function ticketActions(array $user, ?array $ticket): array
{
    $admin = $user['perfil'] === 'administrador';
    $ownPending = $ticket !== null && $ticket['user_id'] === $user['id'] && $ticket['status'] === 'pendente';

    return [
        'salvar' => !$admin && ($ticket === null || $ownPending),
        'responder' => $admin && $ticket !== null,
        'excluir' => $ticket !== null && ($admin || $ownPending),
    ];
}

function validTicketFields(array $fields): bool
{
    return $fields['titulo'] !== ''
        && $fields['descricao'] !== ''
        && !str_contains($fields['titulo'] . $fields['descricao'], "\0")
        && isset(TICKET_CATEGORIES[$fields['categoria']], TICKET_PRIORITIES[$fields['prioridade']]);
}

function createTicket(PDO $db, int $author, array $fields): int
{
    $query = $db->prepare(
        'INSERT INTO tickets (user_id, titulo, descricao, categoria, prioridade)
         VALUES (:autor, :titulo, :descricao, :categoria, :prioridade) RETURNING id'
    );
    $query->execute(['autor' => $author] + $fields);
    return (int) $query->fetchColumn();
}

function editPendingTicket(PDO $db, int $id, int $author, array $fields): bool
{
    $query = $db->prepare(
        "UPDATE tickets SET titulo = :titulo, descricao = :descricao, categoria = :categoria,
            prioridade = :prioridade, updated_at = CURRENT_TIMESTAMP
         WHERE id = :id AND user_id = :autor AND status = 'pendente'"
    );
    $query->execute(['id' => $id, 'autor' => $author] + $fields);
    return $query->rowCount() === 1;
}

function respondToTicket(PDO $db, int $id, string $previousStatus, string $status, string $response): bool
{
    $query = $db->prepare(
        "UPDATE tickets SET resposta = NULLIF(:resposta, ''), status = :status, updated_at = CURRENT_TIMESTAMP
         WHERE id = :id AND status = :anterior"
    );
    $query->execute(['id' => $id, 'resposta' => $response, 'status' => $status, 'anterior' => $previousStatus]);
    return $query->rowCount() === 1;
}

function deleteTicket(PDO $db, array $user, int $id): bool
{
    [$scope, $params] = ticketScope($user);
    if ($user['perfil'] !== 'administrador') {
        $scope .= " AND t.status = 'pendente'";
    }
    $query = $db->prepare("DELETE FROM tickets t WHERE t.id = :id AND {$scope}");
    $query->execute(['id' => $id] + $params);
    return $query->rowCount() === 1;
}
