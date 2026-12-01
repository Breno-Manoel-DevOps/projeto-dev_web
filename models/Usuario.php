<?php
/**
 * Model de Usuários para autenticação e controle de credenciais.
 */

declare(strict_types=1);

class Usuario extends BaseModel
{
    public function findByEmail(string $email): ?array
    {
        $stmt = $this->pdo->prepare(
            'SELECT u.*, m.id AS membro_id, m.foto
             FROM usuarios u
             LEFT JOIN membros m ON m.usuario_id = u.id
             WHERE u.email = :email
             LIMIT 1'
        );
        $stmt->execute([':email' => mb_strtolower(trim($email))]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public function findById(int $id): ?array
    {
        $stmt = $this->pdo->prepare(
            'SELECT u.*, m.id AS membro_id, m.foto
             FROM usuarios u
             LEFT JOIN membros m ON m.usuario_id = u.id
             WHERE u.id = :id
             LIMIT 1'
        );
        $stmt->execute([':id' => $id]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public function emailExists(string $email, ?int $excludeUserId = null): bool
    {
        $sql = 'SELECT COUNT(*) FROM usuarios WHERE email = :email';
        $params = [':email' => mb_strtolower(trim($email))];

        if ($excludeUserId !== null) {
            $sql .= ' AND id <> :exclude_id';
            $params[':exclude_id'] = $excludeUserId;
        }

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($params);
        return (int) $stmt->fetchColumn() > 0;
    }

    public function updatePassword(int $userId, string $plainPassword): bool
    {
        $stmt = $this->pdo->prepare('UPDATE usuarios SET senha = :senha WHERE id = :id');
        return $stmt->execute([
            ':senha' => password_hash($plainPassword, PASSWORD_DEFAULT),
            ':id'    => $userId,
        ]);
    }
}
