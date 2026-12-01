<?php
/**
 * Model de Locais de Observação Astronômica.
 */

declare(strict_types=1);

class Local extends BaseModel
{
    public function paginate(array $filters, int $page = 1, int $perPage = ITEMS_PER_PAGE): array
    {
        $where = ['1=1'];
        $params = [];

        if (!empty($filters['busca'])) {
            $where[] = '(nome LIKE :busca_nome OR cidade LIKE :busca_cidade OR estado LIKE :busca_uf)';
            $term = '%' . trim($filters['busca']) . '%';
            $params[':busca_nome'] = $term;
            $params[':busca_cidade'] = $term;
            $params[':busca_uf'] = $term;
        }

        if (!empty($filters['qualidade_ceu'])) {
            $where[] = 'qualidade_ceu = :qualidade';
            $params[':qualidade'] = $filters['qualidade_ceu'];
        }

        if (isset($filters['ativo']) && $filters['ativo'] !== '') {
            $where[] = 'ativo = :ativo';
            $params[':ativo'] = (int) $filters['ativo'];
        }

        $whereSql = implode(' AND ', $where);

        $countSql = "SELECT COUNT(*) FROM locais WHERE {$whereSql}";
        $dataSql = "SELECT l.*,
                           (SELECT COUNT(*) FROM eventos e WHERE e.local_id = l.id) AS total_eventos
                    FROM locais l
                    WHERE {$whereSql}
                    ORDER BY l.ativo DESC, l.nome ASC";

        return $this->paginateQuery($countSql, $dataSql, $params, $page, $perPage);
    }

    public function allForSelect(bool $onlyActive = false): array
    {
        $sql = 'SELECT id, nome, cidade, estado, qualidade_ceu, ativo FROM locais';
        if ($onlyActive) {
            $sql .= ' WHERE ativo = 1';
        }
        $sql .= ' ORDER BY nome ASC';
        return $this->pdo->query($sql)->fetchAll();
    }

    public function findById(int $id): ?array
    {
        $stmt = $this->pdo->prepare('SELECT * FROM locais WHERE id = :id LIMIT 1');
        $stmt->execute([':id' => $id]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public function create(array $data): int
    {
        $stmt = $this->pdo->prepare(
            'INSERT INTO locais (nome, cidade, estado, qualidade_ceu, latitude, longitude, descricao, ativo)
             VALUES (:nome, :cidade, :estado, :qualidade_ceu, :latitude, :longitude, :descricao, :ativo)'
        );
        $stmt->execute([
            ':nome'          => trim($data['nome']),
            ':cidade'        => trim($data['cidade']),
            ':estado'        => mb_strtoupper(trim($data['estado'])),
            ':qualidade_ceu' => $data['qualidade_ceu'],
            ':latitude'      => $data['latitude'] !== '' ? $data['latitude'] : null,
            ':longitude'     => $data['longitude'] !== '' ? $data['longitude'] : null,
            ':descricao'     => $data['descricao'] ?: null,
            ':ativo'         => !empty($data['ativo']) ? 1 : 0,
        ]);
        return (int) $this->pdo->lastInsertId();
    }

    public function update(int $id, array $data): bool
    {
        $stmt = $this->pdo->prepare(
            'UPDATE locais
             SET nome = :nome,
                 cidade = :cidade,
                 estado = :estado,
                 qualidade_ceu = :qualidade_ceu,
                 latitude = :latitude,
                 longitude = :longitude,
                 descricao = :descricao,
                 ativo = :ativo
             WHERE id = :id'
        );
        return $stmt->execute([
            ':nome'          => trim($data['nome']),
            ':cidade'        => trim($data['cidade']),
            ':estado'        => mb_strtoupper(trim($data['estado'])),
            ':qualidade_ceu' => $data['qualidade_ceu'],
            ':latitude'      => $data['latitude'] !== '' ? $data['latitude'] : null,
            ':longitude'     => $data['longitude'] !== '' ? $data['longitude'] : null,
            ':descricao'     => $data['descricao'] ?: null,
            ':ativo'         => !empty($data['ativo']) ? 1 : 0,
            ':id'            => $id,
        ]);
    }

    public function delete(int $id): array
    {
        $stmtEv = $this->pdo->prepare('SELECT COUNT(*) FROM eventos WHERE local_id = :id');
        $stmtEv->execute([':id' => $id]);
        if ((int) $stmtEv->fetchColumn() > 0) {
            return [
                'deleted' => false,
                'error'   => 'Não é possível excluir este local porque existem eventos associados a ele. Você pode marcá-lo como Inativo.',
            ];
        }

        $stmt = $this->pdo->prepare('DELETE FROM locais WHERE id = :id');
        $stmt->execute([':id' => $id]);
        return ['deleted' => $stmt->rowCount() > 0, 'error' => null];
    }
}
