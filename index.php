<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ControleFit – Login</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        body { background: #1a1a2e; min-height: 100vh; display: flex; align-items: center; justify-content: center; }
        .login-card { background: #fff; border-radius: 16px; padding: 2.5rem; width: 100%; max-width: 400px; box-shadow: 0 20px 60px rgba(0,0,0,.4); }
        .brand-logo { color: #0d6efd; font-size: 2rem; font-weight: 800; letter-spacing: -1px; }
        .brand-logo span { color: #198754; }
        .brand-sub { color: #6c757d; font-size: .85rem; margin-bottom: 2rem; }
    </style>
</head>
<body>
<?php
session_start();
$erro = '';
if (isset($_SESSION['erro_login'])) {
    $erro = $_SESSION['erro_login'];
    unset($_SESSION['erro_login']);
}
?>
<div class="login-card">
    <div class="text-center mb-4">
        <div class="brand-logo"><i class="bi bi-activity"></i> Controle<span>Fit</span></div>
        <div class="brand-sub">Sistema de Gerenciamento para Academia</div>
    </div>

    <?php if ($erro): ?>
        <div class="alert alert-danger py-2"><i class="bi bi-exclamation-triangle-fill me-1"></i><?= htmlspecialchars($erro) ?></div>
    <?php endif; ?>

    <form action="logar.php" method="post">
        <div class="mb-3">
            <label class="form-label fw-semibold">E-mail</label>
            <div class="input-group">
                <span class="input-group-text"><i class="bi bi-envelope"></i></span>
                <input type="email" name="login" class="form-control" placeholder="admin@controlefit.com" required autofocus>
            </div>
        </div>
        <div class="mb-4">
            <label class="form-label fw-semibold">Senha</label>
            <div class="input-group">
                <span class="input-group-text"><i class="bi bi-lock"></i></span>
                <input type="password" name="senha" class="form-control" placeholder="••••••••" required>
            </div>
        </div>
        <button type="submit" class="btn btn-primary w-100 py-2 fw-semibold">
            <i class="bi bi-box-arrow-in-right me-1"></i> Entrar
        </button>
    </form>

    <p class="text-center text-muted mt-3 mb-0" style="font-size:.8rem;">
        Acesso restrito a funcionários autorizados
    </p>
</div>
</body>
</html>
