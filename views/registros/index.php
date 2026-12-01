<div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-4">
    <div>
        <h2 class="h4 mb-1 fw-bold">Registros de Observação</h2>
        <p class="text-muted-space small mb-0">Diário científico de campo com filtros avançados por objeto, período, local, equipamento e céu.</p>
    </div>
    <div class="d-flex gap-2">
        <a href="<?= e(url('relatorios')) ?>" class="btn btn-space-outline">
            <i class="bi bi-file-earmark-pdf text-danger me-1"></i>Exportar PDF
        </a>
        <a href="<?= e(url('registros', ['action' => 'create'])) ?>" class="btn btn-space-primary">
            <i class="bi bi-plus-circle me-2"></i>Novo Registro
        </a>
    </div>
</div>

<!-- Busca Avançada de Registros -->
<div class="space-card mb-4">
    <div class="space-card-header">
        <span class="fw-semibold small"><i class="bi bi-funnel-fill text-star me-2"></i>Busca Avançada</span>
    </div>
    <div class="space-card-body">
        <form action="<?= e(BASE_URL . '/index.php') ?>" method="get" class="row g-3 align-items-end needs-validation" novalidate>
            <input type="hidden" name="page" value="registros">

            <div class="col-12 col-md-4">
                <label for="busca" class="form-label">Palavra-chave</label>
                <input type="text" class="form-control" id="busca" name="busca" value="<?= e($filters['busca']) ?>" placeholder="Objeto, membro, evento ou anotações...">
            </div>

            <div class="col-6 col-md-2">
                <label for="tipo_objeto" class="form-label">Tipo de Objeto</label>
                <select class="form-select" id="tipo_objeto" name="tipo_objeto">
                    <option value="">Todos</option>
                    <?php foreach (enumOptions('objeto_tipo') as $k => $label): ?>
                        <option value="<?= e($k) ?>" <?= $filters['tipo_objeto'] === $k ? 'selected' : '' ?>><?= e($label) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="col-6 col-md-3">
                <label for="data_inicio" class="form-label">Período — Início</label>
                <input type="date" class="form-control" id="data_inicio" name="data_inicio" value="<?= e($filters['data_inicio']) ?>">
            </div>

            <div class="col-6 col-md-3">
                <label for="data_fim" class="form-label">Período — Fim</label>
                <input type="date" class="form-control" id="data_fim" name="data_fim" value="<?= e($filters['data_fim']) ?>">
            </div>

            <div class="col-6 col-md-4">
                <label for="local_id" class="form-label">Local de Observação</label>
                <select class="form-select" id="local_id" name="local_id">
                    <option value="">Todos os locais</option>
                    <?php foreach ($locais as $loc): ?>
                        <option value="<?= (int) $loc['id'] ?>" <?= (string) $filters['local_id'] === (string) $loc['id'] ? 'selected' : '' ?>>
                            <?= e($loc['nome']) ?> (<?= e($loc['cidade']) ?>/<?= e($loc['estado']) ?>)
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="col-6 col-md-3">
                <label for="equipamento_id" class="form-label">Equipamento Utilizado</label>
                <select class="form-select" id="equipamento_id" name="equipamento_id">
                    <option value="">Todos os equipamentos</option>
                    <?php foreach ($equipamentos as $eq): ?>
                        <option value="<?= (int) $eq['id'] ?>" <?= (string) $filters['equipamento_id'] === (string) $eq['id'] ? 'selected' : '' ?>>
                            <?= e($eq['nome']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="col-6 col-md-2">
                <label for="condicoes_ceu" class="form-label">Condições do Céu</label>
                <select class="form-select" id="condicoes_ceu" name="condicoes_ceu">
                    <option value="">Todas</option>
                    <?php foreach (enumOptions('condicoes_ceu') as $k => $label): ?>
                        <option value="<?= e($k) ?>" <?= $filters['condicoes_ceu'] === $k ? 'selected' : '' ?>><?= e($label) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="col-6 col-md-3 d-flex gap-2">
                <button type="submit" class="btn btn-space-primary flex-grow-1">
                    <i class="bi bi-search me-1"></i>Buscar
                </button>
                <a href="<?= e(url('registros')) ?>" class="btn btn-space-outline">
                    <i class="bi bi-eraser me-1"></i>Limpar Filtros
                </a>
            </div>
        </form>
    </div>
</div>

<div class="space-card">
    <div class="space-card-header">
        <span class="small text-muted-space">
            Exibindo <strong class="text-white"><?= count($result['items']) ?></strong> de <strong class="text-white"><?= (int) $result['total'] ?></strong> registro(s)
        </span>
    </div>

    <div class="table-responsive">
        <table class="table table-space table-hover">
            <thead>
                <tr>
                    <th>Data / Hora</th>
                    <th>Objeto Celeste</th>
                    <th>Evento / Local</th>
                    <th>Observador / Equipamento</th>
                    <th>Céu</th>
                    <th>Anotações</th>
                    <th>Foto</th>
                    <th class="text-end">Ações</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($result['items'])): ?>
                    <tr>
                        <td colspan="8" class="text-center py-5 text-muted-space">
                            <i class="bi bi-journal-x fs-1 d-block mb-2"></i>
                            Nenhum registro de observação encontrado com os filtros selecionados.
                        </td>
                    </tr>
                <?php else: ?>
                    <?php $user = currentUser(); ?>
                    <?php foreach ($result['items'] as $reg): ?>
                        <?php $canManage = isAdmin() || (int) $reg['membro_id'] === (int) ($user['membro_id'] ?? 0); ?>
                        <tr>
                            <td class="text-nowrap">
                                <div class="fw-semibold"><?= e(formatDate($reg['data_registro'])) ?></div>
                                <div class="small text-muted-space"><?= e(formatDateTime($reg['data_registro'], 'H:i')) ?></div>
                            </td>
                            <td>
                                <div class="fw-semibold"><?= e($reg['objeto_nome']) ?></div>
                                <div class="mt-1 d-flex align-items-center gap-1 flex-wrap">
                                    <?= renderBadge('objeto_tipo', $reg['objeto_tipo']) ?>
                                    <?php if (!empty($reg['objeto_constelacao'])): ?>
                                        <span class="small text-muted-space"><?= e($reg['objeto_constelacao']) ?></span>
                                    <?php endif; ?>
                                </div>
                            </td>
                            <td>
                                <div class="small fw-semibold"><?= e(truncateText($reg['evento_titulo'], 35)) ?></div>
                                <div class="small text-muted-space"><i class="bi bi-geo-alt me-1"></i><?= e($reg['local_nome']) ?></div>
                            </td>
                            <td>
                                <div class="small fw-semibold"><?= e($reg['membro_nome']) ?></div>
                                <div class="small text-muted-space"><i class="bi bi-binoculars me-1"></i><?= e($reg['equipamento_nome']) ?></div>
                            </td>
                            <td><?= renderBadge('condicoes_ceu', $reg['condicoes_ceu']) ?></td>
                            <td style="min-width: 220px;">
                                <span class="small text-muted-space"><?= e(truncateText($reg['anotacoes'], 85)) ?></span>
                            </td>
                            <td>
                                <?php if (!empty($reg['imagem'])): ?>
                                    <img src="<?= e(asset('uploads/registros/' . $reg['imagem'])) ?>"
                                         alt="Registro de <?= e($reg['objeto_nome']) ?>"
                                         class="thumb-registro"
                                         data-preview-image="<?= e(asset('uploads/registros/' . $reg['imagem'])) ?>"
                                         data-preview-title="<?= e($reg['objeto_nome'] . ' — ' . formatDate($reg['data_registro'])) ?>">
                                <?php else: ?>
                                    <span class="text-muted-space small">—</span>
                                <?php endif; ?>
                            </td>
                            <td class="text-end text-nowrap">
                                <?php if ($canManage): ?>
                                    <a href="<?= e(url('registros', ['action' => 'edit', 'id' => $reg['id']])) ?>" class="btn btn-sm btn-space-outline btn-icon-action" title="Editar">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                    <button type="button"
                                            class="btn btn-sm btn-space-outline btn-icon-action text-danger"
                                            title="Excluir"
                                            data-delete-url="<?= e(url('registros', ['action' => 'delete', 'id' => $reg['id']])) ?>"
                                            data-delete-name="<?= e('Registro de ' . $reg['objeto_nome']) ?>">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                <?php else: ?>
                                    <span class="small text-muted-space" title="Somente leitura"><i class="bi bi-lock"></i></span>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?= renderPagination($result['page'], $result['total_pages'], 'registros', $filters) ?>
