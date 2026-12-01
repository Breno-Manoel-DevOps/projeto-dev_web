<?php
/**
 * Model de Eventos de Observação com suporte à busca avançada.
 */

declare(strict_types=1);

class Evento extends BaseModel
{
    public function paginate(array $filters, int $page = 1, int $perPage = ITEMS_PER_PAGE): array
    {
        $where = ['1=1'];
        $params = [];

        if (!empty($filters['busca'])) {
            $where[] = '(e.titulo LIKE :busca_titulo OR e.descricao LIKE :busca_desc)';
            $term = '%' . trim($filters['busca']) . '%';
            $params[':busca_titulo'] = $term;
            $params[':busca_desc'] = $term;
        }

        if (!empty($filters['tipo'])) {
            $where[] = 'e.tipo = :tipo';
            $params[':tipo'] = $filters['tipo'];
        }

        if (!empty($filters['status'])) {
            $where[] = 'e.status = :status';
            $params[':status'] = $filters['status'];
        }

        if (!empty($filters['local_id'])) {
            $where[] = 'e.local_id = :local_id';
            $params[':local_id'] = (int) $filters['local_id'];
        }

        if (!empty($filters['qualidade_ceu'])) {
            $where[] = 'l.qualidade_ceu = :qualidade_ceu';
            $params[':qualidade_ceu'] = $filters['qualidade_ceu'];
        }

        if (!empty($filters['data_inicio'])) {
            $where[] = 'e.data_evento >= :data_inicio';
            $params[':data_inicio'] = $filters['data_inicio'];
        }

        if (!empty($filters['data_fim'])) {
            $where[] = 'e.data_evento <= :data_fim';
            $params[':data_fim'] = $filters['data_fim'];
        }

        $whereSql = implode(' AND ', $where);

        $countSql = "SELECT COUNT(*)
                     FROM eventos e
                     INNER JOIN locais l ON l.id = e.local_id
                     WHERE {$whereSql}";

        $dataSql = "SELECT e.*,
                           l.nome AS local_nome,
                           l.cidade AS local_cidade,
                           l.estado AS local_estado,
                           l.qualidade_ceu AS local_qualidade_ceu,
                           u.nome AS criador_nome,
                           (SELECT COUNT(*) FROM registros_observacao r WHERE r.evento_id = e.id) AS total_registros
                    FROM eventos e
                    INNER JOIN locais l ON l.id = e.local_id
                    INNER JOIN usuarios u ON u.id = e.criado_por
                    WHERE {$whereSql}
                    ORDER BY e.data_evento DESC, e.hora_inicio DESC";

        return $this->paginateQuery($countSql, $dataSql, $params, $page, $perPage);
    }

    public function allForSelect(): array
    {
        $stmt = $this->pdo->query(
            'SELECT e.id, e.titulo, e.data_evento, e.status, l.nome AS local_nome
             FROM eventos e
             INNER JOIN locais l ON l.id = e.local_id
             ORDER BY e.data_evento DESC, e.hora_inicio DESC'
        );
        return $stmt->fetchAll();
    }

    public function upcoming(int $limit = 5): array
    {
        $stmt = $this->pdo->prepare(
            "SELECT e.*, l.nome AS local_nome, l.cidade, l.estado, l.qualidade_ceu
             FROM eventos e
             INNER JOIN locais l ON l.id = e.local_id
             WHERE e.data_evento >= CURDATE() AND e.status = 'agendado'
             ORDER BY e.data_evento ASC, e.hora_inicio ASC
             LIMIT :limit"
        );
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function countUpcoming(): int
    {
        $stmt = $this->pdo->query(
            "SELECT COUNT(*) FROM eventos WHERE data_evento >= CURDATE() AND status = 'agendado'"
        );
        return (int) $stmt->fetchColumn();
    }

    public function findById(int $id): ?array
    {
        $stmt = $this->pdo->prepare(
            'SELECT e.*, l.nome AS local_nome, u.nome AS criador_nome
             FROM eventos e
             INNER JOIN locais l ON l.id = e.local_id
             INNER JOIN usuarios u ON u.id = e.criado_por
             WHERE e.id = :id
             LIMIT 1'
        );
        $stmt->execute([':id' => $id]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public function create(array $data): int
    {
        $stmt = $this->pdo->prepare(
            'INSERT INTO eventos (titulo, data_evento, hora_inicio, local_id, tipo, descricao, status, criado_por)
             VALUES (:titulo, :data_evento, :hora_inicio, :local_id, :tipo, :descricao, :status, :criado_por)'
        );
        $stmt->execute([
            ':titulo'      => trim($data['titulo']),
            ':data_evento' => $data['data_evento'],
            ':hora_inicio' => $data['hora_inicio'],
            ':local_id'    => (int) $data['local_id'],
            ':tipo'        => $data['tipo'],
            ':descricao'   => $data['descricao'] ?: null,
            ':status'      => $data['status'],
            ':criado_por'  => (int) $data['criado_por'],
        ]);
        return (int) $this->pdo->lastInsertId();
    }

    public function update(int $id, array $data): bool
    {
        $stmt = $this->pdo->prepare(
            'UPDATE eventos
             SET titulo = :titulo,
                 data_evento = :data_evento,
                 hora_inicio = :hora_inicio,
                 local_id = :local_id,
                 tipo = :tipo,
                 descricao = :descricao,
                 status = :status
             WHERE id = :id'
        );
        return $stmt->execute([
            ':titulo'      => trim($data['titulo']),
            ':data_evento' => $data['data_evento'],
            ':hora_inicio' => $data['hora_inicio'],
            ':local_id'    => (int) $data['local_id'],
            ':tipo'        => $data['tipo'],
            ':descricao'   => $data['descricao'] ?: null,
            ':status'      => $data['status'],
            ':id'          => $id,
        ]);
    }

    public function delete(int $id): array
    {
        $stmtReg = $this->pdo->prepare('SELECT COUNT(*) FROM registros_observacao WHERE evento_id = :id');
        $stmtReg->execute([':id' => $id]);
        if ((int) $stmtReg->fetchColumn() > 0) {
            return [
                'deleted' => false,
                'error'   => 'Não é possível excluir este evento porque existem registros de observação vinculados a ele.',
            ];
        }

        $stmt = $this->pdo->prepare('DELETE FROM eventos WHERE id = :id');
        $stmt->execute([':id' => $id]);
        return ['deleted' => $stmt->rowCount() > 0, 'error' => null];
    }
}
