<?php
/**
 * Model de Membros (integrado com a tabela usuarios).
 */

declare(strict_types=1);

class Membro extends BaseModel
{
    public function paginate(array $filters, int $page = 1, int $perPage = ITEMS_PER_PAGE): array
    {
        $where = ['1=1'];
        $params = [];

        if (!empty($filters['busca'])) {
            $where[] = '(u.nome LIKE :busca_nome OR u.email LIKE :busca_email OR m.telefone LIKE :busca_tel)';
            $term = '%' . trim($filters['busca']) . '%';
            $params[':busca_nome'] = $term;
            $params[':busca_email'] = $term;
            $params[':busca_tel'] = $term;
        }

        if (!empty($filters['nivel_experiencia'])) {
            $where[] = 'm.nivel_experiencia = :exp';
            $params[':exp'] = $filters['nivel_experiencia'];
        }

        if (!empty($filters['status'])) {
            $where[] = 'u.status = :status';
            $params[':status'] = $filters['status'];
        }

        if (!empty($filters['nivel'])) {
            $where[] = 'u.nivel = :nivel';
            $params[':nivel'] = $filters['nivel'];
        }

        $whereSql = implode(' AND ', $where);

        $countSql = "SELECT COUNT(*)
                     FROM membros m
                     INNER JOIN usuarios u ON u.id = m.usuario_id
                     WHERE {$whereSql}";

        $dataSql = "SELECT m.*, u.nome, u.email, u.nivel, u.status, u.data_cadastro,
                           (SELECT COUNT(*) FROM registros_observacao r WHERE r.membro_id = m.id) AS total_registros
                    FROM membros m
                    INNER JOIN usuarios u ON u.id = m.usuario_id
                    WHERE {$whereSql}
                    ORDER BY u.nome ASC";

        return $this->paginateQuery($countSql, $dataSql, $params, $page, $perPage);
    }

    public function allForSelect(): array
    {
        $stmt = $this->pdo->query(
            "SELECT m.id, u.nome, u.status, m.nivel_experiencia
             FROM membros m
             INNER JOIN usuarios u ON u.id = m.usuario_id
             ORDER BY u.nome ASC"
        );
        return $stmt->fetchAll();
    }

    public function findById(int $id): ?array
    {
        $stmt = $this->pdo->prepare(
            'SELECT m.*, u.nome, u.email, u.nivel, u.status, u.data_cadastro
             FROM membros m
             INNER JOIN usuarios u ON u.id = m.usuario_id
             WHERE m.id = :id
             LIMIT 1'
        );
        $stmt->execute([':id' => $id]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public function findByUsuarioId(int $usuarioId): ?array
    {
        $stmt = $this->pdo->prepare(
            'SELECT m.*, u.nome, u.email, u.nivel, u.status, u.data_cadastro
             FROM membros m
             INNER JOIN usuarios u ON u.id = m.usuario_id
             WHERE m.usuario_id = :usuario_id
             LIMIT 1'
        );
        $stmt->execute([':usuario_id' => $usuarioId]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public function createWithUsuario(array $data): int
    {
        $this->pdo->beginTransaction();
        try {
            $stmtUser = $this->pdo->prepare(
                'INSERT INTO usuarios (nome, email, senha, nivel, status)
                 VALUES (:nome, :email, :senha, :nivel, :status)'
            );
            $stmtUser->execute([
                ':nome'   => trim($data['nome']),
                ':email'  => mb_strtolower(trim($data['email'])),
                ':senha'  => password_hash($data['senha'], PASSWORD_DEFAULT),
                ':nivel'  => $data['nivel'],
                ':status' => $data['status'],
            ]);
            $usuarioId = (int) $this->pdo->lastInsertId();

            $stmtMember = $this->pdo->prepare(
                'INSERT INTO membros (usuario_id, telefone, nivel_experiencia, data_entrada, observacoes, foto)
                 VALUES (:usuario_id, :telefone, :nivel_experiencia, :data_entrada, :observacoes, :foto)'
            );
            $stmtMember->execute([
                ':usuario_id'        => $usuarioId,
                ':telefone'          => $data['telefone'] ?: null,
                ':nivel_experiencia' => $data['nivel_experiencia'],
                ':data_entrada'      => $data['data_entrada'],
                ':observacoes'       => $data['observacoes'] ?: null,
                ':foto'              => $data['foto'] ?? null,
            ]);

            $memberId = (int) $this->pdo->lastInsertId();
            $this->pdo->commit();
            return $memberId;
        } catch (Throwable $e) {
            $this->pdo->rollBack();
            throw $e;
        }
    }

    public function updateWithUsuario(int $id, array $data): bool
    {
        $member = $this->findById($id);
        if (!$member) {
            return false;
        }

        $this->pdo->beginTransaction();
        try {
            $userSql = 'UPDATE usuarios SET nome = :nome, email = :email, nivel = :nivel, status = :status';
            $userParams = [
                ':nome'   => trim($data['nome']),
                ':email'  => mb_strtolower(trim($data['email'])),
                ':nivel'  => $data['nivel'],
                ':status' => $data['status'],
                ':id'     => $member['usuario_id'],
            ];

            if (!empty($data['senha'])) {
                $userSql .= ', senha = :senha';
                $userParams[':senha'] = password_hash($data['senha'], PASSWORD_DEFAULT);
            }

            $userSql .= ' WHERE id = :id';
            $this->pdo->prepare($userSql)->execute($userParams);

            $stmtMember = $this->pdo->prepare(
                'UPDATE membros
                 SET telefone = :telefone,
                     nivel_experiencia = :nivel_experiencia,
                     data_entrada = :data_entrada,
                     observacoes = :observacoes,
                     foto = :foto
                 WHERE id = :id'
            );
            $stmtMember->execute([
                ':telefone'          => $data['telefone'] ?: null,
                ':nivel_experiencia' => $data['nivel_experiencia'],
                ':data_entrada'      => $data['data_entrada'],
                ':observacoes'       => $data['observacoes'] ?: null,
                ':foto'              => $data['foto'] ?? $member['foto'],
                ':id'                => $id,
            ]);

            $this->pdo->commit();
            return true;
        } catch (Throwable $e) {
            $this->pdo->rollBack();
            throw $e;
        }
    }

    public function updateOwnProfile(int $usuarioId, array $data): bool
    {
        $member = $this->findByUsuarioId($usuarioId);
        if (!$member) {
            return false;
        }

        $this->pdo->beginTransaction();
        try {
            $userSql = 'UPDATE usuarios SET nome = :nome, email = :email';
            $userParams = [
                ':nome'  => trim($data['nome']),
                ':email' => mb_strtolower(trim($data['email'])),
                ':id'    => $usuarioId,
            ];

            if (!empty($data['senha'])) {
                $userSql .= ', senha = :senha';
                $userParams[':senha'] = password_hash($data['senha'], PASSWORD_DEFAULT);
            }
            $userSql .= ' WHERE id = :id';
            $this->pdo->prepare($userSql)->execute($userParams);

            $stmtMember = $this->pdo->prepare(
                'UPDATE membros
                 SET telefone = :telefone,
                     nivel_experiencia = :nivel_experiencia,
                     observacoes = :observacoes,
                     foto = :foto
                 WHERE id = :id'
            );
            $stmtMember->execute([
                ':telefone'          => $data['telefone'] ?: null,
                ':nivel_experiencia' => $data['nivel_experiencia'],
                ':observacoes'       => $data['observacoes'] ?: null,
                ':foto'              => $data['foto'] ?? $member['foto'],
                ':id'                => $member['id'],
            ]);

            $this->pdo->commit();
            return true;
        } catch (Throwable $e) {
            $this->pdo->rollBack();
            throw $e;
        }
    }

    /**
     * Exclui um membro e seu usuário associado caso não possua vínculos históricos.
     *
     * @return array{deleted: bool, error: ?string, foto: ?string}
     */
    public function delete(int $id): array
    {
        $member = $this->findById($id);
        if (!$member) {
            return ['deleted' => false, 'error' => 'Membro não encontrado.', 'foto' => null];
        }

        $stmtReg = $this->pdo->prepare('SELECT COUNT(*) FROM registros_observacao WHERE membro_id = :id');
        $stmtReg->execute([':id' => $id]);
        if ((int) $stmtReg->fetchColumn() > 0) {
            return [
                'deleted' => false,
                'error'   => 'Não é possível excluir este membro porque ele possui registros de observação vinculados. Considere alterar o status para Inativo.',
                'foto'    => null,
            ];
        }

        $stmtEv = $this->pdo->prepare('SELECT COUNT(*) FROM eventos WHERE criado_por = :uid');
        $stmtEv->execute([':uid' => $member['usuario_id']]);
        if ((int) $stmtEv->fetchColumn() > 0) {
            return [
                'deleted' => false,
                'error'   => 'Não é possível excluir este membro porque ele é o criador de eventos cadastrados. Considere desativá-lo.',
                'foto'    => null,
            ];
        }

        $stmtEq = $this->pdo->prepare('SELECT COUNT(*) FROM equipamentos WHERE dono = :dono');
        $stmtEq->execute([':dono' => (string) $id]);
        if ((int) $stmtEq->fetchColumn() > 0) {
            return [
                'deleted' => false,
                'error'   => 'Não é possível excluir este membro porque existem equipamentos vinculados a ele.',
                'foto'    => null,
            ];
        }

        $stmtDel = $this->pdo->prepare('DELETE FROM usuarios WHERE id = :uid');
        $stmtDel->execute([':uid' => $member['usuario_id']]);

        return ['deleted' => true, 'error' => null, 'foto' => $member['foto']];
    }

    public function countActive(): int
    {
        $stmt = $this->pdo->query(
            "SELECT COUNT(*) FROM membros m
             INNER JOIN usuarios u ON u.id = m.usuario_id
             WHERE u.status = 'ativo'"
        );
        return (int) $stmt->fetchColumn();
    }
}
