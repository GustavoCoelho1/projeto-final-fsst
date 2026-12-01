<?php

declare(strict_types=1);

require_once __DIR__ . '/../src/database.php';

$password = getenv('APP_DEMO_PASSWORD');
if ($password === false || $password === '') {
    fwrite(STDERR, "Defina APP_DEMO_PASSWORD para as contas fictícias.\n");
    exit(1);
}

$users = [
    ['Carlos', 'carlos@example.test', 'funcionario'],
    ['Mariana', 'mariana@example.test', 'funcionario'],
    ['Roberto', 'roberto@example.test', 'administrador'],
];
$tickets = [
    'carlos@example.test' => ['Impressora indisponível', 'A impressora da recepção está desligada.', 'hardware', 'alta'],
    'mariana@example.test' => ['Falha de conexão', 'A conexão da estação cai durante o uso.', 'rede', 'media'],
];

$db = connectDatabase();
$db->beginTransaction();

try {
    $insertUser = $db->prepare(
        'INSERT INTO users (nome, email, password_hash, perfil)
         VALUES (:nome, :email, :hash, :perfil)
         ON CONFLICT (email) DO NOTHING'
    );
    $findUser = $db->prepare(
        'SELECT id FROM users WHERE email = :email AND perfil = :perfil FOR UPDATE'
    );
    $insertTicket = $db->prepare(
        'INSERT INTO tickets (user_id, titulo, descricao, categoria, prioridade)
         SELECT :autor, :titulo, :descricao, :categoria, :prioridade
         WHERE NOT EXISTS (
             SELECT 1 FROM tickets WHERE user_id = :autor_existente AND titulo = :titulo_existente
         )'
    );

    foreach ($users as [$name, $email, $role]) {
        $insertUser->execute([
            'nome' => $name,
            'email' => $email,
            'hash' => password_hash($password, PASSWORD_DEFAULT),
            'perfil' => $role,
        ]);
        $findUser->execute(['email' => $email, 'perfil' => $role]);
        $userId = $findUser->fetchColumn();
        $findUser->closeCursor();
        if ($userId === false) {
            throw new RuntimeException("A conta fictícia {$email} tem um perfil divergente.");
        }

        if (isset($tickets[$email])) {
            [$title, $description, $category, $priority] = $tickets[$email];
            $insertTicket->execute([
                'autor' => $userId,
                'titulo' => $title,
                'descricao' => $description,
                'categoria' => $category,
                'prioridade' => $priority,
                'autor_existente' => $userId,
                'titulo_existente' => $title,
            ]);
        }
    }

    $db->commit();
} catch (Throwable $error) {
    $db->rollBack();
    throw $error;
}

echo "Dados fictícios inicializados.\n";
