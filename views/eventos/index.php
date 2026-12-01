<div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-4">
    <div>
        <h2 class="h4 mb-1 fw-bold">Eventos de Observação</h2>
        <p class="text-muted-space small mb-0">Agenda de sessões noturnas, expedições de céu profundo e eventos públicos.</p>
    </div>
    <?php if (isAdmin()): ?>
        <a href="<?= e(url('eventos', ['action' => 'create'])) ?>" class="btn btn-space-primary">
            <i class="bi bi-calendar-plus me-2"></i>Novo Evento
        </a>
    <?php endif; ?>
</div>

<!-- Busca Avançada de Eventos -->
<div class="space-card mb-4">
    <div class="space-card-header">
        <span class="fw-semibold small"><i class="bi bi-sliders me-2 text-info"></i>Busca Avançada de Eventos</span>
    </div>
    <div class="space-card-body">
        <form action="<?= e(BASE_URL . '/index.php') ?>" method="get" class="row g-3 align-items-end needs-validation" novalidate>
            <input type="hidden" name="page" value="eventos">

            <div class="col-12 col-md-4">
                <label for="busca" class="form-label">Palavra-chave</label>
                <input type="text" class="form-control" id="busca" name="busca" value="<?= e($filters['busca']) ?>" placeholder="Título ou descrição...">
            </div>

            <div class="col-6 col-md-2">
                <label for="tipo" class="form-label">Tipo de Evento</label>
                <select class="form-select" id="tipo" name="tipo">
                    <option value="">Todos</option>
                    <?php foreach (enumOptions('evento_tipo') as $k => $label): ?>
                        <option value="<?= e($k) ?>" <?= $filters['tipo'] === $k ? 'selected' : '' ?>><?= e($label) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="col-6 col-md-2">
                <label for="status" class="form-label">Status</label>
                <select class="form-select" id="status" name="status">
                    <option value="">Todos</option>
                    <?php foreach (enumOptions('evento_status') as $k => $label): ?>
                        <option value="<?= e($k) ?>" <?= $filters['status'] === $k ? 'selected' : '' ?>><?= e($label) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="col-12 col-md-4">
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
                <label for="qualidade_ceu" class="form-label">Qualidade do Céu do Local</label>
                <select class="form-select" id="qualidade_ceu" name="qualidade_ceu">
                    <option value="">Todas</option>
                    <?php foreach (enumOptions('qualidade_ceu') as $k => $label): ?>
                        <option value="<?= e($k) ?>" <?= $filters['qualidade_ceu'] === $k ? 'selected' : '' ?>><?= e($label) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="col-6 col-md-3">
                <label for="data_inicio" class="form-label">Data Início</label>
                <input type="date" class="form-control" id="data_inicio" name="data_inicio" value="<?= e($filters['data_inicio']) ?>">
            </div>

            <div class="col-6 col-md-3">
                <label for="data_fim" class="form-label">Data Fim</label>
                <input type="date" class="form-control" id="data_fim" name="data_fim" value="<?= e($filters['data_fim']) ?>">
            </div>

            <div class="col-6 col-md-3 d-flex gap-2">
                <button type="submit" class="btn btn-space-primary flex-grow-1">
                    <i class="bi bi-search me-1"></i>Buscar
                </button>
                <a href="<?= e(url('eventos')) ?>" class="btn btn-space-outline">
                    <i class="bi bi-eraser me-1"></i>Limpar Filtros
                </a>
            </div>
        </form>
    </div>
</div>

<div class="space-card">
    <div class="space-card-header">
        <span class="small text-muted-space">
            Exibindo <strong class="text-white"><?= count($result['items']) ?></strong> de <strong class="text-white"><?= (int) $result['total'] ?></strong> evento(s)
        </span>
    </div>

    <div class="table-responsive">
        <table class="table table-space table-hover">
            <thead>
                <tr>
                    <th>Evento</th>
                    <th>Data / Hora</th>
                    <th>Local</th>
                    <th>Tipo</th>
                    <th>Status</th>
                    <th>Registros</th>
                    <?php if (isAdmin()): ?>
                        <th class="text-end">Ações</th>
                    <?php endif; ?>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($result['items'])): ?>
                    <tr>
                        <td colspan="<?= isAdmin() ? 7 : 6 ?>" class="text-center py-5 text-muted-space">
                            <i class="bi bi-calendar-x fs-1 d-block mb-2"></i>
                            Nenhum evento encontrado com os filtros aplicados.
                        </td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($result['items'] as $ev): ?>
                        <tr>
                            <td>
                                <div class="fw-semibold"><?= e($ev['titulo']) ?></div>
                                <div class="small text-muted-space"><?= e(truncateText($ev['descricao'], 65)) ?></div>
                            </td>
                            <td class="text-nowrap">
                                <div class="fw-semibold"><?= e(formatDate($ev['data_evento'])) ?></div>
                                <div class="small text-muted-space"><i class="bi bi-clock me-1"></i><?= e(formatTime($ev['hora_inicio'])) ?></div>
                            </td>
                            <td>
                                <div><?= e($ev['local_nome']) ?></div>
                                <div class="small text-muted-space">
                                    <?= e($ev['local_cidade']) ?>/<?= e($ev['local_estado']) ?> · <?= e(enumLabel('qualidade_ceu', $ev['local_qualidade_ceu'])) ?>
                                </div>
                            </td>
                            <td><?= renderBadge('evento_tipo', $ev['tipo']) ?></td>
                            <td><?= renderBadge('evento_status', $ev['status']) ?></td>
                            <td>
                                <span class="badge badge-space badge-space-muted"><?= (int) $ev['total_registros'] ?></span>
                            </td>
                            <?php if (isAdmin()): ?>
                                <td class="text-end text-nowrap">
                                    <a href="<?= e(url('eventos', ['action' => 'edit', 'id' => $ev['id']])) ?>" class="btn btn-sm btn-space-outline btn-icon-action" title="Editar">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                    <button type="button"
                                            class="btn btn-sm btn-space-outline btn-icon-action text-danger"
                                            title="Excluir"
                                            data-delete-url="<?= e(url('eventos', ['action' => 'delete', 'id' => $ev['id']])) ?>"
                                            data-delete-name="<?= e($ev['titulo']) ?>">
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

<?= renderPagination($result['page'], $result['total_pages'], 'eventos', $filters) ?>
