<?php
/**
 * Gerenciador de conexão PDO com o banco de dados MySQL.
 */

declare(strict_types=1);

class Database
{
    private static ?PDO $instance = null;

    // Credenciais padrão compatíveis com XAMPP / Laragon
    private const DB_HOST = '127.0.0.1';
    private const DB_PORT = '3306';
    private const DB_NAME = 'clube_astronomia';
    private const DB_USER = 'root';
    private const DB_PASS = '';
    private const DB_CHARSET = 'utf8mb4';

    private function __construct() {}
    private function __clone() {}

    /**
     * Retorna a instância única de PDO configurada com prepared statements reais.
     */
    public static function getConnection(): PDO
    {
        if (self::$instance === null) {
            $host = getenv('DB_HOST') ?: self::DB_HOST;
            $port = getenv('DB_PORT') ?: self::DB_PORT;
            $name = getenv('DB_NAME') ?: self::DB_NAME;
            $user = getenv('DB_USER') ?: self::DB_USER;
            $pass = getenv('DB_PASS');
            if ($pass === false) {
                $pass = self::DB_PASS;
            }

            $dsn = sprintf(
                'mysql:host=%s;port=%s;dbname=%s;charset=%s',
                $host,
                $port,
                $name,
                self::DB_CHARSET
            );

            $options = [
                PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES   => false,
            ];

            try {
                self::$instance = new PDO($dsn, $user, $pass, $options);
            } catch (PDOException $e) {
                http_response_code(500);
                exit(
                    '<div style="font-family:system-ui,sans-serif;background:#0B0E17;color:#F8FAFC;min-height:100vh;display:flex;align-items:center;justify-content:center;padding:2rem;">'
                    . '<div style="max-width:560px;background:#141A26;border:1px solid #1E293B;border-radius:12px;padding:2rem;">'
                    . '<h2 style="color:#EF4444;margin-top:0;">Erro de Conexão com o Banco de Dados</h2>'
                    . '<p style="color:#94A3B8;line-height:1.6;">Não foi possível conectar ao MySQL. Verifique se o serviço está ativo no XAMPP/Laragon e se o script <code>database/schema.sql</code> já foi importado.</p>'
                    . '<p style="color:#64748B;font-size:0.85rem;margin-bottom:0;">Detalhe técnico: ' . htmlspecialchars($e->getMessage(), ENT_QUOTES, 'UTF-8') . '</p>'
                    . '</div></div>'
                );
            }
        }

        return self::$instance;
    }
}
