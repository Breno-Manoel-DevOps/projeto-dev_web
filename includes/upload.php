<?php
/**
 * Gerenciamento seguro de upload e remoção de imagens (membros e registros).
 */

declare(strict_types=1);

/**
 * Processa o upload opcional de uma imagem.
 *
 * @return array{success: bool, filename: ?string, error: ?string}
 */
function handleImageUpload(string $fieldName, string $subDir, ?string $currentFile = null): array
{
    if (!isset($_FILES[$fieldName]) || $_FILES[$fieldName]['error'] === UPLOAD_ERR_NO_FILE) {
        return ['success' => true, 'filename' => $currentFile, 'error' => null];
    }

    $file = $_FILES[$fieldName];

    if ($file['error'] !== UPLOAD_ERR_OK) {
        return ['success' => false, 'filename' => $currentFile, 'error' => 'Falha ao enviar o arquivo (código ' . $file['error'] . ').'];
    }

    if ($file['size'] > UPLOAD_MAX_SIZE) {
        return ['success' => false, 'filename' => $currentFile, 'error' => 'A imagem excede o limite máximo permitido de 5 MB.'];
    }

    $allowedMime = [
        'image/jpeg' => 'jpg',
        'image/png'  => 'png',
        'image/webp' => 'webp',
    ];

    $finfo = new finfo(FILEINFO_MIME_TYPE);
    $mime = $finfo->file($file['tmp_name']);

    if (!isset($allowedMime[$mime])) {
        return ['success' => false, 'filename' => $currentFile, 'error' => 'Formato inválido. Envie apenas imagens JPG, PNG ou WEBP.'];
    }

    $targetDir = UPLOAD_PATH . DIRECTORY_SEPARATOR . $subDir;
    if (!is_dir($targetDir) && !mkdir($targetDir, 0755, true)) {
        return ['success' => false, 'filename' => $currentFile, 'error' => 'Não foi possível preparar o diretório de uploads.'];
    }

    $newFilename = bin2hex(random_bytes(16)) . '.' . $allowedMime[$mime];
    $destination = $targetDir . DIRECTORY_SEPARATOR . $newFilename;

    if (!move_uploaded_file($file['tmp_name'], $destination)) {
        return ['success' => false, 'filename' => $currentFile, 'error' => 'Erro ao salvar a imagem enviada no servidor.'];
    }

    // Remove o arquivo antigo apenas após salvar o novo com sucesso
    if (!empty($currentFile)) {
        deleteUploadedFile($subDir, $currentFile);
    }

    return ['success' => true, 'filename' => $newFilename, 'error' => null];
}

/**
 * Remove um arquivo salvo em uploads/ de maneira segura.
 */
function deleteUploadedFile(string $subDir, ?string $filename): void
{
    if (empty($filename)) {
        return;
    }
    $safeName = basename($filename);
    $fullPath = UPLOAD_PATH . DIRECTORY_SEPARATOR . $subDir . DIRECTORY_SEPARATOR . $safeName;
    if (is_file($fullPath)) {
        @unlink($fullPath);
    }
}
