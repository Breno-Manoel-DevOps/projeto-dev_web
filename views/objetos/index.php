<div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-4">
    <div>
        <h2 class="h4 mb-1 fw-bold">Catálogo de Objetos Celestes</h2>
        <p class="text-muted-space small mb-0">Planetas, nebulosas, galáxias, aglomerados estelares e cometas observáveis.</p>
    </div>
    <?php if (isAdmin()): ?>
        <a href="<?= e(url('objetos', ['action' => 'create'])) ?>" class="btn btn-space-primary">
            <i class="bi bi-plus-circle me-2"></i>Novo Objeto Celeste
        </a>
    <?php endif; ?>
</div>

<div class="space-card mb-4">
    <div class="space-card-body">
        <form action="<?= e(BASE_URL . '/index.php') ?>" method="get" class="row g-3 align-items-end">
            <input type="hidden" name="page" value="objetos">

            <div class="col-12 col-md-6">
                <label for="busca" class="form-label">Buscar por nome, constelação ou descrição</label>
                <input type="text" class="form-control" id="busca" name="busca" value="<?= e($filters['busca']) ?>" placeholder="Ex.: Órion, M42, Júpiter, Touro...">
            </div>

            <div class="col-6 col-md-4">
                <label for="tipo" class="form-label">Tipo de Objeto</label>
                <select class="form-select" id="tipo" name="tipo">
                    <option value="">Todos</option>
                    <?php foreach (enumOptions('objeto_tipo') as $k => $label): ?>
                        <option value="<?= e($k) ?>" <?= $filters['tipo'] === $k ? 'selected' : '' ?>><?= e($label) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="col-6 col-md-2 d-flex gap-2">
                <button type="submit" class="btn btn-space-primary flex-grow-1">
                    <i class="bi bi-search me-1"></i>Filtrar
                </button>
                <a href="<?= e(url('objetos')) ?>" class="btn btn-space-outline" title="Limpar filtros">
                    <i class="bi bi-eraser"></i>
                </a>
            </div>
        </form>
    </div>
</div>

<div class="space-card">
    <div class="space-card-header">
        <span class="small text-muted-space">
            Exibindo <strong class="text-white"><?= count($result['items']) ?></strong> de <strong class="text-white"><?= (int) $result['total'] ?></strong> objeto(s)
        </span>
    </div>

    <div class="table-responsive">
        <table class="table table-space table-hover">
            <thead>
                <tr>
                    <th>Objeto Celeste</th>
                    <th>Tipo</th>
                    <th>Constelação</th>
                    <th>Magnitude</th>
                    <th>Observações</th>
                    <?php if (isAdmin()): ?>
                        <th class="text-end">Ações</th>
                    <?php endif; ?>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($result['items'])): ?>
                    <tr>
                        <td colspan="<?= isAdmin() ? 6 : 5 ?>" class="text-center py-5 text-muted-space">
                            <i class="bi bi-stars fs-1 d-block mb-2"></i>
                            Nenhum objeto celeste encontrado.
                        </td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($result['items'] as $obj): ?>
                        <tr>
                            <td>
                                <div class="fw-semibold"><?= e($obj['nome']) ?></div>
                                <div class="small text-muted-space"><?= e(truncateText($obj['descricao'], 70)) ?></div>
                            </td>
                            <td><?= renderBadge('objeto_tipo', $obj['tipo']) ?></td>
                            <td><?= e($obj['constelacao'] ?: '—') ?></td>
                            <td class="text-nowrap">
                                <?php if ($obj['magnitude'] !== null): ?>
                                    <span class="badge badge-space badge-space-amber">
                                        mag <?= e(number_format((float) $obj['magnitude'], 2, ',', '.')) ?>
                                    </span>
                                <?php else: ?>
                                    —
                                <?php endif; ?>
                            </td>
                            <td>
                                <span class="badge badge-space badge-space-muted"><?= (int) $obj['total_registros'] ?></span>
                            </td>
                            <?php if (isAdmin()): ?>
                                <td class="text-end text-nowrap">
                                    <a href="<?= e(url('objetos', ['action' => 'edit', 'id' => $obj['id']])) ?>" class="btn btn-sm btn-space-outline btn-icon-action" title="Editar">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                    <button type="button"
                                            class="btn btn-sm btn-space-outline btn-icon-action text-danger"
                                            title="Excluir"
                                            data-delete-url="<?= e(url('objetos', ['action' => 'delete', 'id' => $obj['id']])) ?>"
                                            data-delete-name="<?= e($obj['nome']) ?>">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </td>
                            <?php endif; ?>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?= renderPagination($result['page'], $result['total_pages'], 'objetos', $filters) ?>
