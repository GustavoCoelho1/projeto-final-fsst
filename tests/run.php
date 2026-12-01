<?php

declare(strict_types=1);

require_once __DIR__ . '/../src/database.php';

function expect(bool $condition, string $message): void
{
    if (!$condition) {
        throw new RuntimeException($message);
    }
}

$db = connectDatabase();
$cases = [
    'Perfis das contas fictícias' => static function () use ($db): void {
        $roles = $db->query(
            "SELECT email, perfil FROM users WHERE email LIKE '%@example.test'"
        )->fetchAll(PDO::FETCH_KEY_PAIR);
        expect(($roles['carlos@example.test'] ?? null) === 'funcionario', 'Perfil de Carlos incorreto.');
        expect(($roles['mariana@example.test'] ?? null) === 'funcionario', 'Perfil de Mariana incorreto.');
        expect(($roles['roberto@example.test'] ?? null) === 'administrador', 'Perfil de Roberto incorreto.');
    },
    'Senhas fictícias armazenadas como hashes' => static function () use ($db): void {
        $password = getenv('APP_DEMO_PASSWORD');
        expect($password !== false && $password !== '', 'Defina a senha fictícia do ambiente.');
        $hashes = $db->query(
            "SELECT password_hash FROM users WHERE email IN (
                'carlos@example.test', 'mariana@example.test', 'roberto@example.test'
            )"
        )->fetchAll(PDO::FETCH_COLUMN);
        expect(count($hashes) === 3, 'São esperadas três contas fictícias.');
        foreach ($hashes as $hash) {
            expect($password !== $hash && password_verify($password, $hash), 'Hash de senha inválido.');
        }
    },
    'Chamados distintos de Carlos e Mariana' => static function () use ($db): void {
        $owners = $db->query(
            "SELECT users.email, tickets.titulo
             FROM tickets JOIN users ON users.id = tickets.user_id
             WHERE (users.email = 'carlos@example.test' AND tickets.titulo = 'Impressora indisponível')
                OR (users.email = 'mariana@example.test' AND tickets.titulo = 'Falha de conexão')"
        )->fetchAll();
        expect(count($owners) === 2, 'O conjunto de chamados fictícios está incompleto ou duplicado.');
        expect(count(array_unique(array_column($owners, 'email'))) === 2, 'Os chamados precisam de autores distintos.');
    },
    'Valores padrão de perfil e status' => static function () use ($db): void {
        $db->beginTransaction();
        try {
            $user = $db->prepare(
                'INSERT INTO users (nome, email, password_hash)
                 VALUES (:nome, :email, :hash) RETURNING id, perfil'
            );
            $user->execute([
                'nome' => 'Conta de teste',
                'email' => 'padrao-' . bin2hex(random_bytes(8)) . '@example.test',
                'hash' => password_hash('Senha fictícia de teste', PASSWORD_DEFAULT),
            ]);
            $created = $user->fetch();
            expect($created !== false && $created['perfil'] === 'funcionario', 'Perfil padrão incorreto.');

            $ticket = $db->prepare(
                "INSERT INTO tickets (user_id, titulo, descricao, categoria, prioridade)
                 VALUES (:autor, 'Chamado de teste', :descricao, 'software', 'baixa')
                 RETURNING status, descricao"
            );
            $description = "Erro ao abrir o arquivo d'exemplo";
            $ticket->execute(['autor' => $created['id'], 'descricao' => $description]);
            $createdTicket = $ticket->fetch();
            expect($createdTicket !== false && $createdTicket['status'] === 'pendente', 'Status inicial incorreto.');
            expect($createdTicket['descricao'] === $description, 'A descrição deve ser persistida integralmente.');
        } finally {
            $db->rollBack();
        }
    },
];

if (in_array('--http', $argv, true)) {
    require_once __DIR__ . '/identity.php';
    require_once __DIR__ . '/tickets.php';
    require_once __DIR__ . '/security.php';
    $baseUrl = 'http://127.0.0.1:8080';
    $cases += identityCases($db, $baseUrl) + ticketCases($db, $baseUrl) + securityCases($db, $baseUrl);
}

$failures = 0;
foreach ($cases as $name => $case) {
    try {
        $case();
        echo "[OK] {$name}\n";
    } catch (Throwable $error) {
        $failures++;
        fwrite(STDERR, "[FALHOU] {$name}: {$error->getMessage()}\n");
    }
}

printf("%d de %d testes aprovados.\n", count($cases) - $failures, count($cases));
exit($failures === 0 ? 0 : 1);
