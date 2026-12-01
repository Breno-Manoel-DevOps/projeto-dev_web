<!-- Cards KPI principais -->
<div class="row g-3 mb-4">
    <div class="col-12 col-sm-6 col-xl-3">
        <div class="space-card space-card-hover kpi-card h-100">
            <div class="d-flex align-items-center justify-content-between">
                <div>
                    <div class="kpi-label">Membros Ativos</div>
                    <div class="kpi-value"><?= (int) $totalMembros ?></div>
                </div>
                <div class="kpi-icon kpi-icon-blue">
                    <i class="bi bi-people-fill"></i>
                </div>
            </div>
            <div class="mt-3 pt-2 border-top border-secondary-subtle small text-muted-space">
                <a href="<?= e(url('membros')) ?>" class="text-decoration-none text-info">Ver diretório <i class="bi bi-arrow-right"></i></a>
            </div>
        </div>
    </div>

    <div class="col-12 col-sm-6 col-xl-3">
        <div class="space-card space-card-hover kpi-card h-100">
            <div class="d-flex align-items-center justify-content-between">
                <div>
                    <div class="kpi-label">Próximos Eventos</div>
                    <div class="kpi-value"><?= (int) $proximosEventosCount ?></div>
                </div>
                <div class="kpi-icon kpi-icon-purple">
                    <i class="bi bi-calendar2-week-fill"></i>
                </div>
            </div>
            <div class="mt-3 pt-2 border-top border-secondary-subtle small text-muted-space">
                <a href="<?= e(url('eventos')) ?>" class="text-decoration-none text-info">Explorar agenda <i class="bi bi-arrow-right"></i></a>
            </div>
        </div>
    </div>

    <div class="col-12 col-sm-6 col-xl-3">
        <div class="space-card space-card-hover kpi-card h-100">
            <div class="d-flex align-items-center justify-content-between">
                <div>
                    <div class="kpi-label">Total de Registros</div>
                    <div class="kpi-value"><?= (int) $totalRegistros ?></div>
                </div>
                <div class="kpi-icon kpi-icon-amber">
                    <i class="bi bi-journal-bookmark-fill"></i>
                </div>
            </div>
            <div class="mt-3 pt-2 border-top border-secondary-subtle small text-muted-space">
                <a href="<?= e(url('registros')) ?>" class="text-decoration-none text-info">Abrir diário <i class="bi bi-arrow-right"></i></a>
            </div>
        </div>
    </div>

    <div class="col-12 col-sm-6 col-xl-3">
        <div class="space-card space-card-hover kpi-card h-100">
            <div class="d-flex align-items-center justify-content-between">
                <div>
                    <div class="kpi-label">Equipamentos Disponíveis</div>
                    <div class="kpi-value"><?= (int) $equipamentosDisponiveis ?></div>
                </div>
                <div class="kpi-icon kpi-icon-green">
                    <i class="bi bi-binoculars-fill"></i>
                </div>
            </div>
            <div class="mt-3 pt-2 border-top border-secondary-subtle small text-muted-space">
                <a href="<?= e(url('equipamentos')) ?>" class="text-decoration-none text-info">Conferir acervo <i class="bi bi-arrow-right"></i></a>
            </div>
        </div>
    </div>
</div>

<!-- Atalhos rápidos -->
<div class="space-card mb-4">
    <div class="space-card-body d-flex flex-wrap align-items-center justify-content-between gap-2 py-3">
        <div class="d-flex align-items-center gap-2">
            <i class="bi bi-lightning-charge-fill text-star fs-5"></i>
            <span class="fw-semibold">Ações Rápidas</span>
        </div>
        <div class="d-flex flex-wrap gap-2">
            <a href="<?= e(url('registros', ['action' => 'create'])) ?>" class="btn btn-sm btn-space-primary">
                <i class="bi bi-plus-circle me-1"></i>Novo Registro de Observação
            </a>
            <a href="<?= e(url('relatorios')) ?>" class="btn btn-sm btn-space-outline">
                <i class="bi bi-file-earmark-pdf text-danger me-1"></i>Gerar Diário em PDF
            </a>
            <?php if (isAdmin()): ?>
                <a href="<?= e(url('eventos', ['action' => 'create'])) ?>" class="btn btn-sm btn-space-outline">
                    <i class="bi bi-calendar-plus text-info me-1"></i>Agendar Evento
                </a>
            <?php endif; ?>
        </div>
    </div>
</div>

<div class="row g-4">
    <!-- Próximos Eventos -->
    <div class="col-12 col-lg-6">
        <div class="space-card h-100">
            <div class="space-card-header">
                <h2 class="h6 mb-0 fw-semibold">
                    <i class="bi bi-calendar-star text-star me-2"></i>Próximos Eventos Agendados
                </h2>
                <a href="<?= e(url('eventos')) ?>" class="btn btn-sm btn-space-outline">Ver todos</a>
            </div>
            <div class="space-card-body p-0">
                <?php if (empty($proximosEventos)): ?>
                    <div class="p-4 text-center text-muted-space">
                        <i class="bi bi-calendar-x fs-2 d-block mb-2"></i>
                        Nenhum evento agendado para os próximos dias.
                    </div>
                <?php else: ?>
                    <div class="table-responsive">
                        <table class="table table-space table-hover">
                            <thead>
                                <tr>
                                    <th>Evento</th>
                                    <th>Data</th>
                                    <th>Tipo</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($proximosEventos as $ev): ?>
                                    <tr>
                                        <td>
                                            <div class="fw-semibold"><?= e($ev['titulo']) ?></div>
                                            <div class="small text-muted-space">
                                                <i class="bi bi-geo-alt me-1"></i><?= e($ev['local_nome']) ?> (<?= e($ev['cidade']) ?>/<?= e($ev['estado']) ?>)
                                            </div>
                                        </td>
                                        <td class="text-nowrap">
                                            <div><?= e(formatDate($ev['data_evento'])) ?></div>
                                            <div class="small text-muted-space"><?= e(formatTime($ev['hora_inicio'])) ?></div>
                                        </td>
                                        <td><?= renderBadge('evento_tipo', $ev['tipo']) ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- Registros Recentes -->
    <div class="col-12 col-lg-6">
        <div class="space-card h-100">
            <div class="space-card-header">
                <h2 class="h6 mb-0 fw-semibold">
                    <i class="bi bi-stars text-info me-2"></i>Registros de Observação Recentes
                </h2>
                <a href="<?= e(url('registros')) ?>" class="btn btn-sm btn-space-outline">Ver todos</a>
            </div>
            <div class="space-card-body p-0">
                <?php if (empty($registrosRecentes)): ?>
                    <div class="p-4 text-center text-muted-space">
                        <i class="bi bi-journal-x fs-2 d-block mb-2"></i>
                        Nenhum registro de observação cadastrado ainda.
                    </div>
                <?php else: ?>
                    <div class="table-responsive">
                        <table class="table table-space table-hover">
                            <thead>
                                <tr>
                                    <th>Objeto Celeste</th>
                                    <th>Observador</th>
                                    <th>Céu</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($registrosRecentes as $reg): ?>
                                    <tr>
                                        <td>
                                            <div class="fw-semibold"><?= e($reg['objeto_nome']) ?></div>
                                            <div class="small text-muted-space">
                                                <?= e(formatDateTime($reg['data_registro'])) ?> · <?= e($reg['equipamento_nome']) ?>
                                            </div>
                                        </td>
                                        <td>
                                            <div><?= e($reg['membro_nome']) ?></div>
                                            <div class="small text-muted-space"><?= e(truncateText($reg['evento_titulo'], 32)) ?></div>
                                        </td>
                                        <td><?= renderBadge('condicoes_ceu', $reg['condicoes_ceu']) ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<!-- Estatísticas resumidas -->
<div class="row g-4 mt-0">
    <div class="col-12 col-md-6">
        <div class="space-card h-100">
            <div class="space-card-header">
                <h2 class="h6 mb-0 fw-semibold">
                    <i class="bi bi-cloud-moon text-info me-2"></i>Registros por Condição do Céu
                </h2>
            </div>
            <div class="space-card-body">
                <?php if (empty($skyStats)): ?>
                    <p class="text-muted-space mb-0">Sem dados estatísticos disponíveis.</p>
                <?php else: ?>
                    <?php foreach ($skyStats as $st): ?>
                        <?php $pct = $totalRegistros > 0 ? round(($st['total'] / $totalRegistros) * 100) : 0; ?>
                        <div class="mb-3">
                            <div class="d-flex justify-content-between align-items-center mb-1">
                                <?= renderBadge('condicoes_ceu', $st['condicoes_ceu']) ?>
                                <span class="small text-muted-space"><?= (int) $st['total'] ?> registro(s) (<?= $pct ?>%)</span>
                            </div>
                            <div class="progress" style="height: 7px; background-color: #0B0E17;">
                                <div class="progress-bar" style="width: <?= $pct ?>%; background: linear-gradient(90deg, #3B82F6, #8B5CF6);"></div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <div class="col-12 col-md-6">
        <div class="space-card h-100">
            <div class="space-card-header">
                <h2 class="h6 mb-0 fw-semibold">
                    <i class="bi bi-pie-chart text-star me-2"></i>Objetos Mais Observados por Tipo
                </h2>
            </div>
            <div class="space-card-body">
                <?php if (empty($objectStats)): ?>
                    <p class="text-muted-space mb-0">Sem dados estatísticos disponíveis.</p>
                <?php else: ?>
                    <?php foreach ($objectStats as $st): ?>
                        <?php $pct = $totalRegistros > 0 ? round(($st['total'] / $totalRegistros) * 100) : 0; ?>
                        <div class="mb-3">
                            <div class="d-flex justify-content-between align-items-center mb-1">
                                <?= renderBadge('objeto_tipo', $st['tipo']) ?>
                                <span class="small text-muted-space"><?= (int) $st['total'] ?> registro(s) (<?= $pct ?>%)</span>
                            </div>
                            <div class="progress" style="height: 7px; background-color: #0B0E17;">
                                <div class="progress-bar" style="width: <?= $pct ?>%; background: linear-gradient(90deg, #F59E0B, #8B5CF6);"></div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>
