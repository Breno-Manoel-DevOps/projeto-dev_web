<div class="d-flex align-items-center justify-content-between mb-4">
    <div>
        <h2 class="h4 mb-1 fw-bold"><?= $isEdit ? 'Editar Local de Observação' : 'Novo Local de Observação' ?></h2>
        <p class="text-muted-space small mb-0">Cadastre coordenadas geográficas e condições de poluição luminosa (escala Bortle).</p>
    </div>
    <a href="<?= e(url('locais')) ?>" class="btn btn-space-outline">
        <i class="bi bi-arrow-left me-1"></i>Voltar
    </a>
</div>

<?php require ROOT_PATH . '/views/partials/form_errors.php'; ?>

<div class="space-card">
    <div class="space-card-body">
        <form action="<?= e(url('locais', $isEdit ? ['action' => 'edit', 'id' => $form['id']] : ['action' => 'create'])) ?>"
              method="post"
              class="needs-validation"
              novalidate>
            <?= csrfField() ?>

            <div class="row g-3">
                <div class="col-12 col-md-6">
                    <label for="nome" class="form-label">Nome do Local *</label>
                    <input type="text" class="form-control" id="nome" name="nome" value="<?= e($form['nome']) ?>" required minlength="3" placeholder="Ex.: Mirante da Serra">
                    <div class="invalid-feedback">Informe o nome do local.</div>
                </div>

                <div class="col-8 col-md-4">
                    <label for="cidade" class="form-label">Cidade *</label>
                    <input type="text" class="form-control" id="cidade" name="cidade" value="<?= e($form['cidade']) ?>" required minlength="2">
                    <div class="invalid-feedback">Informe a cidade.</div>
                </div>

                <div class="col-4 col-md-2">
                    <label for="estado" class="form-label">UF *</label>
                    <input type="text" class="form-control text-uppercase" id="estado" name="estado" value="<?= e($form['estado']) ?>" required maxlength="2" pattern="[A-Za-z]{2}" placeholder="SP">
                    <div class="invalid-feedback">UF com 2 letras.</div>
                </div>

                <div class="col-12 col-md-4">
                    <label for="qualidade_ceu" class="form-label">Qualidade do Céu *</label>
                    <select class="form-select" id="qualidade_ceu" name="qualidade_ceu" required>
                        <?php foreach (enumOptions('qualidade_ceu') as $k => $label): ?>
                            <option value="<?= e($k) ?>" <?= $form['qualidade_ceu'] === $k ? 'selected' : '' ?>><?= e($label) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="col-6 col-md-4">
                    <label for="latitude" class="form-label">Latitude</label>
                    <input type="number" step="0.0000001" min="-90" max="90" class="form-control" id="latitude" name="latitude" value="<?= e($form['latitude']) ?>" placeholder="-22.8154200">
                    <div class="invalid-feedback">Entre -90 e 90.</div>
                </div>

                <div class="col-6 col-md-4">
                    <label for="longitude" class="form-label">Longitude</label>
                    <input type="number" step="0.0000001" min="-180" max="180" class="form-control" id="longitude" name="longitude" value="<?= e($form['longitude']) ?>" placeholder="-46.9682100">
                    <div class="invalid-feedback">Entre -180 e 180.</div>
                </div>

                <div class="col-12">
                    <label for="descricao" class="form-label">Descrição e Infraestrutura</label>
                    <textarea class="form-control" id="descricao" name="descricao" rows="3" placeholder="Altitude, acesso rodoviário, energia elétrica, obstrução de horizonte..."><?= e($form['descricao']) ?></textarea>
                </div>

                <div class="col-12">
                    <div class="form-check form-switch">
                        <input class="form-check-input" type="checkbox" role="switch" id="ativo" name="ativo" value="1" <?= !empty($form['ativo']) ? 'checked' : '' ?>>
                        <label class="form-check-label text-white" for="ativo">Local ativo para novos eventos de observação</label>
                    </div>
                </div>
            </div>

            <div class="divider-space mt-4 pt-3 d-flex justify-content-end gap-2">
                <a href="<?= e(url('locais')) ?>" class="btn btn-space-outline">Cancelar</a>
                <button type="submit" class="btn btn-space-primary">
                    <i class="bi bi-check-lg me-1"></i><?= $isEdit ? 'Salvar Alterações' : 'Cadastrar Local' ?>
                </button>
            </div>
        </form>
    </div>
</div>
