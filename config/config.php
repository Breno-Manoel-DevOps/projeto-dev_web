<?php
/**
 * Configurações gerais da aplicação.
 * Define constantes de caminhos, sessão, paginação e uploads.
 */

declare(strict_types=1);

date_default_timezone_set('America/Sao_Paulo');

define('APP_NAME', 'Observatório Orionis — Clube de Astronomia Amadora');
define('APP_SHORT_NAME', 'Orionis');
define('APP_SUBTITLE', 'Clube de Astronomia Amadora');
define('ITEMS_PER_PAGE', 8);
define('UPLOAD_MAX_SIZE', 5 * 1024 * 1024); // 5 MB

define('ROOT_PATH', dirname(__DIR__));
define('UPLOAD_PATH', ROOT_PATH . DIRECTORY_SEPARATOR . 'uploads');

// Calcula URL base automaticamente para funcionar em qualquer subpasta (XAMPP/Laragon)
$scriptName = str_replace('\\', '/', $_SERVER['SCRIPT_NAME'] ?? '/index.php');
$baseDir = rtrim(dirname($scriptName), '/');
define('BASE_URL', $baseDir === '' ? '' : $baseDir);

if (session_status() === PHP_SESSION_NONE) {
    session_set_cookie_params([
        'lifetime' => 0,
        'path'     => '/',
        'httponly' => true,
        'samesite' => 'Lax',
    ]);
    session_start();
}
