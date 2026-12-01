<?php
/**
 * Model de Equipamentos Astronômicos.
 */

declare(strict_types=1);

class Equipamento extends BaseModel
{
    public function paginate(array $filters, int $page = 1, int $perPage = ITEMS_PER_PAGE): array
    {
        $where = ['1=1'];
        $params = [];

        if (!empty($filters['busca'])) {
            $where[] = '(e.nome LIKE :busca_nome OR e.marca LIKE :busca_marca OR e.modelo LIKE :busca_modelo)';
            $term = '%' . trim($filters['busca']) . '%';
            $params[':busca_nome'] = $term;
            $params[':busca_marca'] = $term;
            $params[':busca_modelo'] = $term;
        }

        if (!empty($filters['tipo'])) {
            $where[] = 'e.tipo = :tipo';
            $params[':tipo'] = $filters['tipo'];
        }

        if (!empty($filters['status'])) {
            $where[] = 'e.status = :status';
            $params[':status'] = $filters['status'];
        }

        $whereSql = implode(' AND ', $where);

        $countSql = "SELECT COUNT(*) FROM equipamentos e WHERE {$whereSql}";

        $dataSql = "SELECT e.*,
                           CASE
                               WHEN e.dono = 'clube' THEN 'Clube Orionis'
                               ELSE COALESCE(u.nome, CONCAT('Membro #', e.dono))
                           END AS dono_nome
                    FROM equipamentos e
                    LEFT JOIN membros m ON e.dono <> 'clube' AND CAST(m.id AS CHAR) = e.dono
                    LEFT JOIN usuarios u ON u.id = m.usuario_id
                    WHERE {$whereSql}
                    ORDER BY e.nome ASC";

        return $this->paginateQuery($countSql, $dataSql, $params, $page, $perPage);
    }

    public function allForSelect(): array
    {
        $stmt = $this->pdo->query(
            "SELECT e.id, e.nome, e.tipo, e.status,
                    CASE WHEN e.dono = 'clube' THEN 'Clube' ELSE COALESCE(u.nome, 'Membro') END AS dono_nome
             FROM equipamentos e
             LEFT JOIN membros m ON e.dono <> 'clube' AND CAST(m.id AS CHAR) = e.dono
             LEFT JOIN usuarios u ON u.id = m.usuario_id
             ORDER BY e.nome ASC"
        );
        return $stmt->fetchAll();
    }

    public function findById(int $id): ?array
    {
        $stmt = $this->pdo->prepare('SELECT * FROM equipamentos WHERE id = :id LIMIT 1');
        $stmt->execute([':id' => $id]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public function create(array $data): int
    {
        $stmt = $this->pdo->prepare(
            'INSERT INTO equipamentos (nome, tipo, marca, modelo, dono, status, data_aquisicao, observacoes)
             VALUES (:nome, :tipo, :marca, :modelo, :dono, :status, :data_aquisicao, :observacoes)'
        );
        $stmt->execute([
            ':nome'           => trim($data['nome']),
            ':tipo'           => $data['tipo'],
            ':marca'          => trim($data['marca']),
            ':modelo'         => trim($data['modelo']),
            ':dono'           => $data['dono'],
            ':status'         => $data['status'],
            ':data_aquisicao' => $data['data_aquisicao'] ?: null,
            ':observacoes'    => $data['observacoes'] ?: null,
        ]);
        return (int) $this->pdo->lastInsertId();
    }

    public function update(int $id, array $data): bool
    {
        $stmt = $this->pdo->prepare(
            'UPDATE equipamentos
             SET nome = :nome,
                 tipo = :tipo,
                 marca = :marca,
                 modelo = :modelo,
                 dono = :dono,
                 status = :status,
                 data_aquisicao = :data_aquisicao,
                 observacoes = :observacoes
             WHERE id = :id'
        );
        return $stmt->execute([
            ':nome'           => trim($data['nome']),
            ':tipo'           => $data['tipo'],
            ':marca'          => trim($data['marca']),
            ':modelo'         => trim($data['modelo']),
            ':dono'           => $data['dono'],
            ':status'         => $data['status'],
            ':data_aquisicao' => $data['data_aquisicao'] ?: null,
            ':observacoes'    => $data['observacoes'] ?: null,
            ':id'             => $id,
        ]);
    }

    public function delete(int $id): array
    {
        $stmtReg = $this->pdo->prepare('SELECT COUNT(*) FROM registros_observacao WHERE equipamento_id = :id');
        $stmtReg->execute([':id' => $id]);
        if ((int) $stmtReg->fetchColumn() > 0) {
            return [
                'deleted' => false,
                'error'   => 'Não é possível excluir este equipamento porque existem registros de observação associados a ele.',
            ];
        }

        $stmt = $this->pdo->prepare('DELETE FROM equipamentos WHERE id = :id');
        $stmt->execute([':id' => $id]);
        return ['deleted' => $stmt->rowCount() > 0, 'error' => null];
    }

    public function countAvailable(): int
    {
        $stmt = $this->pdo->query("SELECT COUNT(*) FROM equipamentos WHERE status = 'disponivel'");
        return (int) $stmt->fetchColumn();
    }
}
