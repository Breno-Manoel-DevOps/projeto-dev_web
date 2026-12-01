<!doctype html>
<html lang="pt-BR" data-bs-theme="dark">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($pageTitle ?? 'Login') ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="<?= e(asset('assets/css/style.css')) ?>" rel="stylesheet">
</head>
<body>
<div class="login-page">
    <div class="login-stars"></div>

    <div class="login-card">
        <div class="text-center mb-4">
            <div class="brand-orb mx-auto mb-3" style="width: 58px; height: 58px; font-size: 1.75rem;">
                <i class="bi bi-stars"></i>
            </div>
            <h1 class="h4 fw-bold mb-1"><?= e(APP_SHORT_NAME) ?></h1>
            <p class="text-muted-space small mb-0"><?= e(APP_SUBTITLE) ?></p>
        </div>

        <?= renderFlashes() ?>

        <?php if (!empty($errors)): ?>
            <div class="alert alert-space alert-danger mb-3" role="alert">
                <div class="d-flex align-items-start gap-2">
                    <i class="bi bi-exclamation-octagon-fill mt-1"></i>
                    <div>
                        <?php foreach ($errors as $err): ?>
                            <div><?= e($err) ?></div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
        <?php endif; ?>

        <form action="<?= e(url('login')) ?>" method="post" class="needs-validation" novalidate>
            <?= csrfField() ?>

            <div class="mb-3">
                <label for="email" class="form-label">E-mail</label>
                <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-envelope"></i></span>
                    <input type="email" class="form-control" id="email" name="email" value="<?= e($email) ?>" placeholder="seu@email.com" required autofocus>
                    <div class="invalid-feedback">Informe um e-mail válido.</div>
                </div>
            </div>

            <div class="mb-4">
                <label for="senha" class="form-label">Senha</label>
                <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-lock"></i></span>
                    <input type="password" class="form-control" id="senha" name="senha" placeholder="••••••••" required>
                    <div class="invalid-feedback">Informe sua senha.</div>
                </div>
            </div>

            <button type="submit" class="btn btn-space-primary w-100 py-2">
                <i class="bi bi-box-arrow-in-right me-2"></i>Acessar Observatório
            </button>
        </form>

        <div class="divider-space mt-4 pt-3">
            <div class="small text-muted-space mb-2">
                <i class="bi bi-info-circle text-star me-1"></i>Credenciais de demonstração:
            </div>
            <div class="p-2 rounded-3 small" style="background: rgba(11, 14, 23, 0.7); border: 1px solid #1E293B;">
                <div class="mb-1"><strong class="text-white">Admin:</strong> <code>admin@astronomia.org</code> / <code>Admin@123</code></div>
                <div><strong class="text-white">Membro:</strong> <code>membro@astronomia.org</code> / <code>Membro@123</code></div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="<?= e(asset('assets/js/app.js')) ?>"></script>
</body>
</html>
