<?php
/**
 * Front Controller da aplicação MVC.
 * Carrega configurações, helpers, models e despacha a rota solicitada.
 */

declare(strict_types=1);

require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/config/database.php';

require_once __DIR__ . '/includes/helpers.php';
require_once __DIR__ . '/includes/flash.php';
require_once __DIR__ . '/includes/csrf.php';
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/upload.php';

// Autoload simples para Models e Controllers
spl_autoload_register(static function (string $class): void {
    $paths = [
        ROOT_PATH . '/models/' . $class . '.php',
        ROOT_PATH . '/controllers/' . $class . '.php',
    ];
    foreach ($paths as $file) {
        if (is_file($file)) {
            require_once $file;
            return;
        }
    }
});

$page = (string) ($_GET['page'] ?? (isLoggedIn() ? 'dashboard' : 'login'));
$action = (string) ($_GET['action'] ?? 'index');

$routes = [
    'login'        => [AuthController::class, 'login'],
    'logout'       => [AuthController::class, 'logout'],
    'dashboard'    => [DashboardController::class, 'index'],
    'membros'      => [MembroController::class, $action],
    'equipamentos' => [EquipamentoController::class, $action],
    'locais'       => [LocalController::class, $action],
    'eventos'      => [EventoController::class, $action],
    'objetos'      => [ObjetoCelesteController::class, $action],
    'registros'    => [RegistroObservacaoController::class, $action],
    'relatorios'   => [RelatorioController::class, $action],
    'perfil'       => [PerfilController::class, 'index'],
];

if (!isset($routes[$page])) {
    http_response_code(404);
    if (isLoggedIn()) {
        setFlash('warning', 'Página solicitada não encontrada.');
        redirect('dashboard');
    }
    redirect('login');
}

[$controllerClass, $method] = $routes[$page];
$controller = new $controllerClass();

if (!method_exists($controller, $method)) {
    http_response_code(404);
    setFlash('warning', 'Ação solicitada não encontrada.');
    redirect($page === 'login' ? 'login' : 'dashboard');
}

$controller->$method();
