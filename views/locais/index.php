<div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-4">
    <div>
        <h2 class="h4 mb-1 fw-bold">Locais de Observação</h2>
        <p class="text-muted-space small mb-0">Mapeamento de sítios astronômicos, coordenadas geográficas e qualidade do céu.</p>
    </div>
    <?php if (isAdmin()): ?>
        <a href="<?= e(url('locais', ['action' => 'create'])) ?>" class="btn btn-space-primary">
            <i class="bi bi-geo-alt me-2"></i>Novo Local
        </a>
    <?php endif; ?>
</div>

<div class="space-card mb-4">
    <div class="space-card-body">
        <form action="<?= e(BASE_URL . '/index.php') ?>" method="get" class="row g-3 align-items-end">
            <input type="hidden" name="page" value="locais">

            <div class="col-12 col-md-5">
                <label for="busca" class="form-label">Buscar por nome, cidade ou estado</label>
                <input type="text" class="form-control" id="busca" name="busca" value="<?= e($filters['busca']) ?>" placeholder="Ex.: Mantiqueira, Campinas, MG...">
            </div>

            <div class="col-6 col-md-3">
                <label for="qualidade_ceu" class="form-label">Qualidade do Céu</label>
                <select class="form-select" id="qualidade_ceu" name="qualidade_ceu">
                    <option value="">Todas</option>
                    <?php foreach (enumOptions('qualidade_ceu') as $k => $label): ?>
                        <option value="<?= e($k) ?>" <?= $filters['qualidade_ceu'] === $k ? 'selected' : '' ?>><?= e($label) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="col-6 col-md-2">
                <label for="ativo" class="form-label">Situação</label>
                <select class="form-select" id="ativo" name="ativo">
                    <option value="">Todas</option>
                    <option value="1" <?= $filters['ativo'] === '1' ? 'selected' : '' ?>>Ativos</option>
                    <option value="0" <?= $filters['ativo'] === '0' ? 'selected' : '' ?>>Inativos</option>
                </select>
            </div>

            <div class="col-12 col-md-2 d-flex gap-2">
                <button type="submit" class="btn btn-space-primary flex-grow-1">
                    <i class="bi bi-search me-1"></i>Filtrar
                </button>
                <a href="<?= e(url('locais')) ?>" class="btn btn-space-outline" title="Limpar filtros">
                    <i class="bi bi-eraser"></i>
                </a>
            </div>
        </form>
    </div>
</div>

<div class="space-card">
    <div class="space-card-header">
        <span class="small text-muted-space">
            Exibindo <strong class="text-white"><?= count($result['items']) ?></strong> de <strong class="text-white"><?= (int) $result['total'] ?></strong> local(is)
        </span>
    </div>

    <div class="table-responsive">
        <table class="table table-space table-hover">
            <thead>
                <tr>
                    <th>Local</th>
                    <th>Cidade / UF</th>
                    <th>Qualidade do Céu</th>
                    <th>Coordenadas</th>
                    <th>Situação</th>
                    <th>Eventos</th>
                    <?php if (isAdmin()): ?>
                        <th class="text-end">Ações</th>
                    <?php endif; ?>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($result['items'])): ?>
                    <tr>
                        <td colspan="<?= isAdmin() ? 7 : 6 ?>" class="text-center py-5 text-muted-space">
                            <i class="bi bi-geo-alt fs-1 d-block mb-2"></i>
                            Nenhum local de observação encontrado.
                        </td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($result['items'] as $loc): ?>
                        <tr>
                            <td>
                                <div class="fw-semibold"><?= e($loc['nome']) ?></div>
                                <?php if (!empty($loc['descricao'])): ?>
                                    <div class="small text-muted-space"><?= e(truncateText($loc['descricao'], 60)) ?></div>
                                <?php endif; ?>
                            </td>
                            <td class="text-nowrap"><?= e($loc['cidade']) ?> / <?= e($loc['estado']) ?></td>
                            <td><?= renderBadge('qualidade_ceu', $loc['qualidade_ceu']) ?></td>
                            <td class="small text-muted-space text-nowrap">
                                <?php if ($loc['latitude'] !== null && $loc['longitude'] !== null): ?>
                                    <code><?= e($loc['latitude']) ?>, <?= e($loc['longitude']) ?></code>
                                <?php else: ?>
                                    —
                                <?php endif; ?>
                            </td>
                            <td><?= renderBadge('ativo_bool', (string) $loc['ativo']) ?></td>
                            <td>
                                <span class="badge badge-space badge-space-muted"><?= (int) $loc['total_eventos'] ?></span>
                            </td>
                            <?php if (isAdmin()): ?>
                                <td class="text-end text-nowrap">
                                    <a href="<?= e(url('locais', ['action' => 'edit', 'id' => $loc['id']])) ?>" class="btn btn-sm btn-space-outline btn-icon-action" title="Editar">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                    <button type="button"
                                            class="btn btn-sm btn-space-outline btn-icon-action text-danger"
                                            title="Excluir"
                                            data-delete-url="<?= e(url('locais', ['action' => 'delete', 'id' => $loc['id']])) ?>"
                                            data-delete-name="<?= e($loc['nome']) ?>">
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

<?= renderPagination($result['page'], $result['total_pages'], 'locais', $filters) ?>
