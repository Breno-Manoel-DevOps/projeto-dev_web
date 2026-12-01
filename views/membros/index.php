<div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-4">
    <div>
        <h2 class="h4 mb-1 fw-bold">Diretório de Membros</h2>
        <p class="text-muted-space small mb-0">Controle de associados, níveis de acesso e experiência astronômica.</p>
    </div>
    <?php if (isAdmin()): ?>
        <a href="<?= e(url('membros', ['action' => 'create'])) ?>" class="btn btn-space-primary">
            <i class="bi bi-person-plus me-2"></i>Novo Membro
        </a>
    <?php endif; ?>
</div>

<!-- Filtros -->
<div class="space-card mb-4">
    <div class="space-card-body">
        <form action="<?= e(BASE_URL . '/index.php') ?>" method="get" class="row g-3 align-items-end">
            <input type="hidden" name="page" value="membros">

            <div class="col-12 col-md-4">
                <label for="busca" class="form-label">Buscar por nome, e-mail ou telefone</label>
                <input type="text" class="form-control" id="busca" name="busca" value="<?= e($filters['busca']) ?>" placeholder="Ex.: Marina ou marina@...">
            </div>

            <div class="col-6 col-md-2">
                <label for="nivel_experiencia" class="form-label">Experiência</label>
                <select class="form-select" id="nivel_experiencia" name="nivel_experiencia">
                    <option value="">Todas</option>
                    <?php foreach (enumOptions('nivel_experiencia') as $k => $label): ?>
                        <option value="<?= e($k) ?>" <?= $filters['nivel_experiencia'] === $k ? 'selected' : '' ?>><?= e($label) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="col-6 col-md-2">
                <label for="nivel" class="form-label">Acesso</label>
                <select class="form-select" id="nivel" name="nivel">
                    <option value="">Todos</option>
                    <?php foreach (enumOptions('nivel') as $k => $label): ?>
                        <option value="<?= e($k) ?>" <?= $filters['nivel'] === $k ? 'selected' : '' ?>><?= e($label) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="col-6 col-md-2">
                <label for="status" class="form-label">Status</label>
                <select class="form-select" id="status" name="status">
                    <option value="">Todos</option>
                    <?php foreach (enumOptions('status_usuario') as $k => $label): ?>
                        <option value="<?= e($k) ?>" <?= $filters['status'] === $k ? 'selected' : '' ?>><?= e($label) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="col-6 col-md-2 d-flex gap-2">
                <button type="submit" class="btn btn-space-primary flex-grow-1">
                    <i class="bi bi-search me-1"></i>Filtrar
                </button>
                <a href="<?= e(url('membros')) ?>" class="btn btn-space-outline" title="Limpar filtros">
                    <i class="bi bi-eraser"></i>
                </a>
            </div>
        </form>
    </div>
</div>

<!-- Listagem -->
<div class="space-card">
    <div class="space-card-header">
        <span class="small text-muted-space">
            Exibindo <strong class="text-white"><?= count($result['items']) ?></strong> de <strong class="text-white"><?= (int) $result['total'] ?></strong> membro(s)
        </span>
    </div>

    <div class="table-responsive">
        <table class="table table-space table-hover">
            <thead>
                <tr>
                    <th>Membro</th>
                    <th>Telefone</th>
                    <th>Experiência</th>
                    <th>Nível / Status</th>
                    <th>Entrada</th>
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
                            <i class="bi bi-people fs-1 d-block mb-2"></i>
                            Nenhum membro encontrado com os critérios informados.
                        </td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($result['items'] as $m): ?>
                        <?php $inicial = mb_strtoupper(mb_substr($m['nome'], 0, 1)); ?>
                        <tr>
                            <td>
                                <div class="d-flex align-items-center gap-3">
                                    <?php if (!empty($m['foto'])): ?>
                                        <img src="<?= e(asset('uploads/membros/' . $m['foto'])) ?>" alt="<?= e($m['nome']) ?>" class="avatar-circle">
                                    <?php else: ?>
                                        <span class="avatar-fallback"><?= e($inicial) ?></span>
                                    <?php endif; ?>
                                    <div>
                                        <div class="fw-semibold"><?= e($m['nome']) ?></div>
                                        <div class="small text-muted-space"><?= e($m['email']) ?></div>
                                    </div>
                                </div>
                            </td>
                            <td class="text-nowrap"><?= e($m['telefone'] ?: '—') ?></td>
                            <td><?= renderBadge('nivel_experiencia', $m['nivel_experiencia']) ?></td>
                            <td>
                                <div class="d-flex flex-wrap gap-1">
                                    <?= renderBadge('nivel', $m['nivel']) ?>
                                    <?= renderBadge('status_usuario', $m['status']) ?>
                                </div>
                            </td>
                            <td class="text-nowrap"><?= e(formatDate($m['data_entrada'])) ?></td>
                            <td>
                                <span class="badge badge-space badge-space-muted">
                                    <i class="bi bi-journal-text me-1"></i><?= (int) $m['total_registros'] ?>
                                </span>
                            </td>
                            <?php if (isAdmin()): ?>
                                <td class="text-end text-nowrap">
                                    <a href="<?= e(url('membros', ['action' => 'edit', 'id' => $m['id']])) ?>" class="btn btn-sm btn-space-outline btn-icon-action" title="Editar">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                    <?php if ((int) $m['usuario_id'] !== currentUser()['id']): ?>
                                        <button type="button"
                                                class="btn btn-sm btn-space-outline btn-icon-action text-danger"
                                                title="Excluir"
                                                data-delete-url="<?= e(url('membros', ['action' => 'delete', 'id' => $m['id']])) ?>"
                                                data-delete-name="<?= e($m['nome']) ?>">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    <?php endif; ?>
                                </td>
                            <?php endif; ?>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?= renderPagination($result['page'], $result['total_pages'], 'membros', $filters) ?>
