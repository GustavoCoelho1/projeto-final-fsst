<?php

declare(strict_types=1);

require_once __DIR__ . '/../src/session.php';
require_once __DIR__ . '/../src/tickets.php';

function securityCases(PDO $db, string $baseUrl): array
{
    return [
        'Consulta de detalhes usa o escopo do perfil' => static function () use ($db): void {
            $accounts = $db->query(
                "SELECT email, id, perfil FROM users WHERE email IN (
                    'carlos@example.test', 'mariana@example.test', 'roberto@example.test'
                )"
            )->fetchAll(PDO::FETCH_UNIQUE | PDO::FETCH_ASSOC);
            $carlos = $accounts['carlos@example.test'];
            $mariana = $accounts['mariana@example.test'];
            $roberto = $accounts['roberto@example.test'];
            $query = $db->prepare('SELECT id FROM tickets WHERE user_id = :autor ORDER BY id LIMIT 1');
            $query->execute(['autor' => $mariana['id']]);
            $id = $query->fetchColumn();
            expect(is_int($id), 'O cenário deve conter um chamado de Mariana.');
            expect(findTicket($db, $mariana, $id) !== null, 'A autora deve consultar o chamado.');
            expect(findTicket($db, $carlos, $id) === null, 'O escopo de Carlos deve excluir chamados de Mariana.');
            expect(findTicket($db, $roberto, $id) !== null, 'O administrador deve consultar o chamado.');
        },
        'Política de ações acompanha autoria, perfil e estado' => static function (): void {
            $owner = ['id' => 1, 'perfil' => 'funcionario'];
            $other = ['id' => 2, 'perfil' => 'funcionario'];
            $admin = ['id' => 3, 'perfil' => 'administrador'];
            foreach (array_keys(TICKET_STATUSES) as $status) {
                $ticket = ['user_id' => 1, 'status' => $status];
                $pending = $status === 'pendente';
                expect(ticketActions($owner, $ticket) === ['salvar' => $pending, 'responder' => false, 'excluir' => $pending], 'As ações do autor devem respeitar o estado.');
                expect(!in_array(true, ticketActions($other, $ticket), true), 'As ações de outro funcionário devem ficar indisponíveis.');
                expect(ticketActions($admin, $ticket) === ['salvar' => false, 'responder' => true, 'excluir' => true], 'A administração deve poder atender e excluir.');
            }
            expect(nextTicketStatus('pendente') === 'em_atendimento', 'O atendimento deve partir de pendente.');
            expect(nextTicketStatus('em_atendimento') === 'resolvido', 'A resolução deve partir de em atendimento.');
            expect(nextTicketStatus('resolvido') === null, 'Resolvido deve encerrar o fluxo.');
        },
        'Gravação revalida autoria, estado e versão do status' => static function () use ($db): void {
            $accounts = $db->query(
                "SELECT email, id, perfil FROM users WHERE email IN ('carlos@example.test', 'mariana@example.test')"
            )->fetchAll(PDO::FETCH_UNIQUE | PDO::FETCH_ASSOC);
            $owner = $accounts['carlos@example.test'];
            $other = $accounts['mariana@example.test'];
            $fields = [
                'titulo' => 'Registro temporário de segurança',
                'descricao' => 'Conferência da regra de gravação.',
                'categoria' => 'outros',
                'prioridade' => 'baixa',
            ];
            $db->beginTransaction();
            try {
                $id = createTicket($db, $owner['id'], $fields);
                expect(!editPendingTicket($db, $id, $other['id'], $fields), 'A gravação deve conferir a autoria.');
                expect(!deleteTicket($db, $other, $id), 'A exclusão deve conferir a autoria.');
                expect(respondToTicket($db, $id, 'pendente', 'em_atendimento', 'Em análise.'), 'A transição válida deve persistir.');
                expect(!editPendingTicket($db, $id, $owner['id'], $fields), 'A edição deve reavaliar o estado do chamado.');
                expect(!deleteTicket($db, $owner, $id), 'A exclusão deve reavaliar o estado do chamado.');
                expect(!respondToTicket($db, $id, 'pendente', 'em_atendimento', 'Resposta desatualizada.'), 'Uma gravação com estado desatualizado deve ser rejeitada.');
                expect(findTicket($db, $owner, $id)['resposta'] === 'Em análise.', 'A resposta persistida deve ser preservada.');
            } finally {
                $db->rollBack();
            }
        },
        'Validação CSRF distingue token ausente, divergente e válido' => static function (): void {
            $_SESSION = [];
            try {
                expect(!validCsrfToken(''), 'Uma sessão sem token deve rejeitar a validação.');
                $token = csrfToken();
                expect(!validCsrfToken('') && !validCsrfToken('outro-valor'), 'Somente o token da sessão deve passar.');
                expect(validCsrfToken($token), 'O token da sessão deve ser válido.');
            } finally {
                $_SESSION = [];
            }
        },
        'Resposta HTTP de identidade mantém proteções de conteúdo e cookie' => static function () use ($baseUrl): void {
            $response = (new IdentityClient($baseUrl))->request('/login');
            $headers = strtolower(implode("\n", $response['headers']));
            expect($response['status'] === 200, 'A página de login deve carregar.');
            expect(str_contains($headers, 'cache-control: no-store'), 'A resposta deve impedir armazenamento no cache.');
            expect(str_contains($headers, 'x-content-type-options: nosniff'), 'A resposta deve impedir inferência de tipo.');
            expect(str_contains($headers, "frame-ancestors 'none'") && str_contains($headers, "form-action 'self'"), 'A política deve limitar incorporação e envio de formulários.');
            expect(str_contains($headers, 'httponly') && str_contains($headers, 'samesite=lax'), 'O cookie deve incluir HttpOnly e SameSite.');
        },
    ];
}
