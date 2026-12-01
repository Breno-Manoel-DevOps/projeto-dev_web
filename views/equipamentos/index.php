<div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-4">
    <div>
        <h2 class="h4 mb-1 fw-bold">Acervo de Equipamentos</h2>
        <p class="text-muted-space small mb-0">Telescópios, binóculos, câmeras, filtros e acessórios do clube e dos membros.</p>
    </div>
    <?php if (isAdmin()): ?>
        <a href="<?= e(url('equipamentos', ['action' => 'create'])) ?>" class="btn btn-space-primary">
            <i class="bi bi-plus-circle me-2"></i>Novo Equipamento
        </a>
    <?php endif; ?>
</div>

<div class="space-card mb-4">
    <div class="space-card-body">
        <form action="<?= e(BASE_URL . '/index.php') ?>" method="get" class="row g-3 align-items-end">
            <input type="hidden" name="page" value="equipamentos">

            <div class="col-12 col-md-5">
                <label for="busca" class="form-label">Buscar por nome, marca ou modelo</label>
                <input type="text" class="form-control" id="busca" name="busca" value="<?= e($filters['busca']) ?>" placeholder="Ex.: Celestron, Dobsoniano, ZWO...">
            </div>

            <div class="col-6 col-md-3">
                <label for="tipo" class="form-label">Tipo</label>
                <select class="form-select" id="tipo" name="tipo">
                    <option value="">Todos</option>
                    <?php foreach (enumOptions('equipamento_tipo') as $k => $label): ?>
                        <option value="<?= e($k) ?>" <?= $filters['tipo'] === $k ? 'selected' : '' ?>><?= e($label) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="col-6 col-md-2">
                <label for="status" class="form-label">Status</label>
                <select class="form-select" id="status" name="status">
                    <option value="">Todos</option>
                    <?php foreach (enumOptions('equipamento_status') as $k => $label): ?>
                        <option value="<?= e($k) ?>" <?= $filters['status'] === $k ? 'selected' : '' ?>><?= e($label) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="col-12 col-md-2 d-flex gap-2">
                <button type="submit" class="btn btn-space-primary flex-grow-1">
                    <i class="bi bi-search me-1"></i>Filtrar
                </button>
                <a href="<?= e(url('equipamentos')) ?>" class="btn btn-space-outline" title="Limpar filtros">
                    <i class="bi bi-eraser"></i>
                </a>
            </div>
        </form>
    </div>
</div>

<div class="space-card">
    <div class="space-card-header">
        <span class="small text-muted-space">
            Exibindo <strong class="text-white"><?= count($result['items']) ?></strong> de <strong class="text-white"><?= (int) $result['total'] ?></strong> equipamento(s)
        </span>
    </div>

    <div class="table-responsive">
        <table class="table table-space table-hover">
            <thead>
                <tr>
                    <th>Equipamento</th>
                    <th>Tipo</th>
                    <th>Marca / Modelo</th>
                    <th>Proprietário</th>
                    <th>Status</th>
                    <th>Aquisição</th>
                    <?php if (isAdmin()): ?>
                        <th class="text-end">Ações</th>
                    <?php endif; ?>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($result['items'])): ?>
                    <tr>
                        <td colspan="<?= isAdmin() ? 7 : 6 ?>" class="text-center py-5 text-muted-space">
                            <i class="bi bi-binoculars fs-1 d-block mb-2"></i>
                            Nenhum equipamento encontrado.
                        </td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($result['items'] as $eq): ?>
                        <tr>
                            <td>
                                <div class="fw-semibold"><?= e($eq['nome']) ?></div>
                                <?php if (!empty($eq['observacoes'])): ?>
                                    <div class="small text-muted-space"><?= e(truncateText($eq['observacoes'], 55)) ?></div>
                                <?php endif; ?>
                            </td>
                            <td><?= renderBadge('equipamento_tipo', $eq['tipo']) ?></td>
                            <td>
                                <div><?= e($eq['marca']) ?></div>
                                <div class="small text-muted-space"><?= e($eq['modelo']) ?></div>
                            </td>
                            <td>
                                <?php if ($eq['dono'] === 'clube'): ?>
                                    <span class="badge badge-space badge-space-purple"><i class="bi bi-stars me-1"></i>Clube Orionis</span>
                                <?php else: ?>
                                    <span class="text-white small"><i class="bi bi-person me-1 text-info"></i><?= e($eq['dono_nome']) ?></span>
                                <?php endif; ?>
                            </td>
                            <td><?= renderBadge('equipamento_status', $eq['status']) ?></td>
                            <td class="text-nowrap"><?= e(formatDate($eq['data_aquisicao'])) ?></td>
                            <?php if (isAdmin()): ?>
                                <td class="text-end text-nowrap">
                                    <a href="<?= e(url('equipamentos', ['action' => 'edit', 'id' => $eq['id']])) ?>" class="btn btn-sm btn-space-outline btn-icon-action" title="Editar">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                    <button type="button"
                                            class="btn btn-sm btn-space-outline btn-icon-action text-danger"
                                            title="Excluir"
                                            data-delete-url="<?= e(url('equipamentos', ['action' => 'delete', 'id' => $eq['id']])) ?>"
                                            data-delete-name="<?= e($eq['nome']) ?>">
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

<?= renderPagination($result['page'], $result['total_pages'], 'equipamentos', $filters) ?>
