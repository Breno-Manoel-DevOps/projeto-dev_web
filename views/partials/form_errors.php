<?php if (!empty($errors)): ?>
    <div class="alert alert-space alert-danger mb-4" role="alert">
        <div class="d-flex align-items-start gap-2">
            <i class="bi bi-exclamation-octagon-fill fs-5 mt-1"></i>
            <div>
                <div class="fw-semibold mb-1">Verifique os campos abaixo antes de continuar:</div>
                <ul class="mb-0 ps-3">
                    <?php foreach ($errors as $error): ?>
                        <li><?= e($error) ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        </div>
    </div>
<?php endif; ?>
