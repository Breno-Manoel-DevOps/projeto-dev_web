<?php
/**
 * Sistema de mensagens flash via sessão para feedback ao usuário.
 */

declare(strict_types=1);

function setFlash(string $type, string $message): void
{
    $_SESSION['_flashes'][] = [
        'type'    => $type,
        'message' => $message,
    ];
}

function getFlashes(): array
{
    $flashes = $_SESSION['_flashes'] ?? [];
    unset($_SESSION['_flashes']);
    return $flashes;
}

function renderFlashes(): string
{
    $flashes = getFlashes();
    if (empty($flashes)) {
        return '';
    }

    $icons = [
        'success' => 'bi-check-circle-fill',
        'danger'  => 'bi-exclamation-octagon-fill',
        'warning' => 'bi-exclamation-triangle-fill',
        'info'    => 'bi-info-circle-fill',
    ];

    $html = '<div class="flash-container mb-3">';
    foreach ($flashes as $flash) {
        $type = in_array($flash['type'], ['success', 'danger', 'warning', 'info'], true) ? $flash['type'] : 'info';
        $icon = $icons[$type] ?? 'bi-info-circle-fill';
        $html .= sprintf(
            '<div class="alert alert-space alert-%s alert-dismissible fade show d-flex align-items-center gap-2 shadow-sm" role="alert">'
            . '<i class="bi %s fs-5"></i>'
            . '<div class="flex-grow-1">%s</div>'
            . '<button type="button" class="btn-close btn-close-white" data-bs-dismiss="alert" aria-label="Fechar"></button>'
            . '</div>',
            e($type),
            e($icon),
            e($flash['message'])
        );
    }
    $html .= '</div>';

    return $html;
}
