<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ControleFit – <?= $titulo ?? 'Sistema' ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        body { background: #f4f6fb; }
        .sidebar {
            width: 240px; min-height: 100vh; background: #1a1a2e;
            position: fixed; top: 0; left: 0; z-index: 100;
            display: flex; flex-direction: column;
        }
        .sidebar .brand {
            padding: 1.5rem 1.2rem 1rem;
            color: #fff; font-size: 1.3rem; font-weight: 800; letter-spacing: -.5px;
            border-bottom: 1px solid rgba(255,255,255,.08);
        }
        .sidebar .brand span { color: #4cc38a; }
        .sidebar nav { padding: .5rem 0; flex: 1; }
        .sidebar nav a {
            display: flex; align-items: center; gap: .7rem;
            padding: .65rem 1.4rem; color: rgba(255,255,255,.65);
            text-decoration: none; font-size: .9rem; transition: all .18s;
        }
        .sidebar nav a:hover, .sidebar nav a.active {
            color: #fff; background: rgba(255,255,255,.1);
            border-left: 3px solid #4cc38a;
        }
        .sidebar nav a i { font-size: 1rem; }
        .sidebar .nav-section {
            padding: .6rem 1.4rem .2rem;
            color: rgba(255,255,255,.3); font-size: .7rem; text-transform: uppercase; letter-spacing: 1px;
        }
        .sidebar .logout-wrap { padding: 1rem 1.2rem; border-top: 1px solid rgba(255,255,255,.08); }
        .main-content { margin-left: 240px; padding: 1.8rem 2rem; }
        .topbar {
            background: #fff; border-radius: 10px; padding: .85rem 1.4rem;
            display: flex; align-items: center; justify-content: space-between;
            margin-bottom: 1.5rem; box-shadow: 0 1px 4px rgba(0,0,0,.06);
        }
        .topbar .page-title { font-size: 1.15rem; font-weight: 700; color: #1a1a2e; margin: 0; }
        .badge-nivel { font-size: .7rem; padding: .3em .6em; border-radius: 20px; }
        .card { border: none; border-radius: 12px; box-shadow: 0 2px 8px rgba(0,0,0,.06); }
        .card-header { background: #fff; border-bottom: 1px solid #f0f0f0; border-radius: 12px 12px 0 0 !important; padding: 1rem 1.25rem; font-weight: 700; }
        .table th { font-size: .8rem; text-transform: uppercase; color: #6c757d; letter-spacing: .5px; }
        .btn-action { padding: .25rem .55rem; font-size: .8rem; }
        .stat-card { border-radius: 14px; padding: 1.3rem 1.5rem; color: #fff; }
        .stat-card .stat-value { font-size: 2rem; font-weight: 800; }
        .stat-card .stat-label { font-size: .82rem; opacity: .85; }
        .stat-card .stat-icon { font-size: 2rem; opacity: .3; }
    </style>
</head>
<body>

<div class="sidebar">
    <div class="brand"><i class="bi bi-activity"></i> Controle<span>Fit</span></div>
    <nav>
        <div class="nav-section">Principal</div>
        <a href="<?= $base ?>dashboard.php" <?= ($pagina??'') === 'dashboard' ? 'class="active"' : '' ?>>
            <i class="bi bi-speedometer2"></i> Dashboard
        </a>
        <div class="nav-section">Cadastros</div>
        <a href="<?= $base ?>aluno/index.php" <?= ($pagina??'') === 'alunos' ? 'class="active"' : '' ?>>
            <i class="bi bi-people"></i> Alunos
        </a>
        <a href="<?= $base ?>professor/index.php" <?= ($pagina??'') === 'professores' ? 'class="active"' : '' ?>>
            <i class="bi bi-person-badge"></i> Professores
        </a>
        <a href="<?= $base ?>plano/index.php" <?= ($pagina??'') === 'planos' ? 'class="active"' : '' ?>>
            <i class="bi bi-card-list"></i> Planos
        </a>
        <a href="<?= $base ?>treino/index.php" <?= ($pagina??'') === 'treinos' ? 'class="active"' : '' ?>>
            <i class="bi bi-clipboard2-pulse"></i> Treinos
        </a>

     
    </nav>
    <div class="logout-wrap">
        <a href="<?= $base ?>logout.php" class="btn btn-sm btn-outline-danger w-100">
            <i class="bi bi-box-arrow-right me-1"></i> Sair
        </a>
    </div>
</div>

<div class="main-content">
    <div class="topbar">
        <h1 class="page-title"><?= $titulo ?? '' ?></h1>
        <div class="d-flex align-items-center gap-2">
            <i class="bi bi-person-circle text-muted"></i>
            <span class="text-muted" style="font-size:.9rem;"><?= htmlspecialchars($_SESSION['nome'] ?? '') ?></span>
            <span class="badge bg-primary badge-nivel"><?= htmlspecialchars($_SESSION['nivel'] ?? '') ?></span>
        </div>
    </div>
