<?php

declare(strict_types=1);

require_once __DIR__ . '/../src/database.php';
require_once __DIR__ . '/../src/session.php';
require_once __DIR__ . '/../src/identity.php';
require_once __DIR__ . '/../src/tickets.php';
require_once __DIR__ . '/../src/ticket_page.php';

function redirect(string $destination): never
{
    header("Location: {$destination}", true, 303);
    exit;
}

function field(string $name): string
{
    return is_string($_POST[$name] ?? null) ? $_POST[$name] : '';
}

function escape(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function render(string $title, string $view, array $data = [], int $status = 200): never
{
    http_response_code($status);
    header('Content-Type: text/html; charset=UTF-8');
    require __DIR__ . '/../views/layout.php';
    exit;
}

header('Cache-Control: no-store');
header('X-Content-Type-Options: nosniff');
header("Content-Security-Policy: default-src 'self'; base-uri 'none'; frame-ancestors 'none'; form-action 'self'");

$path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$method = $_SERVER['REQUEST_METHOD'];
$allowedMethods = [
    '/' => ['GET'],
    '/cadastro' => ['GET', 'POST'],
    '/login' => ['GET', 'POST'],
    '/logout' => ['POST'],
    '/funcionario' => ['GET'],
    '/administracao' => ['GET'],
    '/chamado' => ['GET', 'POST'],
];

if (!isset($allowedMethods[$path])) {
    render('Página não encontrada', 'message', ['message' => 'Confira o endereço e tente de novo.'], 404);
}
if (!in_array($method, $allowedMethods[$path], true)) {
    header('Allow: ' . implode(', ', $allowedMethods[$path]));
    render('Método indisponível', 'message', ['message' => 'Abra a página pelo menu da aplicação.'], 405);
}

try {
    startSession();
    $user = currentUser();
    if ($path === '/') {
        redirect($user === null ? '/login' : homeFor($user));
    }

    if (!in_array($path, ['/login', '/cadastro'], true)) {
        if ($user === null) {
            redirect('/login');
        }
    } elseif ($user !== null) {
        redirect(homeFor($user));
    }

    if ($method === 'POST' && !validCsrfToken(field('csrf'))) {
        render('Formulário inválido', 'message', ['message' => 'Abra o formulário novamente e tente de novo.'], 403);
    }

    switch ($path) {
        case '/cadastro':
            $name = field('nome');
            $email = field('email');
            $error = null;
            if ($method === 'POST') {
                $error = registerEmployee(connectDatabase(), $name, $email, field('senha'), field('confirmacao'));
                if ($error === null) {
                    $_SESSION['registered'] = true;
                    redirect('/login');
                }
            }
            render('Criar conta', 'identity', compact('path', 'name', 'email', 'error'), $error === null ? 200 : 422);

        case '/login':
            $email = field('email');
            $error = null;
            $registered = isset($_SESSION['registered']);
            unset($_SESSION['registered']);
            if ($method === 'POST') {
                $authenticated = authenticate(connectDatabase(), $email, field('senha'));
                if ($authenticated !== null) {
                    signIn($authenticated['id']);
                    redirect(homeFor($authenticated));
                }
                $error = 'E-mail ou senha incorretos.';
            }
            render('Entrar', 'identity', compact('path', 'email', 'error', 'registered'), $error === null ? 200 : 401);

        case '/logout':
            endSession();
            redirect('/login');

        case '/chamado':
            ticketPage(connectDatabase(), $user, $method);

        case '/funcionario':
        case '/administracao':
            if ($path !== homeFor($user)) {
                render('Acesso restrito', 'message', ['message' => 'Seu perfil não tem acesso a esta área.'], 403);
            }
            $title = $user['perfil'] === 'administrador' ? 'Área administrativa' : 'Área do funcionário';
            render($title, 'home', compact('user') + ticketDashboard(connectDatabase(), $user));
    }
} catch (Throwable $error) {
    error_log($error->getMessage());
    render('Serviço indisponível', 'message', ['message' => 'Tente novamente em instantes.'], 500);
}
