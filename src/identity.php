<?php

declare(strict_types=1);

function registerEmployee(PDO $db, string $name, string $email, string $password, string $confirmation): ?string
{
    $name = trim($name);
    $email = strtolower(trim($email));

    if ($name === '' || str_contains($name, "\0") || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        return 'Informe um nome e um e-mail válido.';
    }
    if (!validPasswordInput($password) || $password !== $confirmation) {
        return 'Informe uma senha de até 72 bytes e confirme o mesmo valor.';
    }

    $statement = $db->prepare(
        "INSERT INTO users (nome, email, password_hash, perfil)
         VALUES (:nome, :email, :hash, 'funcionario')
         ON CONFLICT (email) DO NOTHING"
    );
    $statement->execute([
        'nome' => $name,
        'email' => $email,
        'hash' => password_hash($password, PASSWORD_DEFAULT),
    ]);

    return $statement->rowCount() === 1 ? null : 'Este e-mail já está cadastrado.';
}

function authenticate(PDO $db, string $email, string $password): ?array
{
    $email = strtolower(trim($email));
    if (!filter_var($email, FILTER_VALIDATE_EMAIL) || !validPasswordInput($password)) {
        return null;
    }

    $statement = $db->prepare('SELECT id, nome, perfil, password_hash FROM users WHERE email = :email');
    $statement->execute(['email' => $email]);
    $user = $statement->fetch();

    if ($user === false || !password_verify($password, $user['password_hash'])) {
        return null;
    }

    unset($user['password_hash']);
    return $user;
}

function validPasswordInput(string $password): bool
{
    return $password !== '' && strlen($password) <= 72 && !str_contains($password, "\0");
}

function currentUser(): ?array
{
    if (!isset($_SESSION['user_id'])) {
        return null;
    }

    $statement = connectDatabase()->prepare('SELECT id, nome, perfil FROM users WHERE id = :id');
    $statement->execute(['id' => $_SESSION['user_id']]);
    $user = $statement->fetch();
    if ($user === false) {
        unset($_SESSION['user_id']);
        return null;
    }

    return $user;
}

function homeFor(array $user): string
{
    return $user['perfil'] === 'administrador' ? '/administracao' : '/funcionario';
}
