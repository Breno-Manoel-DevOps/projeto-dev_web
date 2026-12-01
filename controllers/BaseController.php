<?php
/**
 * Classe base para todos os Controllers com utilitários de renderização e validação.
 */

declare(strict_types=1);

abstract class BaseController
{
    /**
     * Renderiza uma view dentro do layout principal (ou isolada quando $layout = null).
     */
    protected function render(string $view, array $data = [], ?string $layout = 'main'): void
    {
        extract($data, EXTR_SKIP);

        $viewFile = ROOT_PATH . '/views/' . $view . '.php';
        if (!is_file($viewFile)) {
            http_response_code(404);
            exit('View não encontrada: ' . e($view));
        }

        if ($layout === null) {
            require $viewFile;
            return;
        }

        ob_start();
        require $viewFile;
        $content = ob_get_clean();

        $layoutFile = ROOT_PATH . '/views/layouts/' . $layout . '.php';
        if (!is_file($layoutFile)) {
            exit('Layout não encontrado: ' . e($layout));
        }
        require $layoutFile;
    }

    protected function isPost(): bool
    {
        return ($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST';
    }

    protected function getInt(string $key, int $default = 0): int
    {
        return (int) ($_GET[$key] ?? $_POST[$key] ?? $default);
    }

    protected function currentPageNumber(): int
    {
        return max(1, (int) ($_GET['pg'] ?? 1));
    }

    protected function validateRequired(string $value, string $label, array &$errors, int $minLen = 1): void
    {
        $trimmed = trim($value);
        if ($trimmed === '') {
            $errors[] = "O campo {$label} é obrigatório.";
        } elseif (mb_strlen($trimmed) < $minLen) {
            $errors[] = "O campo {$label} deve ter pelo menos {$minLen} caracteres.";
        }
    }

    protected function validateEnum(string $value, array $allowedKeys, string $label, array &$errors): void
    {
        if (!in_array($value, $allowedKeys, true)) {
            $errors[] = "Valor inválido selecionado para {$label}.";
        }
    }

    protected function validateDate(string $value, string $label, bool $required, array &$errors): void
    {
        if ($value === '') {
            if ($required) {
                $errors[] = "O campo {$label} é obrigatório.";
            }
            return;
        }
        $dt = DateTimeImmutable::createFromFormat('Y-m-d', $value);
        if (!$dt || $dt->format('Y-m-d') !== $value) {
            $errors[] = "Informe uma data válida para {$label}.";
        }
    }
}
