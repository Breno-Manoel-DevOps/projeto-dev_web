<?php
/**
 * Controle de autenticação, sessão e níveis de acesso (Admin / Membro).
 */

declare(strict_types=1);

function isLoggedIn(): bool
{
    return !empty($_SESSION['user']['id']);
}

function currentUser(): ?array
{
    return $_SESSION['user'] ?? null;
}

function isAdmin(): bool
{
    return isLoggedIn() && (($_SESSION['user']['nivel'] ?? '') === 'admin');
}

function loginUser(array $user): void
{
    session_regenerate_id(true);
    $_SESSION['user'] = [
        'id'        => (int) $user['id'],
        'membro_id' => isset($user['membro_id']) ? (int) $user['membro_id'] : null,
        'nome'      => $user['nome'],
        'email'     => $user['email'],
        'nivel'     => $user['nivel'],
        'foto'      => $user['foto'] ?? null,
    ];
}

function refreshSessionUser(array $user): void
{
    if (!isLoggedIn()) {
        return;
    }
    $_SESSION['user']['nome'] = $user['nome'];
    $_SESSION['user']['email'] = $user['email'];
    $_SESSION['user']['nivel'] = $user['nivel'];
    if (array_key_exists('membro_id', $user)) {
        $_SESSION['user']['membro_id'] = $user['membro_id'] ? (int) $user['membro_id'] : null;
    }
    if (array_key_exists('foto', $user)) {
        $_SESSION['user']['foto'] = $user['foto'];
    }
}

function logoutUser(): void
{
    $_SESSION = [];
    if (ini_get('session.use_cookies')) {
        $params = session_get_cookie_params();
        setcookie(
            session_name(),
            '',
            time() - 42000,
            $params['path'],
            $params['domain'],
            $params['secure'],
            $params['httponly']
        );
    }
    session_destroy();
}

/**
 * Garante que apenas usuários autenticados e ativos acessem páginas internas.
 */
function requireAuth(): void
{
    if (!isLoggedIn()) {
        setFlash('warning', 'Faça login para acessar o sistema do observatório.');
        redirect('login');
    }

    // Revalida status do usuário no banco para evitar sessões de contas desativadas
    $pdo = Database::getConnection();
    $stmt = $pdo->prepare(
        'SELECT u.id, u.nome, u.email, u.nivel, u.status, m.id AS membro_id, m.foto
         FROM usuarios u
         LEFT JOIN membros m ON m.usuario_id = u.id
         WHERE u.id = :id LIMIT 1'
    );
    $stmt->execute([':id' => $_SESSION['user']['id']]);
    $user = $stmt->fetch();

    if (!$user || $user['status'] !== 'ativo') {
        logoutUser();
        session_start();
        setFlash('danger', 'Sua conta foi desativada ou não existe mais. Contate a administração.');
        redirect('login');
    }

    refreshSessionUser($user);
}

/**
 * Restringe determinada operação apenas a administradores.
 */
function requireAdmin(string $redirectPage = 'dashboard'): void
{
    requireAuth();
    if (!isAdmin()) {
        setFlash('danger', 'Acesso restrito: apenas administradores podem executar esta ação.');
        redirect($redirectPage);
    }
}
