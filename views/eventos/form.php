<div class="d-flex align-items-center justify-content-between mb-4">
    <div>
        <h2 class="h4 mb-1 fw-bold"><?= $isEdit ? 'Editar Evento' : 'Agendar Novo Evento' ?></h2>
        <p class="text-muted-space small mb-0">Defina a data, local de observação e foco astronômico do encontro.</p>
    </div>
    <a href="<?= e(url('eventos')) ?>" class="btn btn-space-outline">
        <i class="bi bi-arrow-left me-1"></i>Voltar
    </a>
</div>

<?php require ROOT_PATH . '/views/partials/form_errors.php'; ?>

<div class="space-card">
    <div class="space-card-body">
        <form action="<?= e(url('eventos', $isEdit ? ['action' => 'edit', 'id' => $form['id']] : ['action' => 'create'])) ?>"
              method="post"
              class="needs-validation"
              novalidate>
            <?= csrfField() ?>

            <div class="row g-3">
                <div class="col-12 col-md-8">
                    <label for="titulo" class="form-label">Título do Evento *</label>
                    <input type="text" class="form-control" id="titulo" name="titulo" value="<?= e($form['titulo']) ?>" required minlength="3" placeholder="Ex.: Noite de Observação de Saturno">
                    <div class="invalid-feedback">Informe o título do evento.</div>
                </div>

                <div class="col-12 col-md-4">
                    <label for="tipo" class="form-label">Tipo de Observação *</label>
                    <select class="form-select" id="tipo" name="tipo" required>
                        <?php foreach (enumOptions('evento_tipo') as $k => $label): ?>
                            <option value="<?= e($k) ?>" <?= $form['tipo'] === $k ? 'selected' : '' ?>><?= e($label) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="col-6 col-md-3">
                    <label for="data_evento" class="form-label">Data *</label>
                    <input type="date" class="form-control" id="data_evento" name="data_evento" value="<?= e($form['data_evento']) ?>" required>
                    <div class="invalid-feedback">Informe a data.</div>
                </div>

                <div class="col-6 col-md-3">
                    <label for="hora_inicio" class="form-label">Hora de Início *</label>
                    <input type="time" class="form-control" id="hora_inicio" name="hora_inicio" value="<?= e($form['hora_inicio']) ?>" required>
                    <div class="invalid-feedback">Informe o horário.</div>
                </div>

                <div class="col-12 col-md-3">
                    <label for="local_id" class="form-label">Local *</label>
                    <select class="form-select" id="local_id" name="local_id" required>
                        <option value="">Selecione...</option>
                        <?php foreach ($locais as $loc): ?>
                            <option value="<?= (int) $loc['id'] ?>" <?= (string) $form['local_id'] === (string) $loc['id'] ? 'selected' : '' ?>>
                                <?= e($loc['nome']) ?> (<?= e($loc['cidade']) ?>/<?= e($loc['estado']) ?>)
                            </option>
                        <?php endforeach; ?>
                    </select>
                    <div class="invalid-feedback">Selecione um local de observação.</div>
                </div>

                <div class="col-12 col-md-3">
                    <label for="status" class="form-label">Status *</label>
                    <select class="form-select" id="status" name="status" required>
                        <?php foreach (enumOptions('evento_status') as $k => $label): ?>
                            <option value="<?= e($k) ?>" <?= $form['status'] === $k ? 'selected' : '' ?>><?= e($label) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="col-12">
                    <label for="descricao" class="form-label">Descrição e Programação</label>
                    <textarea class="form-control" id="descricao" name="descricao" rows="4" placeholder="Alvos principais, recomendações de vestimenta, logística de caronas..."><?= e($form['descricao']) ?></textarea>
                </div>
            </div>

            <div class="divider-space mt-4 pt-3 d-flex justify-content-end gap-2">
                <a href="<?= e(url('eventos')) ?>" class="btn btn-space-outline">Cancelar</a>
                <button type="submit" class="btn btn-space-primary">
                    <i class="bi bi-check-lg me-1"></i><?= $isEdit ? 'Salvar Alterações' : 'Cadastrar Evento' ?>
                </button>
            </div>
        </form>
    </div>
</div>
