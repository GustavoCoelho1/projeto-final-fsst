<?php

declare(strict_types=1);

final class IdentityClient
{
    public string $sessionId = '';

    public function __construct(private string $baseUrl)
    {
    }

    public function request(string $path, ?array $fields = null): array
    {
        $headers = [];
        if ($this->sessionId !== '') {
            $headers[] = 'Cookie: PHPSESSID=' . $this->sessionId;
        }
        $options = [
            'method' => 'GET',
            'ignore_errors' => true,
            'follow_location' => 0,
            'timeout' => 5,
        ];
        if ($fields !== null) {
            $headers[] = 'Content-Type: application/x-www-form-urlencoded';
            $options['method'] = 'POST';
            $options['content'] = http_build_query($fields);
        }
        $options['header'] = $headers;
        $body = file_get_contents($this->baseUrl . $path, false, stream_context_create(['http' => $options]));
        expect($body !== false && isset($http_response_header[0]), 'O servidor PHP deve estar em execução.');

        $status = (int) explode(' ', $http_response_header[0], 3)[1];
        $location = '';
        foreach ($http_response_header as $header) {
            if (preg_match('/^Set-Cookie: PHPSESSID=([^;]*)/i', $header, $matches)) {
                $this->sessionId = $matches[1] === 'deleted' ? '' : $matches[1];
            }
            if (str_starts_with(strtolower($header), 'location:')) {
                $location = trim(substr($header, strlen('location:')));
            }
        }

        return compact('status', 'location', 'body') + ['headers' => $http_response_header];
    }

    public function tokenFrom(array $response): string
    {
        expect(preg_match('/name="csrf" value="([0-9a-f]{64})"/', $response['body'], $matches) === 1, 'O formulário deve conter um token CSRF.');
        return $matches[1];
    }
}

function identityCases(PDO $db, string $baseUrl): array
{
    return [
        'Visitante é redirecionado ao login' => static function () use ($baseUrl): void {
            $client = new IdentityClient($baseUrl);
            $response = $client->request('/funcionario');
            expect($response['status'] === 303 && $response['location'] === '/login', 'A página privada deve exigir login.');
        },
        'Credenciais incorretas mantêm o visitante desautenticado' => static function () use ($baseUrl): void {
            $client = new IdentityClient($baseUrl);
            $token = $client->tokenFrom($client->request('/login'));
            $response = $client->request('/login', ['email' => 'carlos@example.test', 'senha' => 'Senha incorreta', 'csrf' => $token]);
            expect($response['status'] === 401, 'O login com senha incorreta deve falhar.');
            expect($client->request('/funcionario')['location'] === '/login', 'O visitante deve continuar sem acesso.');
        },
        'Cadastro valida dados e persiste funcionário com senha em hash' => static function () use ($db, $baseUrl): void {
            $client = new IdentityClient($baseUrl);
            $email = 'IDENTIDADE-' . bin2hex(random_bytes(8)) . '@example.test';
            $password = 'Senha fictícia de integração';
            $fields = [
                'nome' => 'Pessoa de teste',
                'email' => $email,
                'senha' => $password,
                'confirmacao' => $password,
                'csrf' => $client->tokenFrom($client->request('/cadastro')),
            ];
            $delete = $db->prepare('DELETE FROM users WHERE email = :email');
            try {
                $response = $client->request('/cadastro', ['confirmacao' => 'Confirmação diferente'] + $fields);
                expect($response['status'] === 422, 'Confirmação divergente deve ser rejeitada.');
                expect($client->request('/cadastro', ['nome' => ' '] + $fields)['status'] === 422, 'Nome vazio deve ser rejeitado.');
                $response = $client->request('/cadastro', $fields);
                expect($response['status'] === 303 && $response['location'] === '/login', 'Cadastro válido deve levar ao login.');
                expect($client->request('/cadastro', $fields)['status'] === 422, 'E-mail duplicado deve ser rejeitado.');

                $select = $db->prepare('SELECT perfil, password_hash FROM users WHERE email = :email');
                $select->execute(['email' => strtolower($email)]);
                $user = $select->fetch();
                expect($user !== false && $user['perfil'] === 'funcionario', 'O cadastro deve persistir o perfil funcionário.');
                expect(password_verify($password, $user['password_hash']), 'A senha cadastrada deve ser persistida como hash.');

                $token = $client->tokenFrom($client->request('/login'));
                $response = $client->request('/login', ['email' => $email, 'senha' => $password, 'csrf' => $token]);
                expect($response['status'] === 303 && $response['location'] === '/funcionario', 'A conta criada deve conseguir entrar.');
            } finally {
                $delete->execute(['email' => strtolower($email)]);
            }
        },
        'Login por perfil, regeneração da sessão e permissões' => static function () use ($baseUrl): void {
            $password = getenv('APP_DEMO_PASSWORD');
            expect($password !== false && $password !== '', 'Defina a senha das contas fictícias.');
            foreach (['carlos' => '/funcionario', 'roberto' => '/administracao'] as $name => $path) {
                $client = new IdentityClient($baseUrl);
                $token = $client->tokenFrom($client->request('/login'));
                $guestId = $client->sessionId;
                $response = $client->request('/login', ['email' => $name . '@example.test', 'senha' => $password, 'csrf' => $token]);
                expect($response['status'] === 303 && $response['location'] === $path, 'O login deve abrir a área do perfil.');
                expect($client->sessionId !== '' && $guestId !== '' && $client->sessionId !== $guestId, 'O login deve regenerar o ID da sessão.');
                expect($client->request($path)['status'] === 200, 'A área do perfil deve ficar disponível.');
                $otherArea = $path === '/funcionario' ? '/administracao' : '/funcionario';
                expect($client->request($otherArea)['status'] === 403, 'A área do outro perfil deve ficar restrita.');
            }
        },
        'Logout com formulário válido encerra o acesso' => static function () use ($baseUrl): void {
            $password = getenv('APP_DEMO_PASSWORD');
            expect($password !== false && $password !== '', 'Defina a senha das contas fictícias.');
            $client = new IdentityClient($baseUrl);
            $token = $client->tokenFrom($client->request('/login'));
            $response = $client->request('/login', ['email' => 'carlos@example.test', 'senha' => $password, 'csrf' => $token]);
            expect($response['location'] === '/funcionario', 'O login deve abrir a área privada.');
            expect($client->request('/logout', [])['status'] === 403, 'O formulário de logout deve exigir token CSRF.');
            $token = $client->tokenFrom($client->request('/funcionario'));
            $response = $client->request('/logout', ['csrf' => $token]);
            expect($response['status'] === 303 && $response['location'] === '/login', 'O logout deve levar ao login.');
            expect($client->sessionId === '', 'O cookie de sessão deve ser removido.');
            expect($client->request('/funcionario')['location'] === '/login', 'A sessão deve terminar após o logout.');
        },
    ];
}
