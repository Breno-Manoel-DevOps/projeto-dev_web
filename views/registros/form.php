<div class="d-flex align-items-center justify-content-between mb-4">
    <div>
        <h2 class="h4 mb-1 fw-bold"><?= $isEdit ? 'Editar Registro de Observação' : 'Novo Registro de Observação' ?></h2>
        <p class="text-muted-space small mb-0">Documente o objeto observado, equipamento utilizado, condições atmosféricas e notas de campo.</p>
    </div>
    <a href="<?= e(url('registros')) ?>" class="btn btn-space-outline">
        <i class="bi bi-arrow-left me-1"></i>Voltar
    </a>
</div>

<?php require ROOT_PATH . '/views/partials/form_errors.php'; ?>

<div class="space-card">
    <div class="space-card-body">
        <form action="<?= e(url('registros', $isEdit ? ['action' => 'edit', 'id' => $form['id']] : ['action' => 'create'])) ?>"
              method="post"
              enctype="multipart/form-data"
              class="needs-validation"
              novalidate>
            <?= csrfField() ?>

            <div class="row g-3">
                <div class="col-12 col-md-6">
                    <label for="evento_id" class="form-label">Evento Associado *</label>
                    <select class="form-select" id="evento_id" name="evento_id" required>
                        <option value="">Selecione o evento...</option>
                        <?php foreach ($eventos as $ev): ?>
                            <option value="<?= (int) $ev['id'] ?>" <?= (string) $form['evento_id'] === (string) $ev['id'] ? 'selected' : '' ?>>
                                <?= e(formatDate($ev['data_evento'])) ?> — <?= e($ev['titulo']) ?> (<?= e($ev['local_nome']) ?>)
                            </option>
                        <?php endforeach; ?>
                    </select>
                    <div class="invalid-feedback">Selecione um evento.</div>
                </div>

                <div class="col-12 col-md-6">
                    <label for="membro_id" class="form-label">Membro Observador *</label>
                    <?php if (isAdmin()): ?>
                        <select class="form-select" id="membro_id" name="membro_id" required>
                            <option value="">Selecione o observador...</option>
                            <?php foreach ($membros as $m): ?>
                                <option value="<?= (int) $m['id'] ?>" <?= (string) $form['membro_id'] === (string) $m['id'] ? 'selected' : '' ?>>
                                    <?= e($m['nome']) ?> (<?= e(enumLabel('nivel_experiencia', $m['nivel_experiencia'])) ?>)
                                </option>
                            <?php endforeach; ?>
                        </select>
                    <?php else: ?>
                        <input type="hidden" name="membro_id" value="<?= e($form['membro_id']) ?>">
                        <input type="text" class="form-control" value="<?= e(currentUser()['nome']) ?>" disabled>
                    <?php endif; ?>
                    <div class="invalid-feedback">Selecione o membro observador.</div>
                </div>

                <div class="col-12 col-md-4">
                    <label for="objeto_id" class="form-label">Objeto Celeste *</label>
                    <select class="form-select" id="objeto_id" name="objeto_id" required>
                        <option value="">Selecione o objeto...</option>
                        <?php foreach ($objetos as $obj): ?>
                            <option value="<?= (int) $obj['id'] ?>" <?= (string) $form['objeto_id'] === (string) $obj['id'] ? 'selected' : '' ?>>
                                <?= e($obj['nome']) ?> (<?= e(enumLabel('objeto_tipo', $obj['tipo'])) ?>)
                            </option>
                        <?php endforeach; ?>
                    </select>
                    <div class="invalid-feedback">Selecione o objeto celeste.</div>
                </div>

                <div class="col-12 col-md-4">
                    <label for="equipamento_id" class="form-label">Equipamento Utilizado *</label>
                    <select class="form-select" id="equipamento_id" name="equipamento_id" required>
                        <option value="">Selecione o equipamento...</option>
                        <?php foreach ($equipamentos as $eq): ?>
                            <option value="<?= (int) $eq['id'] ?>" <?= (string) $form['equipamento_id'] === (string) $eq['id'] ? 'selected' : '' ?>>
                                <?= e($eq['nome']) ?> (<?= e($eq['dono_nome']) ?>)
                            </option>
                        <?php endforeach; ?>
                    </select>
                    <div class="invalid-feedback">Selecione o equipamento utilizado.</div>
                </div>

                <div class="col-6 col-md-2">
                    <label for="data_registro" class="form-label">Data e Hora *</label>
                    <input type="datetime-local" class="form-control" id="data_registro" name="data_registro" value="<?= e($form['data_registro']) ?>" required>
                    <div class="invalid-feedback">Informe data e hora.</div>
                </div>

                <div class="col-6 col-md-2">
                    <label for="condicoes_ceu" class="form-label">Condições do Céu *</label>
                    <select class="form-select" id="condicoes_ceu" name="condicoes_ceu" required>
                        <?php foreach (enumOptions('condicoes_ceu') as $k => $label): ?>
                            <option value="<?= e($k) ?>" <?= $form['condicoes_ceu'] === $k ? 'selected' : '' ?>><?= e($label) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="col-12 col-md-8">
                    <label for="anotacoes" class="form-label">Anotações da Observação *</label>
                    <textarea class="form-control" id="anotacoes" name="anotacoes" rows="4" required minlength="5" placeholder="Descreva detalhes visuais, oculares usadas, seeing, transparência atmosférica..."><?= e($form['anotacoes']) ?></textarea>
                    <div class="invalid-feedback">Descreva suas anotações (mínimo 5 caracteres).</div>
                </div>

                <div class="col-12 col-md-4">
                    <label for="imagem" class="form-label">Imagem / Astrofotografia (Opcional, até 5 MB)</label>
                    <input type="file" class="form-control" id="imagem" name="imagem" accept="image/jpeg,image/png,image/webp" data-preview-target="previewImagemRegistro">
                    <div class="mt-2">
                        <?php $hasImage = !empty($form['imagem']); ?>
                        <img id="previewImagemRegistro"
                             src="<?= $hasImage ? e(asset('uploads/registros/' . $form['imagem'])) : '' ?>"
                             alt="Prévia da imagem"
                             class="rounded-3 border border-secondary-subtle <?= $hasImage ? '' : 'd-none' ?>"
                             style="max-width: 140px; max-height: 100px; object-fit: cover;">
                    </div>
                </div>
            </div>

            <div class="divider-space mt-4 pt-3 d-flex justify-content-end gap-2">
                <a href="<?= e(url('registros')) ?>" class="btn btn-space-outline">Cancelar</a>
                <button type="submit" class="btn btn-space-primary">
                    <i class="bi bi-check-lg me-1"></i><?= $isEdit ? 'Salvar Alterações' : 'Registrar Observação' ?>
                </button>
            </div>
        </form>
    </div>
</div>
