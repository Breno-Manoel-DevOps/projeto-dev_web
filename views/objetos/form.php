<div class="d-flex align-items-center justify-content-between mb-4">
    <div>
        <h2 class="h4 mb-1 fw-bold"><?= $isEdit ? 'Editar Objeto Celeste' : 'Catalogar Objeto Celeste' ?></h2>
        <p class="text-muted-space small mb-0">Informe classificação astronômica, magnitude aparente e constelação.</p>
    </div>
    <a href="<?= e(url('objetos')) ?>" class="btn btn-space-outline">
        <i class="bi bi-arrow-left me-1"></i>Voltar
    </a>
</div>

<?php require ROOT_PATH . '/views/partials/form_errors.php'; ?>

<div class="space-card">
    <div class="space-card-body">
        <form action="<?= e(url('objetos', $isEdit ? ['action' => 'edit', 'id' => $form['id']] : ['action' => 'create'])) ?>"
              method="post"
              class="needs-validation"
              novalidate>
            <?= csrfField() ?>

            <div class="row g-3">
                <div class="col-12 col-md-6">
                    <label for="nome" class="form-label">Nome / Designação *</label>
                    <input type="text" class="form-control" id="nome" name="nome" value="<?= e($form['nome']) ?>" required minlength="2" placeholder="Ex.: Nebulosa de Órion (M42)">
                    <div class="invalid-feedback">Informe o nome do objeto celeste.</div>
                </div>

                <div class="col-12 col-md-6">
                    <label for="tipo" class="form-label">Tipo *</label>
                    <select class="form-select" id="tipo" name="tipo" required>
                        <?php foreach (enumOptions('objeto_tipo') as $k => $label): ?>
                            <option value="<?= e($k) ?>" <?= $form['tipo'] === $k ? 'selected' : '' ?>><?= e($label) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="col-12 col-md-6">
                    <label for="constelacao" class="form-label">Constelação</label>
                    <input type="text" class="form-control" id="constelacao" name="constelacao" value="<?= e($form['constelacao']) ?>" placeholder="Ex.: Órion, Sagitário, Touro">
                </div>

                <div class="col-12 col-md-6">
                    <label for="magnitude" class="form-label">Magnitude Aparente</label>
                    <input type="number" step="0.01" min="-30" max="30" class="form-control" id="magnitude" name="magnitude" value="<?= e($form['magnitude']) ?>" placeholder="Ex.: 4.00 ou -2.70">
                    <div class="invalid-feedback">Magnitude deve estar entre -30 e +30.</div>
                </div>

                <div class="col-12">
                    <label for="descricao" class="form-label">Descrição e Dicas de Observação</label>
                    <textarea class="form-control" id="descricao" name="descricao" rows="4" placeholder="Características físicas, distância em anos-luz, filtros recomendados..."><?= e($form['descricao']) ?></textarea>
                </div>
            </div>

            <div class="divider-space mt-4 pt-3 d-flex justify-content-end gap-2">
                <a href="<?= e(url('objetos')) ?>" class="btn btn-space-outline">Cancelar</a>
                <button type="submit" class="btn btn-space-primary">
                    <i class="bi bi-check-lg me-1"></i><?= $isEdit ? 'Salvar Alterações' : 'Cadastrar Objeto' ?>
                </button>
            </div>
        </form>
    </div>
</div>
