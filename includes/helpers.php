<?php
/**
 * Funções auxiliares globais (escape HTML, URLs, formatação, badges e paginação).
 */

declare(strict_types=1);

/**
 * Escapa strings para saída segura em HTML (prevenção contra XSS).
 */
function e(mixed $value): string
{
    return htmlspecialchars((string) ($value ?? ''), ENT_QUOTES, 'UTF-8');
}

/**
 * Constrói uma URL interna baseada no front controller index.php.
 */
function url(string $page = 'dashboard', array $params = []): string
{
    $query = array_merge(['page' => $page], $params);
    // Remove parâmetros vazios para manter URLs limpas
    $query = array_filter($query, static fn($v) => $v !== null && $v !== '');
    return BASE_URL . '/index.php?' . http_build_query($query);
}

/**
 * Gera URL para arquivos estáticos em assets/ ou uploads/.
 */
function asset(string $path): string
{
    return BASE_URL . '/' . ltrim($path, '/');
}

/**
 * Redireciona para uma rota interna e encerra a execução.
 */
function redirect(string $page, array $params = []): never
{
    header('Location: ' . url($page, $params));
    exit;
}

/**
 * Formata data (AAAA-MM-DD) para exibição (DD/MM/AAAA).
 */
function formatDate(?string $date, string $format = 'd/m/Y'): string
{
    if (empty($date)) {
        return '—';
    }
    try {
        return (new DateTimeImmutable($date))->format($format);
    } catch (Exception) {
        return $date;
    }
}

/**
 * Formata data e hora para exibição amigável.
 */
function formatDateTime(?string $dateTime, string $format = 'd/m/Y H:i'): string
{
    if (empty($dateTime)) {
        return '—';
    }
    try {
        return (new DateTimeImmutable($dateTime))->format($format);
    } catch (Exception) {
        return $dateTime;
    }
}

/**
 * Formata hora (HH:MM:SS) para HH:MM.
 */
function formatTime(?string $time): string
{
    if (empty($time)) {
        return '—';
    }
    return substr($time, 0, 5);
}

/**
 * Retorna texto truncado com reticências.
 */
function truncateText(?string $text, int $limit = 90): string
{
    $text = trim((string) $text);
    if ($text === '') {
        return '—';
    }
    if (mb_strlen($text) <= $limit) {
        return $text;
    }
    return mb_substr($text, 0, $limit - 1) . '…';
}

/**
 * Tabela centralizada de rótulos e classes visuais para todos os ENUMs do sistema.
 */
function badgeMeta(string $category, ?string $value): array
{
    static $map = [
        'nivel' => [
            'admin'  => ['Administrador', 'badge-space-purple', 'bi-shield-check'],
            'membro' => ['Membro', 'badge-space-blue', 'bi-person'],
        ],
        'status_usuario' => [
            'ativo'   => ['Ativo', 'badge-space-success', 'bi-check-circle'],
            'inativo' => ['Inativo', 'badge-space-danger', 'bi-x-circle'],
        ],
        'nivel_experiencia' => [
            'iniciante'     => ['Iniciante', 'badge-space-info', 'bi-stars'],
            'intermediario' => ['Intermediário', 'badge-space-blue', 'bi-compass'],
            'avancado'      => ['Avançado', 'badge-space-amber', 'bi-award'],
        ],
        'equipamento_tipo' => [
            'telescopio' => ['Telescópio', 'badge-space-blue', 'bi-bullseye'],
            'binoculo'   => ['Binóculo', 'badge-space-purple', 'bi-binoculars'],
            'camera'     => ['Câmera', 'badge-space-amber', 'bi-camera'],
            'filtro'     => ['Filtro', 'badge-space-info', 'bi-funnel'],
            'outro'      => ['Outro', 'badge-space-muted', 'bi-tools'],
        ],
        'equipamento_status' => [
            'disponivel' => ['Disponível', 'badge-space-success', 'bi-check-circle'],
            'em_uso'     => ['Em Uso', 'badge-space-amber', 'bi-clock-history'],
            'manutencao' => ['Manutenção', 'badge-space-danger', 'bi-wrench'],
        ],
        'qualidade_ceu' => [
            'excelente' => ['Excelente', 'badge-space-success', 'bi-moon-stars'],
            'boa'       => ['Boa', 'badge-space-blue', 'bi-stars'],
            'regular'   => ['Regular', 'badge-space-amber', 'bi-cloud-moon'],
            'ruim'      => ['Ruim', 'badge-space-danger', 'bi-cloud-haze'],
        ],
        'ativo_bool' => [
            '1' => ['Ativo', 'badge-space-success', 'bi-check-circle'],
            '0' => ['Inativo', 'badge-space-muted', 'bi-pause-circle'],
        ],
        'evento_tipo' => [
            'observacao_lunar' => ['Observação Lunar', 'badge-space-amber', 'bi-moon'],
            'planetaria'       => ['Planetária', 'badge-space-blue', 'bi-globe2'],
            'deep_sky'         => ['Céu Profundo', 'badge-space-purple', 'bi-stars'],
            'eclipse'          => ['Eclipse', 'badge-space-danger', 'bi-circle-half'],
            'meteoro'          => ['Chuva de Meteoros', 'badge-space-info', 'bi-lightning'],
            'outro'            => ['Outro', 'badge-space-muted', 'bi-calendar-event'],
        ],
        'evento_status' => [
            'agendado'  => ['Agendado', 'badge-space-blue', 'bi-calendar-check'],
            'realizado' => ['Realizado', 'badge-space-success', 'bi-check2-all'],
            'cancelado' => ['Cancelado', 'badge-space-danger', 'bi-x-octagon'],
        ],
        'objeto_tipo' => [
            'planeta'    => ['Planeta', 'badge-space-blue', 'bi-globe'],
            'estrela'    => ['Estrela', 'badge-space-amber', 'bi-star-fill'],
            'nebulosa'   => ['Nebulosa', 'badge-space-purple', 'bi-cloud-fog2'],
            'galaxia'    => ['Galáxia', 'badge-space-info', 'bi-brightness-high'],
            'aglomerado' => ['Aglomerado', 'badge-space-success', 'bi-asterisk'],
            'cometa'     => ['Cometa', 'badge-space-danger', 'bi-wind'],
            'outro'      => ['Outro', 'badge-space-muted', 'bi-moon'],
        ],
        'condicoes_ceu' => [
            'limpo'                => ['Céu Limpo', 'badge-space-success', 'bi-moon-stars-fill'],
            'parcialmente_nublado' => ['Parcialmente Nublado', 'badge-space-amber', 'bi-cloud-moon'],
            'nublado'              => ['Nublado', 'badge-space-danger', 'bi-clouds'],
        ],
    ];

    $key = (string) ($value ?? '');
    if (isset($map[$category][$key])) {
        return $map[$category][$key];
    }

    return [ucfirst(str_replace('_', ' ', $key ?: 'N/D')), 'badge-space-muted', 'bi-tag'];
}

/**
 * Renderiza um badge estilizado no padrão Dark Space.
 */
function renderBadge(string $category, mixed $value): string
{
    [$label, $class, $icon] = badgeMeta($category, (string) $value);
    return sprintf(
        '<span class="badge badge-space %s"><i class="bi %s me-1"></i>%s</span>',
        e($class),
        e($icon),
        e($label)
    );
}

/**
 * Retorna apenas o rótulo textual legível de um ENUM (útil para PDF e relatórios).
 */
function enumLabel(string $category, mixed $value): string
{
    [$label] = badgeMeta($category, (string) $value);
    return $label;
}

/**
 * Retorna a lista de opções de um ENUM para selects de formulários e filtros.
 */
function enumOptions(string $category): array
{
    $keysMap = [
        'nivel'              => ['admin', 'membro'],
        'status_usuario'     => ['ativo', 'inativo'],
        'nivel_experiencia'  => ['iniciante', 'intermediario', 'avancado'],
        'equipamento_tipo'   => ['telescopio', 'binoculo', 'camera', 'filtro', 'outro'],
        'equipamento_status' => ['disponivel', 'em_uso', 'manutencao'],
        'qualidade_ceu'      => ['excelente', 'boa', 'regular', 'ruim'],
        'evento_tipo'        => ['observacao_lunar', 'planetaria', 'deep_sky', 'eclipse', 'meteoro', 'outro'],
        'evento_status'      => ['agendado', 'realizado', 'cancelado'],
        'objeto_tipo'        => ['planeta', 'estrela', 'nebulosa', 'galaxia', 'aglomerado', 'cometa', 'outro'],
        'condicoes_ceu'      => ['limpo', 'parcialmente_nublado', 'nublado'],
    ];

    $options = [];
    foreach ($keysMap[$category] ?? [] as $key) {
        $options[$key] = enumLabel($category, $key);
    }
    return $options;
}

/**
 * Renderiza paginação Bootstrap 5 preservando todos os filtros ativos na URL.
 */
function renderPagination(int $currentPage, int $totalPages, string $pageRoute, array $queryParams = []): string
{
    if ($totalPages <= 1) {
        return '';
    }

    unset($queryParams['page'], $queryParams['action']);

    $html = '<nav aria-label="Navegação de páginas" class="mt-4"><ul class="pagination pagination-space justify-content-center mb-0">';

    $prevDisabled = $currentPage <= 1 ? ' disabled' : '';
    $prevParams = array_merge($queryParams, ['pg' => max(1, $currentPage - 1)]);
    $html .= '<li class="page-item' . $prevDisabled . '"><a class="page-link" href="' . e(url($pageRoute, $prevParams)) . '" aria-label="Anterior"><i class="bi bi-chevron-left"></i></a></li>';

    $start = max(1, $currentPage - 2);
    $end = min($totalPages, $currentPage + 2);

    if ($start > 1) {
        $html .= '<li class="page-item"><a class="page-link" href="' . e(url($pageRoute, array_merge($queryParams, ['pg' => 1]))) . '">1</a></li>';
        if ($start > 2) {
            $html .= '<li class="page-item disabled"><span class="page-link">…</span></li>';
        }
    }

    for ($i = $start; $i <= $end; $i++) {
        $active = $i === $currentPage ? ' active' : '';
        $html .= '<li class="page-item' . $active . '"><a class="page-link" href="' . e(url($pageRoute, array_merge($queryParams, ['pg' => $i]))) . '">' . $i . '</a></li>';
    }

    if ($end < $totalPages) {
        if ($end < $totalPages - 1) {
            $html .= '<li class="page-item disabled"><span class="page-link">…</span></li>';
        }
        $html .= '<li class="page-item"><a class="page-link" href="' . e(url($pageRoute, array_merge($queryParams, ['pg' => $totalPages]))) . '">' . $totalPages . '</a></li>';
    }

    $nextDisabled = $currentPage >= $totalPages ? ' disabled' : '';
    $nextParams = array_merge($queryParams, ['pg' => min($totalPages, $currentPage + 1)]);
    $html .= '<li class="page-item' . $nextDisabled . '"><a class="page-link" href="' . e(url($pageRoute, $nextParams)) . '" aria-label="Próxima"><i class="bi bi-chevron-right"></i></a></li>';

    $html .= '</ul></nav>';
    return $html;
}

/**
 * Verifica se o item de menu atual corresponde à página ativa.
 */
function isActivePage(string $page): string
{
    $current = $_GET['page'] ?? 'dashboard';
    return $current === $page ? 'active' : '';
}
