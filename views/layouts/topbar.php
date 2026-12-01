<?php
$user = currentUser();
$initials = mb_strtoupper(mb_substr($user['nome'] ?? 'U', 0, 1));
?>
<header class="app-topbar">
    <div class="d-flex align-items-center gap-3 min-w-0">
        <button type="button" class="btn btn-space-outline btn-sm d-lg-none" id="sidebarToggleBtn" aria-label="Abrir menu">
            <i class="bi bi-list fs-5"></i>
        </button>
        <div class="text-truncate">
            <h1 class="h5 mb-0 fw-semibold text-truncate"><?= e($pageTitle ?? APP_SHORT_NAME) ?></h1>
        </div>
    </div>

    <div class="d-flex align-items-center gap-3">
        <a href="<?= e(url('perfil')) ?>" class="d-flex align-items-center gap-2 text-decoration-none text-reset">
            <?php if (!empty($user['foto'])): ?>
                <img src="<?= e(asset('uploads/membros/' . $user['foto'])) ?>" alt="Foto de <?= e($user['nome']) ?>" class="avatar-circle">
            <?php else: ?>
                <span class="avatar-fallback"><?= e($initials) ?></span>
            <?php endif; ?>
            <div class="d-none d-sm-block text-start lh-sm">
                <div class="fw-semibold small text-white"><?= e($user['nome']) ?></div>
                <div class="small text-muted-space" style="font-size: 0.72rem;">
                    <?= $user['nivel'] === 'admin' ? '<i class="bi bi-shield-check text-star me-1"></i>Administrador' : '<i class="bi bi-person me-1"></i>Membro' ?>
                </div>
            </div>
        </a>

        <form action="<?= e(url('logout')) ?>" method="post" class="m-0">
            <?= csrfField() ?>
            <button type="submit" class="btn btn-sm btn-space-outline text-danger border-danger-subtle" title="Sair do sistema">
                <i class="bi bi-box-arrow-right me-1"></i>
                <span class="d-none d-md-inline">Sair</span>
            </button>
        </form>
    </div>
</header>
