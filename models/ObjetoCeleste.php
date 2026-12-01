<?php
/**
 * Model de Objetos Celestes catalogados pelo clube.
 */

declare(strict_types=1);

class ObjetoCeleste extends BaseModel
{
    public function paginate(array $filters, int $page = 1, int $perPage = ITEMS_PER_PAGE): array
    {
        $where = ['1=1'];
        $params = [];

        if (!empty($filters['busca'])) {
            $where[] = '(nome LIKE :busca_nome OR constelacao LIKE :busca_const OR descricao LIKE :busca_desc)';
            $term = '%' . trim($filters['busca']) . '%';
            $params[':busca_nome'] = $term;
            $params[':busca_const'] = $term;
            $params[':busca_desc'] = $term;
        }

        if (!empty($filters['tipo'])) {
            $where[] = 'tipo = :tipo';
            $params[':tipo'] = $filters['tipo'];
        }

        $whereSql = implode(' AND ', $where);

        $countSql = "SELECT COUNT(*) FROM objetos_celestes WHERE {$whereSql}";
        $dataSql = "SELECT o.*,
                           (SELECT COUNT(*) FROM registros_observacao r WHERE r.objeto_id = o.id) AS total_registros
                    FROM objetos_celestes o
                    WHERE {$whereSql}
                    ORDER BY o.nome ASC";

        return $this->paginateQuery($countSql, $dataSql, $params, $page, $perPage);
    }

    public function allForSelect(): array
    {
        $stmt = $this->pdo->query(
            'SELECT id, nome, tipo, magnitude, constelacao FROM objetos_celestes ORDER BY nome ASC'
        );
        return $stmt->fetchAll();
    }

    public function findById(int $id): ?array
    {
        $stmt = $this->pdo->prepare('SELECT * FROM objetos_celestes WHERE id = :id LIMIT 1');
        $stmt->execute([':id' => $id]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public function create(array $data): int
    {
        $stmt = $this->pdo->prepare(
            'INSERT INTO objetos_celestes (nome, tipo, magnitude, constelacao, descricao)
             VALUES (:nome, :tipo, :magnitude, :constelacao, :descricao)'
        );
        $stmt->execute([
            ':nome'        => trim($data['nome']),
            ':tipo'        => $data['tipo'],
            ':magnitude'   => $data['magnitude'] !== '' ? $data['magnitude'] : null,
            ':constelacao' => trim((string) $data['constelacao']) ?: null,
            ':descricao'   => $data['descricao'] ?: null,
        ]);
        return (int) $this->pdo->lastInsertId();
    }

    public function update(int $id, array $data): bool
    {
        $stmt = $this->pdo->prepare(
            'UPDATE objetos_celestes
             SET nome = :nome,
                 tipo = :tipo,
                 magnitude = :magnitude,
                 constelacao = :constelacao,
                 descricao = :descricao
             WHERE id = :id'
        );
        return $stmt->execute([
            ':nome'        => trim($data['nome']),
            ':tipo'        => $data['tipo'],
            ':magnitude'   => $data['magnitude'] !== '' ? $data['magnitude'] : null,
            ':constelacao' => trim((string) $data['constelacao']) ?: null,
            ':descricao'   => $data['descricao'] ?: null,
            ':id'          => $id,
        ]);
    }

    public function delete(int $id): array
    {
        $stmtReg = $this->pdo->prepare('SELECT COUNT(*) FROM registros_observacao WHERE objeto_id = :id');
        $stmtReg->execute([':id' => $id]);
        if ((int) $stmtReg->fetchColumn() > 0) {
            return [
                'deleted' => false,
                'error'   => 'Não é possível excluir este objeto celeste porque existem registros de observação associados a ele.',
            ];
        }

        $stmt = $this->pdo->prepare('DELETE FROM objetos_celestes WHERE id = :id');
        $stmt->execute([':id' => $id]);
        return ['deleted' => $stmt->rowCount() > 0, 'error' => null];
    }
}
