<?php

declare(strict_types=1);

function ticketTestClient(string $baseUrl, string $email): IdentityClient
{
    $password = getenv('APP_DEMO_PASSWORD');
    expect($password !== false && $password !== '', 'Defina a senha das contas fictícias.');
    $client = new IdentityClient($baseUrl);
    $token = $client->tokenFrom($client->request('/login'));
    $login = $client->request('/login', ['email' => $email, 'senha' => $password, 'csrf' => $token]);
    expect($login['status'] === 303 && $login['location'] !== '/login', 'A conta de demonstração deve autenticar.');
    return $client;
}

function ticketTestCounts(array $dashboard): array
{
    expect($dashboard['status'] === 200, 'O painel deve carregar.');
    preg_match_all('/<dd>([0-9]+)<\/dd>/', $dashboard['body'], $matches);
    expect(count($matches[1]) === 3, 'O painel deve exibir três contadores.');
    return array_map('intval', $matches[1]);
}

function ticketCases(PDO $db, string $baseUrl): array
{
    return [
        'Chamado passa por abertura, edição, atendimento e exclusão' => static function () use ($db, $baseUrl): void {
            $employee = ticketTestClient($baseUrl, 'carlos@example.test');
            $otherEmployee = ticketTestClient($baseUrl, 'mariana@example.test');
            $admin = ticketTestClient($baseUrl, 'roberto@example.test');
            $title = 'Chamado de integração ' . bin2hex(random_bytes(8));
            $description = "O arquivo d'exemplo aparece como <strong>indisponível</strong>.";
            $employeeBefore = ticketTestCounts($employee->request('/funcionario'));
            $otherBefore = ticketTestCounts($otherEmployee->request('/funcionario'));
            $adminBefore = ticketTestCounts($admin->request('/administracao'));
            $fields = [
                'csrf' => $employee->tokenFrom($employee->request('/chamado')),
                'acao' => 'salvar',
                'titulo' => $title,
                'descricao' => $description,
                'categoria' => 'software',
                'prioridade' => 'alta',
            ];

            $cleanup = $db->prepare(
                "DELETE FROM tickets WHERE titulo IN (:original, :editado)
                 AND user_id = (SELECT id FROM users WHERE email = 'carlos@example.test')"
            );
            try {
                expect($employee->request('/chamado', ['titulo' => ''] + $fields)['status'] === 422, 'Título vazio deve ser rejeitado.');
                $created = $employee->request('/chamado', $fields);
                $path = $created['location'];
                expect($created['status'] === 303 && preg_match('~^/chamado\?id=[0-9]+$~', $path) === 1, 'O chamado deve ser registrado.');
                $detail = $employee->request($path);
                expect($detail['status'] === 200 && str_contains($detail['body'], '&lt;strong&gt;indisponível&lt;/strong&gt;'), 'A descrição deve aparecer como texto.');

                $employeeDashboard = $employee->request('/funcionario');
                $otherDashboard = $otherEmployee->request('/funcionario');
                $adminDashboard = $admin->request('/administracao');
                expect(ticketTestCounts($employeeDashboard) === [$employeeBefore[0] + 1, $employeeBefore[1], $employeeBefore[2]], 'O chamado inicia pendente no painel do autor.');
                expect(ticketTestCounts($otherDashboard) === $otherBefore && !str_contains($otherDashboard['body'], $title), 'O painel de Mariana mantém o próprio recorte.');
                expect(ticketTestCounts($adminDashboard) === [$adminBefore[0] + 1, $adminBefore[1], $adminBefore[2]], 'O painel administrativo inclui o novo chamado.');
                expect(str_contains($adminDashboard['body'], $title) && str_contains($adminDashboard['body'], '<td>Carlos</td>'), 'O painel administrativo deve exibir chamado e autoria.');

                $updated = $employee->request($path, ['titulo' => $title . ' atualizado'] + $fields);
                expect($updated['status'] === 303, 'O funcionário pode editar o próprio chamado pendente.');
                expect(str_contains($employee->request($path)['body'], $title . ' atualizado'), 'O título alterado deve ser exibido.');

                $adminToken = $admin->tokenFrom($admin->request($path));
                $action = ['csrf' => $adminToken, 'acao' => 'responder', 'resposta' => 'Aplicativo em análise.'];
                expect($admin->request($path, ['status' => 'pendente'] + $action)['status'] === 303, 'A resposta pode ser atualizada sem mudar o status.');
                expect($admin->request($path, ['status' => 'em_atendimento'] + $action)['status'] === 303, 'O atendimento deve avançar.');
                $detail = $employee->request($path);
                expect($detail['status'] === 200 && str_contains($detail['body'], 'Aplicativo em análise.'), 'O autor acompanha a resposta.');
                expect(!str_contains($detail['body'], 'Salvar alterações') && !str_contains($detail['body'], 'Excluir chamado'), 'Chamado em atendimento fica somente para leitura do funcionário.');
                expect(ticketTestCounts($employee->request('/funcionario')) === [$employeeBefore[0], $employeeBefore[1] + 1, $employeeBefore[2]], 'O contador deve acompanhar a transição.');

                expect($admin->request($path, ['status' => 'resolvido'] + $action)['status'] === 303, 'O administrador pode resolver o chamado.');
                expect(ticketTestCounts($employee->request('/funcionario')) === [$employeeBefore[0], $employeeBefore[1], $employeeBefore[2] + 1], 'O painel deve contabilizar a resolução.');
                expect($admin->request($path, ['csrf' => $adminToken, 'acao' => 'excluir'])['location'] === '/administracao', 'O administrador pode excluir o chamado resolvido.');
                expect(ticketTestCounts($employee->request('/funcionario')) === $employeeBefore, 'Os contadores devem voltar ao estado inicial.');
            } finally {
                $cleanup->execute(['original' => $title, 'editado' => $title . ' atualizado']);
            }
        },
        'Funcionário pode excluir o próprio chamado pendente' => static function () use ($db, $baseUrl): void {
            $employee = ticketTestClient($baseUrl, 'carlos@example.test');
            $token = $employee->tokenFrom($employee->request('/chamado'));
            $title = 'Exclusão pendente ' . bin2hex(random_bytes(8));
            $cleanup = $db->prepare(
                "DELETE FROM tickets WHERE titulo = :titulo
                 AND user_id = (SELECT id FROM users WHERE email = 'carlos@example.test')"
            );
            try {
                $created = $employee->request('/chamado', [
                    'csrf' => $token, 'acao' => 'salvar', 'titulo' => $title,
                    'descricao' => 'Chamado aberto por engano.', 'categoria' => 'outros', 'prioridade' => 'baixa',
                ]);
                expect($created['status'] === 303 && $created['location'] !== '', 'A abertura deve persistir o chamado.');
                $deleted = $employee->request($created['location'], ['csrf' => $token, 'acao' => 'excluir']);
                expect($deleted['status'] === 303 && $deleted['location'] === '/funcionario', 'A exclusão deve voltar ao painel.');
                expect(!str_contains($employee->request('/funcionario')['body'], $title), 'O chamado excluído deve sumir do painel.');
            } finally {
                $cleanup->execute(['titulo' => $title]);
            }
        },
    ];
}
