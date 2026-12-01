<?php
$pdfUrl = url('relatorios', array_merge(['action' => 'gerarPdf'], array_filter($filters, static fn($v) => $v !== '')));
?>
<div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-4">
    <div>
        <h2 class="h4 mb-1 fw-bold">Diário de Observações (PDF)</h2>
        <p class="text-muted-space small mb-0">Configure o período ou membro desejado, visualize a prévia e exporte o documento oficial em PDF.</p>
    </div>
    <button type="button"
            id="btnGerarPdf"
            data-pdf-url="<?= e($pdfUrl) ?>"
            class="btn btn-space-primary px-4">
        <span class="pdf-btn-default">
            <i class="bi bi-file-earmark-pdf me-2"></i>Gerar Diário em PDF
        </span>
        <span class="pdf-btn-loading d-none">
            <span class="spinner-border spinner-border-sm me-2" role="status" aria-hidden="true"></span>
            Gerando PDF...
        </span>
    </button>
</div>

<!-- Filtros do Relatório -->
<div class="space-card mb-4">
    <div class="space-card-header">
        <span class="fw-semibold small"><i class="bi bi-sliders me-2 text-star"></i>Filtros do Relatório</span>
    </div>
    <div class="space-card-body">
        <form action="<?= e(BASE_URL . '/index.php') ?>" method="get" class="row g-3 align-items-end needs-validation" novalidate>
            <input type="hidden" name="page" value="relatorios">

            <div class="col-6 col-md-3">
                <label for="data_inicio" class="form-label">Data Inicial</label>
                <input type="date" class="form-control" id="data_inicio" name="data_inicio" value="<?= e($filters['data_inicio']) ?>">
            </div>

            <div class="col-6 col-md-3">
                <label for="data_fim" class="form-label">Data Final</label>
                <input type="date" class="form-control" id="data_fim" name="data_fim" value="<?= e($filters['data_fim']) ?>">
            </div>

            <div class="col-12 col-md-3">
                <label for="membro_id" class="form-label">Membro Observador</label>
                <select class="form-select" id="membro_id" name="membro_id">
                    <option value="">Todos os membros</option>
                    <?php foreach ($membros as $m): ?>
                        <option value="<?= (int) $m['id'] ?>" <?= (string) $filters['membro_id'] === (string) $m['id'] ? 'selected' : '' ?>>
                            <?= e($m['nome']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="col-12 col-md-3">
                <label for="condicoes_ceu" class="form-label">Condições do Céu</label>
                <select class="form-select" id="condicoes_ceu" name="condicoes_ceu">
                    <option value="">Todas</option>
                    <?php foreach (enumOptions('condicoes_ceu') as $k => $label): ?>
                        <option value="<?= e($k) ?>" <?= $filters['condicoes_ceu'] === $k ? 'selected' : '' ?>><?= e($label) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="col-12 d-flex justify-content-end gap-2">
                <a href="<?= e(url('relatorios')) ?>" class="btn btn-space-outline">
                    <i class="bi bi-eraser me-1"></i>Limpar Filtros
                </a>
                <button type="submit" class="btn btn-space-outline border-primary text-info">
                    <i class="bi bi-funnel me-1"></i>Atualizar Prévia
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Prévia dos Registros que irão para o PDF -->
<div class="space-card">
    <div class="space-card-header">
        <h3 class="h6 mb-0 fw-semibold">
            <i class="bi bi-eye me-2 text-info"></i>Prévia do Diário
        </h3>
        <span class="badge badge-space badge-space-blue">
            <?= count($previewRecords) ?> registro(s) selecionado(s)
        </span>
    </div>

    <div class="table-responsive">
        <table class="table table-space table-hover">
            <thead>
                <tr>
                    <th>Data / Hora</th>
                    <th>Objeto Celeste</th>
                    <th>Observador</th>
                    <th>Equipamento</th>
                    <th>Local / Evento</th>
                    <th>Condições do Céu</th>
                    <th>Anotações</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($previewRecords)): ?>
                    <tr>
                        <td colspan="7" class="text-center py-5 text-muted-space">
                            <i class="bi bi-journal-x fs-1 d-block mb-2"></i>
                            Nenhum registro encontrado para os filtros informados.
                        </td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($previewRecords as $reg): ?>
                        <tr>
                            <td class="text-nowrap"><?= e(formatDateTime($reg['data_registro'])) ?></td>
                            <td>
                                <div class="fw-semibold"><?= e($reg['objeto_nome']) ?></div>
                                <div class="small text-muted-space"><?= e(enumLabel('objeto_tipo', $reg['objeto_tipo'])) ?></div>
                            </td>
                            <td><?= e($reg['membro_nome']) ?></td>
                            <td><?= e($reg['equipamento_nome']) ?></td>
                            <td>
                                <div class="small fw-semibold"><?= e($reg['local_nome']) ?></div>
                                <div class="small text-muted-space"><?= e(truncateText($reg['evento_titulo'], 30)) ?></div>
                            </td>
                            <td><?= renderBadge('condicoes_ceu', $reg['condicoes_ceu']) ?></td>
                            <td class="small text-muted-space"><?= e(truncateText($reg['anotacoes'], 80)) ?></td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
