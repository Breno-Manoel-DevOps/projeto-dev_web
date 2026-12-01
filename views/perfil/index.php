<div class="d-flex align-items-center justify-content-between mb-4">
    <div>
        <h2 class="h4 mb-1 fw-bold">Meu Perfil</h2>
        <p class="text-muted-space small mb-0">Atualize seus dados pessoais, foto de perfil e senha de acesso.</p>
    </div>
    <a href="<?= e(url('dashboard')) ?>" class="btn btn-space-outline">
        <i class="bi bi-arrow-left me-1"></i>Voltar ao Dashboard
    </a>
</div>

<?php require ROOT_PATH . '/views/partials/form_errors.php'; ?>

<div class="row g-4">
    <div class="col-12 col-lg-4">
        <div class="space-card text-center p-4">
            <?php if (!empty($form['foto'])): ?>
                <img src="<?= e(asset('uploads/membros/' . $form['foto'])) ?>"
                     alt="<?= e($form['nome']) ?>"
                     class="rounded-circle mx-auto mb-3 border border-2 border-primary"
                     style="width: 110px; height: 110px; object-fit: cover;">
            <?php else: ?>
                <div class="avatar-fallback mx-auto mb-3" style="width: 110px; height: 110px; font-size: 2.4rem;">
                    <?= e(mb_strtoupper(mb_substr($form['nome'], 0, 1))) ?>
                </div>
            <?php endif; ?>
            <h3 class="h5 fw-bold mb-1"><?= e($form['nome']) ?></h3>
            <p class="text-muted-space small mb-3"><?= e($form['email']) ?></p>
            <div class="d-flex justify-content-center gap-2 flex-wrap">
                <?= renderBadge('nivel', $form['nivel']) ?>
                <?= renderBadge('nivel_experiencia', $form['nivel_experiencia']) ?>
            </div>
            <div class="divider-space mt-3 pt-3 small text-muted-space">
                Membro desde <?= e(formatDate($form['data_entrada'])) ?>
            </div>
        </div>
    </div>

    <div class="col-12 col-lg-8">
        <div class="space-card">
            <div class="space-card-body">
                <form action="<?= e(url('perfil')) ?>" method="post" enctype="multipart/form-data" class="needs-validation" novalidate>
                    <?= csrfField() ?>

                    <div class="row g-3">
                        <div class="col-12 col-md-6">
                            <label for="nome" class="form-label">Nome Completo *</label>
                            <input type="text" class="form-control" id="nome" name="nome" value="<?= e($form['nome']) ?>" required minlength="3">
                        </div>

                        <div class="col-12 col-md-6">
                            <label for="email" class="form-label">E-mail *</label>
                            <input type="email" class="form-control" id="email" name="email" value="<?= e($form['email']) ?>" required>
                        </div>

                        <div class="col-12 col-md-6">
                            <label for="telefone" class="form-label">Telefone / WhatsApp</label>
                            <input type="text" class="form-control" id="telefone" name="telefone" value="<?= e($form['telefone']) ?>">
                        </div>

                        <div class="col-12 col-md-6">
                            <label for="nivel_experiencia" class="form-label">Nível de Experiência *</label>
                            <select class="form-select" id="nivel_experiencia" name="nivel_experiencia" required>
                                <?php foreach (enumOptions('nivel_experiencia') as $k => $label): ?>
                                    <option value="<?= e($k) ?>" <?= $form['nivel_experiencia'] === $k ? 'selected' : '' ?>><?= e($label) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="col-12">
                            <label for="observacoes" class="form-label">Sobre / Interesses Astronômicos</label>
                            <textarea class="form-control" id="observacoes" name="observacoes" rows="3"><?= e($form['observacoes']) ?></textarea>
                        </div>

                        <div class="col-12">
                            <label for="foto" class="form-label">Alterar Foto de Perfil (JPG, PNG ou WEBP)</label>
                            <input type="file" class="form-control" id="foto" name="foto" accept="image/jpeg,image/png,image/webp" data-preview-target="previewPerfilFoto">
                            <img id="previewPerfilFoto" src="" alt="Prévia" class="d-none mt-2 rounded-3" style="width: 72px; height: 72px; object-fit: cover;">
                        </div>

                        <div class="col-12 mt-4">
                            <h4 class="h6 fw-semibold text-white mb-0">Alterar Senha (opcional)</h4>
                            <p class="small text-muted-space mb-2">Preencha apenas se desejar definir uma nova senha.</p>
                        </div>

                        <div class="col-12 col-md-6">
                            <label for="nova_senha" class="form-label">Nova Senha</label>
                            <input type="password" class="form-control" id="nova_senha" name="nova_senha" minlength="6" placeholder="Mínimo 6 caracteres">
                        </div>

                        <div class="col-12 col-md-6">
                            <label for="confirmar_senha" class="form-label">Confirmar Nova Senha</label>
                            <input type="password" class="form-control" id="confirmar_senha" name="confirmar_senha" minlength="6" placeholder="Repita a nova senha">
                            <div class="invalid-feedback">As senhas devem coincidir.</div>
                        </div>
                    </div>

                    <div class="divider-space mt-4 pt-3 d-flex justify-content-end">
                        <button type="submit" class="btn btn-space-primary">
                            <i class="bi bi-check-lg me-1"></i>Atualizar Perfil
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
