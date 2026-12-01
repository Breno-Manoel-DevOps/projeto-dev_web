<?php
/**
 * Model de Registros de Observação com busca avançada e suporte a relatórios PDF.
 */

declare(strict_types=1);

class RegistroObservacao extends BaseModel
{
    /**
     * Constrói cláusula WHERE e parâmetros reutilizáveis entre listagem e relatório PDF.
     */
    private function buildFilters(array $filters): array
    {
        $where = ['1=1'];
        $params = [];

        if (!empty($filters['busca'])) {
            $where[] = '(o.nome LIKE :busca_obj OR ev.titulo LIKE :busca_ev OR r.anotacoes LIKE :busca_anot OR u.nome LIKE :busca_mem)';
            $term = '%' . trim($filters['busca']) . '%';
            $params[':busca_obj'] = $term;
            $params[':busca_ev'] = $term;
            $params[':busca_anot'] = $term;
            $params[':busca_mem'] = $term;
        }

        if (!empty($filters['tipo_objeto'])) {
            $where[] = 'o.tipo = :tipo_objeto';
            $params[':tipo_objeto'] = $filters['tipo_objeto'];
        }

        if (!empty($filters['data_inicio'])) {
            $where[] = 'DATE(r.data_registro) >= :data_inicio';
            $params[':data_inicio'] = $filters['data_inicio'];
        }

        if (!empty($filters['data_fim'])) {
            $where[] = 'DATE(r.data_registro) <= :data_fim';
            $params[':data_fim'] = $filters['data_fim'];
        }

        if (!empty($filters['local_id'])) {
            $where[] = 'ev.local_id = :local_id';
            $params[':local_id'] = (int) $filters['local_id'];
        }

        if (!empty($filters['equipamento_id'])) {
            $where[] = 'r.equipamento_id = :equipamento_id';
            $params[':equipamento_id'] = (int) $filters['equipamento_id'];
        }

        if (!empty($filters['condicoes_ceu'])) {
            $where[] = 'r.condicoes_ceu = :condicoes_ceu';
            $params[':condicoes_ceu'] = $filters['condicoes_ceu'];
        }

        if (!empty($filters['membro_id'])) {
            $where[] = 'r.membro_id = :membro_id';
            $params[':membro_id'] = (int) $filters['membro_id'];
        }

        return [implode(' AND ', $where), $params];
    }

    private function baseJoins(): string
    {
        return 'FROM registros_observacao r
                INNER JOIN eventos ev ON ev.id = r.evento_id
                INNER JOIN locais l ON l.id = ev.local_id
                INNER JOIN membros m ON m.id = r.membro_id
                INNER JOIN usuarios u ON u.id = m.usuario_id
                INNER JOIN objetos_celestes o ON o.id = r.objeto_id
                INNER JOIN equipamentos eq ON eq.id = r.equipamento_id';
    }

    public function paginate(array $filters, int $page = 1, int $perPage = ITEMS_PER_PAGE): array
    {
        [$whereSql, $params] = $this->buildFilters($filters);
        $joins = $this->baseJoins();

        $countSql = "SELECT COUNT(*) {$joins} WHERE {$whereSql}";
        $dataSql = "SELECT r.*,
                           ev.titulo AS evento_titulo,
                           ev.data_evento,
                           l.id AS local_id,
                           l.nome AS local_nome,
                           l.cidade AS local_cidade,
                           l.estado AS local_estado,
                           u.nome AS membro_nome,
                           u.id AS usuario_id,
                           o.nome AS objeto_nome,
                           o.tipo AS objeto_tipo,
                           o.constelacao AS objeto_constelacao,
                           o.magnitude AS objeto_magnitude,
                           eq.nome AS equipamento_nome,
                           eq.tipo AS equipamento_tipo
                    {$joins}
                    WHERE {$whereSql}
                    ORDER BY r.data_registro DESC, r.id DESC";

        return $this->paginateQuery($countSql, $dataSql, $params, $page, $perPage);
    }

    public function forReport(array $filters): array
    {
        [$whereSql, $params] = $this->buildFilters($filters);
        $joins = $this->baseJoins();

        $sql = "SELECT r.*,
                       ev.titulo AS evento_titulo,
                       l.nome AS local_nome,
                       l.cidade AS local_cidade,
                       l.estado AS local_estado,
                       u.nome AS membro_nome,
                       o.nome AS objeto_nome,
                       o.tipo AS objeto_tipo,
                       o.constelacao AS objeto_constelacao,
                       o.magnitude AS objeto_magnitude,
                       eq.nome AS equipamento_nome,
                       eq.marca AS equipamento_marca,
                       eq.modelo AS equipamento_modelo
                {$joins}
                WHERE {$whereSql}
                ORDER BY r.data_registro DESC, r.id DESC";

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    public function recent(int $limit = 5): array
    {
        $joins = $this->baseJoins();
        $stmt = $this->pdo->prepare(
            "SELECT r.*, ev.titulo AS evento_titulo, l.nome AS local_nome,
                    u.nome AS membro_nome, o.nome AS objeto_nome, o.tipo AS objeto_tipo,
                    eq.nome AS equipamento_nome
             {$joins}
             ORDER BY r.data_registro DESC, r.id DESC
             LIMIT :limit"
        );
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function countAll(): int
    {
        return (int) $this->pdo->query('SELECT COUNT(*) FROM registros_observacao')->fetchColumn();
    }

    public function skyConditionStats(): array
    {
        return $this->pdo->query(
            'SELECT condicoes_ceu, COUNT(*) AS total
             FROM registros_observacao
             GROUP BY condicoes_ceu
             ORDER BY total DESC'
        )->fetchAll();
    }

    public function objectTypeStats(): array
    {
        return $this->pdo->query(
            'SELECT o.tipo, COUNT(*) AS total
             FROM registros_observacao r
             INNER JOIN objetos_celestes o ON o.id = r.objeto_id
             GROUP BY o.tipo
             ORDER BY total DESC'
        )->fetchAll();
    }

    public function findById(int $id): ?array
    {
        $joins = $this->baseJoins();
        $stmt = $this->pdo->prepare(
            "SELECT r.*, u.id AS usuario_id, u.nome AS membro_nome, o.nome AS objeto_nome,
                    ev.titulo AS evento_titulo, l.nome AS local_nome, eq.nome AS equipamento_nome
             {$joins}
             WHERE r.id = :id
             LIMIT 1"
        );
        $stmt->execute([':id' => $id]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public function create(array $data): int
    {
        $stmt = $this->pdo->prepare(
            'INSERT INTO registros_observacao
             (evento_id, membro_id, objeto_id, equipamento_id, data_registro, condicoes_ceu, anotacoes, imagem)
             VALUES
             (:evento_id, :membro_id, :objeto_id, :equipamento_id, :data_registro, :condicoes_ceu, :anotacoes, :imagem)'
        );
        $stmt->execute([
            ':evento_id'      => (int) $data['evento_id'],
            ':membro_id'      => (int) $data['membro_id'],
            ':objeto_id'      => (int) $data['objeto_id'],
            ':equipamento_id' => (int) $data['equipamento_id'],
            ':data_registro'  => $data['data_registro'],
            ':condicoes_ceu'  => $data['condicoes_ceu'],
            ':anotacoes'      => trim($data['anotacoes']),
            ':imagem'         => $data['imagem'] ?? null,
        ]);
        return (int) $this->pdo->lastInsertId();
    }

    public function update(int $id, array $data): bool
    {
        $stmt = $this->pdo->prepare(
            'UPDATE registros_observacao
             SET evento_id = :evento_id,
                 membro_id = :membro_id,
                 objeto_id = :objeto_id,
                 equipamento_id = :equipamento_id,
                 data_registro = :data_registro,
                 condicoes_ceu = :condicoes_ceu,
                 anotacoes = :anotacoes,
                 imagem = :imagem
             WHERE id = :id'
        );
        return $stmt->execute([
            ':evento_id'      => (int) $data['evento_id'],
            ':membro_id'      => (int) $data['membro_id'],
            ':objeto_id'      => (int) $data['objeto_id'],
            ':equipamento_id' => (int) $data['equipamento_id'],
            ':data_registro'  => $data['data_registro'],
            ':condicoes_ceu'  => $data['condicoes_ceu'],
            ':anotacoes'      => trim($data['anotacoes']),
            ':imagem'         => $data['imagem'] ?? null,
            ':id'             => $id,
        ]);
    }

    public function delete(int $id): ?string
    {
        $record = $this->findById($id);
        if (!$record) {
            return null;
        }
        $stmt = $this->pdo->prepare('DELETE FROM registros_observacao WHERE id = :id');
        $stmt->execute([':id' => $id]);
        return $record['imagem'];
    }
}
