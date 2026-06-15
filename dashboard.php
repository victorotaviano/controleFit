<?php
include 'sessao.php';
include 'conexao.php';

$titulo = 'Dashboard';
$pagina = 'dashboard';
$base   = '';

// Contagens
$totalAlunos     = $conexao->query("SELECT COUNT(*) FROM alunos")->fetchColumn();
$totalProfessores = $conexao->query("SELECT COUNT(*) FROM professores")->fetchColumn();
$totalPlanos     = $conexao->query("SELECT COUNT(*) FROM planos")->fetchColumn();


$recentes = $conexao->query("
    SELECT a.nome, p.nome_plano, a.data_cadastro
    FROM alunos a JOIN planos p ON a.id_plano = p.id_plano
    ORDER BY a.data_cadastro DESC LIMIT 5
")->fetchAll(PDO::FETCH_OBJ);



include 'layout/header.php';
?>

<div class="row g-3 mb-4">
    <div class="col-md-4">
        <div class="stat-card" style="background:linear-gradient(135deg,#0d6efd,#6ea8fe)">
            <div class="d-flex justify-content-between">
                <div><div class="stat-value"><?= $totalAlunos ?></div><div class="stat-label">Alunos</div></div>
                <div class="stat-icon"><i class="bi bi-people-fill"></i></div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="stat-card" style="background:linear-gradient(135deg,#198754,#4cc38a)">
            <div class="d-flex justify-content-between">
                <div><div class="stat-value"><?= $totalProfessores ?></div><div class="stat-label">Professores</div></div>
                <div class="stat-icon"><i class="bi bi-person-badge-fill"></i></div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="stat-card" style="background:linear-gradient(135deg,#fd7e14,#ffb347)">
            <div class="d-flex justify-content-between">
                <div><div class="stat-value"><?= $totalPlanos ?></div><div class="stat-label">Planos</div></div>
                <div class="stat-icon"><i class="bi bi-card-list"></i></div>
            </div>
        </div>
    </div>
</div>

</div>

<div class="row g-3">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header"><i class="bi bi-people me-2 text-primary"></i>Alunos Recentes</div>
            <div class="card-body p-0">
                <table class="table table-hover mb-0">
                    <thead class="table-light"><tr><th>Nome</th><th>Plano</th><th>Cadastro</th></tr></thead>
                    <tbody>
                    <?php foreach ($recentes as $r): ?>
                        <tr>
                            <td><?= htmlspecialchars($r->nome) ?></td>
                            <td><span class="badge bg-info text-dark"><?= htmlspecialchars($r->nome_plano) ?></span></td>
                            <td><?= date('d/m/Y', strtotime($r->data_cadastro)) ?></td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

</div>

<?php include 'layout/footer.php'; ?>
