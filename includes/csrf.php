<?php
/**
 * Proteção CSRF (Cross-Site Request Forgery) para formulários POST.
 */

declare(strict_types=1);

function csrfToken(): string
{
    if (empty($_SESSION['_csrf_token'])) {
        $_SESSION['_csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['_csrf_token'];
}

function csrfField(): string
{
    return '<input type="hidden" name="_csrf_token" value="' . e(csrfToken()) . '">';
}

function verifyCsrf(?string $token = null): bool
{
    $submitted = $token ?? ($_POST['_csrf_token'] ?? '');
    $expected = $_SESSION['_csrf_token'] ?? '';

    if ($submitted === '' || $expected === '') {
        return false;
    }

    return hash_equals($expected, $submitted);
}

function requireCsrf(string $redirectPage = 'dashboard'): void
{
    if (!verifyCsrf()) {
        setFlash('danger', 'Sessão expirada ou token de segurança inválido. Por favor, tente novamente.');
        redirect($redirectPage);
    }
}
