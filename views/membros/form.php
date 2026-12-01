<div class="d-flex align-items-center justify-content-between mb-4">
    <div>
        <h2 class="h4 mb-1 fw-bold"><?= $isEdit ? 'Editar Membro' : 'Cadastrar Novo Membro' ?></h2>
        <p class="text-muted-space small mb-0">Preencha os dados de acesso e perfil astronômico do associado.</p>
    </div>
    <a href="<?= e(url('membros')) ?>" class="btn btn-space-outline">
        <i class="bi bi-arrow-left me-1"></i>Voltar
    </a>
</div>

<?php require ROOT_PATH . '/views/partials/form_errors.php'; ?>

<div class="space-card">
    <div class="space-card-body">
        <form action="<?= e(url('membros', $isEdit ? ['action' => 'edit', 'id' => $form['id']] : ['action' => 'create'])) ?>"
              method="post"
              enctype="multipart/form-data"
              class="needs-validation"
              novalidate>
            <?= csrfField() ?>

            <div class="row g-3">
                <div class="col-12 col-md-6">
                    <label for="nome" class="form-label">Nome Completo *</label>
                    <input type="text" class="form-control" id="nome" name="nome" value="<?= e($form['nome']) ?>" required minlength="3">
                    <div class="invalid-feedback">Informe o nome completo (mínimo 3 caracteres).</div>
                </div>

                <div class="col-12 col-md-6">
                    <label for="email" class="form-label">E-mail *</label>
                    <input type="email" class="form-control" id="email" name="email" value="<?= e($form['email']) ?>" required>
                    <div class="invalid-feedback">Informe um e-mail válido.</div>
                </div>

                <div class="col-12 col-md-4">
                    <label for="senha" class="form-label">
                        <?= $isEdit ? 'Nova Senha (deixe em branco para manter)' : 'Senha Inicial *' ?>
                    </label>
                    <input type="password" class="form-control" id="senha" name="senha" <?= $isEdit ? '' : 'required' ?> minlength="6" placeholder="Mínimo 6 caracteres">
                    <div class="invalid-feedback">A senha deve ter no mínimo 6 caracteres.</div>
                </div>

                <div class="col-12 col-md-4">
                    <label for="telefone" class="form-label">Telefone / WhatsApp</label>
                    <input type="text" class="form-control" id="telefone" name="telefone" value="<?= e($form['telefone']) ?>" placeholder="(11) 99999-9999">
                </div>

                <div class="col-12 col-md-4">
                    <label for="data_entrada" class="form-label">Data de Entrada *</label>
                    <input type="date" class="form-control" id="data_entrada" name="data_entrada" value="<?= e($form['data_entrada']) ?>" required>
                    <div class="invalid-feedback">Informe a data de entrada no clube.</div>
                </div>

                <div class="col-12 col-md-4">
                    <label for="nivel_experiencia" class="form-label">Nível de Experiência *</label>
                    <select class="form-select" id="nivel_experiencia" name="nivel_experiencia" required>
                        <?php foreach (enumOptions('nivel_experiencia') as $k => $label): ?>
                            <option value="<?= e($k) ?>" <?= $form['nivel_experiencia'] === $k ? 'selected' : '' ?>><?= e($label) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="col-12 col-md-4">
                    <label for="nivel" class="form-label">Nível de Acesso *</label>
                    <select class="form-select" id="nivel" name="nivel" required>
                        <?php foreach (enumOptions('nivel') as $k => $label): ?>
                            <option value="<?= e($k) ?>" <?= $form['nivel'] === $k ? 'selected' : '' ?>><?= e($label) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="col-12 col-md-4">
                    <label for="status" class="form-label">Status *</label>
                    <select class="form-select" id="status" name="status" required>
                        <?php foreach (enumOptions('status_usuario') as $k => $label): ?>
                            <option value="<?= e($k) ?>" <?= $form['status'] === $k ? 'selected' : '' ?>><?= e($label) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="col-12 col-md-8">
                    <label for="observacoes" class="form-label">Observações / Especialidade</label>
                    <textarea class="form-control" id="observacoes" name="observacoes" rows="3" placeholder="Interesses em astrofotografia, instrumentos próprios, etc."><?= e($form['observacoes']) ?></textarea>
                </div>

                <div class="col-12 col-md-4">
                    <label for="foto" class="form-label">Foto do Membro (Opcional, até 5 MB)</label>
                    <input type="file" class="form-control" id="foto" name="foto" accept="image/jpeg,image/png,image/webp" data-preview-target="previewFotoMembro">
                    <div class="mt-2">
                        <?php $hasPhoto = !empty($form['foto']); ?>
                        <img id="previewFotoMembro"
                             src="<?= $hasPhoto ? e(asset('uploads/membros/' . $form['foto'])) : '' ?>"
                             alt="Prévia da foto"
                             class="rounded-3 border border-secondary-subtle <?= $hasPhoto ? '' : 'd-none' ?>"
                             style="width: 76px; height: 76px; object-fit: cover;">
                    </div>
                </div>
            </div>

            <div class="divider-space mt-4 pt-3 d-flex justify-content-end gap-2">
                <a href="<?= e(url('membros')) ?>" class="btn btn-space-outline">Cancelar</a>
                <button type="submit" class="btn btn-space-primary">
                    <i class="bi bi-check-lg me-1"></i><?= $isEdit ? 'Salvar Alterações' : 'Cadastrar Membro' ?>
                </button>
            </div>
        </form>
    </div>
</div>
