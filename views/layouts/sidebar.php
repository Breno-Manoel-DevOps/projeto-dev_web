<?php
$user = currentUser();
?>
<aside class="app-sidebar" id="appSidebar" aria-label="Menu principal">
    <a href="<?= e(url('dashboard')) ?>" class="sidebar-brand">
        <div class="brand-orb">
            <i class="bi bi-stars"></i>
        </div>
        <div>
            <div class="brand-title"><?= e(APP_SHORT_NAME) ?></div>
            <div class="brand-subtitle">Astronomia Amadora</div>
        </div>
        <button type="button" class="btn btn-sm text-secondary ms-auto d-lg-none" id="sidebarCloseBtn" aria-label="Fechar menu">
            <i class="bi bi-x-lg"></i>
        </button>
    </a>

    <nav class="sidebar-nav">
        <div class="sidebar-section-label">Navegação</div>
        <a href="<?= e(url('dashboard')) ?>" class="sidebar-link <?= isActivePage('dashboard') ?>">
            <i class="bi bi-speedometer2"></i>
            <span>Dashboard</span>
        </a>
        <a href="<?= e(url('registros')) ?>" class="sidebar-link <?= isActivePage('registros') ?>">
            <i class="bi bi-journal-text"></i>
            <span>Registros de Observação</span>
        </a>
        <a href="<?= e(url('eventos')) ?>" class="sidebar-link <?= isActivePage('eventos') ?>">
            <i class="bi bi-calendar-event"></i>
            <span>Eventos</span>
        </a>

        <div class="sidebar-section-label">Catálogos &amp; Clube</div>
        <a href="<?= e(url('objetos')) ?>" class="sidebar-link <?= isActivePage('objetos') ?>">
            <i class="bi bi-globe-americas"></i>
            <span>Objetos Celestes</span>
        </a>
        <a href="<?= e(url('equipamentos')) ?>" class="sidebar-link <?= isActivePage('equipamentos') ?>">
            <i class="bi bi-binoculars"></i>
            <span>Equipamentos</span>
        </a>
        <a href="<?= e(url('locais')) ?>" class="sidebar-link <?= isActivePage('locais') ?>">
            <i class="bi bi-geo-alt"></i>
            <span>Locais de Observação</span>
        </a>
        <a href="<?= e(url('membros')) ?>" class="sidebar-link <?= isActivePage('membros') ?>">
            <i class="bi bi-people"></i>
            <span>Membros</span>
        </a>

        <div class="sidebar-section-label">Documentos &amp; Conta</div>
        <a href="<?= e(url('relatorios')) ?>" class="sidebar-link <?= isActivePage('relatorios') ?>">
            <i class="bi bi-file-earmark-pdf"></i>
            <span>Diário de Observações</span>
        </a>
        <a href="<?= e(url('perfil')) ?>" class="sidebar-link <?= isActivePage('perfil') ?>">
            <i class="bi bi-person-circle"></i>
            <span>Meu Perfil</span>
        </a>
    </nav>

    <div class="sidebar-footer">
        <div class="d-flex align-items-center justify-content-between">
            <span><i class="bi bi-moon-stars text-star me-1"></i> Céu &amp; Ciência</span>
            <span class="badge badge-space badge-space-muted">v1.0</span>
        </div>
    </div>
</aside>
