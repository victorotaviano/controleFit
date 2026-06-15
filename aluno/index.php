<?php
include '../sessao.php';
include '../conexao.php';

$titulo = 'Alunos';
$pagina = 'alunos';
$base   = '../';

// Busca por nome
$busca = $_GET['busca'] ?? '';
$sqlAlunos = "SELECT a.*, p.nome_plano FROM alunos a JOIN planos p ON a.id_plano = p.id_plano";
if ($busca) {
    $sqlAlunos .= " WHERE a.nome LIKE :busca";
}
$sqlAlunos .= " ORDER BY a.nome";
$stmtA = $conexao->prepare($sqlAlunos);
if ($busca) $stmtA->bindValue(':busca', "%$busca%");
$stmtA->execute();
$alunos = $stmtA->fetchAll(PDO::FETCH_OBJ);

// Planos para o select
$planos = $conexao->query("SELECT * FROM planos ORDER BY nome_plano")->fetchAll(PDO::FETCH_OBJ);

// Edição
$aluno = null;
$id    = isset($_GET['id']) ? (int)$_GET['id'] : null;
if ($id) {
    $s = $conexao->prepare("SELECT * FROM alunos WHERE id_aluno = :id");
    $s->bindParam(':id', $id);
    $s->execute();
    $aluno = $s->fetch(PDO::FETCH_OBJ);
}

$msg = $_SESSION['msg'] ?? null;
unset($_SESSION['msg']);

include '../layout/header.php';
?>

<?php if ($msg): ?>
    <div class="alert alert-<?= $msg['tipo'] ?> alert-dismissible fade show">
        <?= $msg['texto'] ?> <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php endif; ?>

<!-- FORMULÁRIO -->
<div class="card mb-4">
    <div class="card-header">
        <i class="bi bi-person-plus me-2 text-primary"></i>
        <?= $aluno ? 'Editar Aluno' : 'Novo Aluno' ?>
    </div>
    <div class="card-body">
        <form action="<?= $aluno ? 'editar.php' : 'inserir.php' ?>" method="get">
            <?php if ($aluno): ?>
                <input type="hidden" name="id" value="<?= $aluno->id_aluno ?>">
            <?php endif; ?>
            <div class="row g-3">
                <div class="col-md-4">
                    <label class="form-label fw-semibold">Nome completo</label>
                    <input type="text" name="nome" class="form-control" required
                           value="<?= htmlspecialchars($aluno->nome ?? '') ?>">
                </div>
                <div class="col-md-3">
                    <label class="form-label fw-semibold">CPF</label>
                    <input type="text" name="cpf" class="form-control" maxlength="14"
                           placeholder="000.000.000-00"
                           value="<?= htmlspecialchars($aluno->cpf ?? '') ?>">
                </div>
                <div class="col-md-2">
                    <label class="form-label fw-semibold">Data de Nascimento</label>
                    <input type="date" name="data_nascimento" class="form-control" required
                           value="<?= $aluno->data_nascimento ?? '' ?>">
                </div>
                <div class="col-md-3">
                    <label class="form-label fw-semibold">Telefone</label>
                    <input type="text" name="telefone" class="form-control"
                           value="<?= htmlspecialchars($aluno->telefone ?? '') ?>">
                </div>
                <div class="col-md-5">
                    <label class="form-label fw-semibold">Endereço</label>
                    <input type="text" name="endereco" class="form-control"
                           value="<?= htmlspecialchars($aluno->endereco ?? '') ?>">
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-semibold">E-mail</label>
                    <input type="email" name="email" class="form-control"
                           value="<?= htmlspecialchars($aluno->email ?? '') ?>">
                </div>
                <div class="col-md-3">
                    <label class="form-label fw-semibold">Plano</label>
                    <select name="id_plano" class="form-select" required>
                        <option value="">Selecione...</option>
                        <?php foreach ($planos as $p): ?>
                            <option value="<?= $p->id_plano ?>"
                                <?= ($aluno && $aluno->id_plano == $p->id_plano) ? 'selected' : '' ?>>
                                <?= htmlspecialchars($p->nome_plano) ?> – R$ <?= number_format($p->valor, 2, ',', '.') ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>
            <div class="mt-3 d-flex gap-2">
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-check-lg me-1"></i> Salvar
                </button>
                <?php if ($aluno): ?>
                    <a href="index.php" class="btn btn-outline-secondary">Cancelar</a>
                <?php endif; ?>
            </div>
        </form>
    </div>
</div>

<!-- LISTAGEM -->
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <span><i class="bi bi-people me-2 text-primary"></i>Lista de Alunos</span>
        <form class="d-flex gap-2" method="get">
            <input type="text" name="busca" class="form-control form-control-sm" placeholder="Buscar por nome..." value="<?= htmlspecialchars($busca) ?>">
            <button class="btn btn-sm btn-outline-primary"><i class="bi bi-search"></i></button>
            <?php if ($busca): ?><a href="index.php" class="btn btn-sm btn-outline-secondary">Limpar</a><?php endif; ?>
        </form>
    </div>
    <div class="card-body p-0">
        <table class="table table-hover mb-0">
            <thead class="table-light">
                <tr><th>ID</th><th>Nome</th><th>CPF</th><th>Telefone</th><th>Plano</th><th>Cadastro</th><th>Ações</th></tr>
            </thead>
            <tbody>
            <?php foreach ($alunos as $a): ?>
                <tr>
                    <td><?= $a->id_aluno ?></td>
                    <td><?= htmlspecialchars($a->nome) ?></td>
                    <td><?= htmlspecialchars($a->cpf) ?></td>
                    <td><?= htmlspecialchars($a->telefone) ?></td>
                    <td><span class="badge bg-info text-dark"><?= htmlspecialchars($a->nome_plano) ?></span></td>
                    <td><?= date('d/m/Y', strtotime($a->data_cadastro)) ?></td>
                    <td>
                        <a href="index.php?id=<?= $a->id_aluno ?>" class="btn btn-sm btn-outline-warning btn-action" title="Editar">
                            <i class="bi bi-pencil"></i>
                        </a>
                        <a href="excluir.php?id=<?= $a->id_aluno ?>" class="btn btn-sm btn-outline-danger btn-action"
                           onclick="return confirm('Excluir aluno <?= htmlspecialchars($a->nome) ?>?')" title="Excluir">
                            <i class="bi bi-trash"></i>
                        </a>
                    </td>
                </tr>
            <?php endforeach; ?>
            <?php if (empty($alunos)): ?>
                <tr><td colspan="7" class="text-center text-muted py-3">Nenhum aluno encontrado.</td></tr>
            <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php include '../layout/footer.php'; ?>
