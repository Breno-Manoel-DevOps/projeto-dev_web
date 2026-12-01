<div class="d-flex align-items-center justify-content-between mb-4">
    <div>
        <h2 class="h4 mb-1 fw-bold"><?= $isEdit ? 'Editar Equipamento' : 'Novo Equipamento' ?></h2>
        <p class="text-muted-space small mb-0">Informe as especificações técnicas e disponibilidade do instrumento.</p>
    </div>
    <a href="<?= e(url('equipamentos')) ?>" class="btn btn-space-outline">
        <i class="bi bi-arrow-left me-1"></i>Voltar
    </a>
</div>

<?php require ROOT_PATH . '/views/partials/form_errors.php'; ?>

<div class="space-card">
    <div class="space-card-body">
        <form action="<?= e(url('equipamentos', $isEdit ? ['action' => 'edit', 'id' => $form['id']] : ['action' => 'create'])) ?>"
              method="post"
              class="needs-validation"
              novalidate>
            <?= csrfField() ?>

            <div class="row g-3">
                <div class="col-12 col-md-6">
                    <label for="nome" class="form-label">Nome de Identificação *</label>
                    <input type="text" class="form-control" id="nome" name="nome" value="<?= e($form['nome']) ?>" required minlength="2" placeholder="Ex.: Dobsoniano 200mm">
                    <div class="invalid-feedback">Informe o nome do equipamento.</div>
                </div>

                <div class="col-12 col-md-3">
                    <label for="tipo" class="form-label">Tipo *</label>
                    <select class="form-select" id="tipo" name="tipo" required>
                        <?php foreach (enumOptions('equipamento_tipo') as $k => $label): ?>
                            <option value="<?= e($k) ?>" <?= $form['tipo'] === $k ? 'selected' : '' ?>><?= e($label) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="col-12 col-md-3">
                    <label for="status" class="form-label">Status *</label>
                    <select class="form-select" id="status" name="status" required>
                        <?php foreach (enumOptions('equipamento_status') as $k => $label): ?>
                            <option value="<?= e($k) ?>" <?= $form['status'] === $k ? 'selected' : '' ?>><?= e($label) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="col-12 col-md-4">
                    <label for="marca" class="form-label">Marca *</label>
                    <input type="text" class="form-control" id="marca" name="marca" value="<?= e($form['marca']) ?>" required minlength="2" placeholder="Ex.: Sky-Watcher">
                    <div class="invalid-feedback">Informe a marca.</div>
                </div>

                <div class="col-12 col-md-4">
                    <label for="modelo" class="form-label">Modelo *</label>
                    <input type="text" class="form-control" id="modelo" name="modelo" value="<?= e($form['modelo']) ?>" required placeholder="Ex.: Classic 200P">
                    <div class="invalid-feedback">Informe o modelo.</div>
                </div>

                <div class="col-12 col-md-4">
                    <label for="dono" class="form-label">Proprietário *</label>
                    <select class="form-select" id="dono" name="dono" required>
                        <option value="clube" <?= (string) $form['dono'] === 'clube' ? 'selected' : '' ?>>Clube Orionis (Patrimônio Coletivo)</option>
                        <?php foreach ($membros as $m): ?>
                            <option value="<?= (int) $m['id'] ?>" <?= (string) $form['dono'] === (string) $m['id'] ? 'selected' : '' ?>>
                                Membro: <?= e($m['nome']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="col-12 col-md-4">
                    <label for="data_aquisicao" class="form-label">Data de Aquisição</label>
                    <input type="date" class="form-control" id="data_aquisicao" name="data_aquisicao" value="<?= e($form['data_aquisicao']) ?>">
                </div>

                <div class="col-12 col-md-8">
                    <label for="observacoes" class="form-label">Observações Técnicas</label>
                    <textarea class="form-control" id="observacoes" name="observacoes" rows="3" placeholder="Abertura, distância focal, acessórios inclusos, histórico de manutenção..."><?= e($form['observacoes']) ?></textarea>
                </div>
            </div>

            <div class="divider-space mt-4 pt-3 d-flex justify-content-end gap-2">
                <a href="<?= e(url('equipamentos')) ?>" class="btn btn-space-outline">Cancelar</a>
                <button type="submit" class="btn btn-space-primary">
                    <i class="bi bi-check-lg me-1"></i><?= $isEdit ? 'Salvar Alterações' : 'Cadastrar Equipamento' ?>
                </button>
            </div>
        </form>
    </div>
</div>
