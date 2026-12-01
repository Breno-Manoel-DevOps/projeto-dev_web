<?php
/**
 * Classe base para todos os Models com suporte a PDO e paginação parametrizada.
 */

declare(strict_types=1);

abstract class BaseModel
{
    protected PDO $pdo;

    public function __construct()
    {
        $this->pdo = Database::getConnection();
    }

    /**
     * Executa uma consulta paginada com contagem total usando prepared statements.
     *
     * @return array{items: array, total: int, page: int, per_page: int, total_pages: int}
     */
    protected function paginateQuery(
        string $countSql,
        string $dataSql,
        array $params,
        int $page,
        int $perPage = ITEMS_PER_PAGE
    ): array {
        $stmtCount = $this->pdo->prepare($countSql);
        foreach ($params as $key => $value) {
            $stmtCount->bindValue($key, $value);
        }
        $stmtCount->execute();
        $total = (int) $stmtCount->fetchColumn();

        $totalPages = max(1, (int) ceil($total / $perPage));
        $page = max(1, min($page, $totalPages));
        $offset = ($page - 1) * $perPage;

        $stmtData = $this->pdo->prepare($dataSql . ' LIMIT :_limit OFFSET :_offset');
        foreach ($params as $key => $value) {
            $stmtData->bindValue($key, $value);
        }
        $stmtData->bindValue(':_limit', $perPage, PDO::PARAM_INT);
        $stmtData->bindValue(':_offset', $offset, PDO::PARAM_INT);
        $stmtData->execute();

        return [
            'items'       => $stmtData->fetchAll(),
            'total'       => $total,
            'page'        => $page,
            'per_page'    => $perPage,
            'total_pages' => $totalPages,
        ];
    }
}
