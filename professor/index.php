<?php
include '../sessao.php';
include '../conexao.php';

$titulo = 'Professores';
$pagina = 'professores';
$base   = '../';

$professores = $conexao->query("SELECT * FROM professores ORDER BY nome")->fetchAll(PDO::FETCH_OBJ);

$prof = null;
$id   = isset($_GET['id']) ? (int)$_GET['id'] : null;
if ($id) {
    $s = $conexao->prepare("SELECT * FROM professores WHERE id_professor = :id");
    $s->bindParam(':id', $id);
    $s->execute();
    $prof = $s->fetch(PDO::FETCH_OBJ);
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

<div class="card mb-4">
    <div class="card-header"><i class="bi bi-person-badge me-2 text-primary"></i><?= $prof ? 'Editar Professor' : 'Novo Professor' ?></div>
    <div class="card-body">
        <form action="<?= $prof ? 'editar.php' : 'inserir.php' ?>" method="get">
            <?php if ($prof): ?><input type="hidden" name="id" value="<?= $prof->id_professor ?>"><?php endif; ?>
            <div class="row g-3">
                <div class="col-md-4">
                    <label class="form-label fw-semibold">Nome completo</label>
                    <input type="text" name="nome" class="form-control" required value="<?= htmlspecialchars($prof->nome ?? '') ?>">
                </div>
                <div class="col-md-3">
                    <label class="form-label fw-semibold">Especialidade</label>
                    <input type="text" name="especialidade" class="form-control" value="<?= htmlspecialchars($prof->especialidade ?? '') ?>">
                </div>
                <div class="col-md-2">
                    <label class="form-label fw-semibold">Telefone</label>
                    <input type="text" name="telefone" class="form-control" value="<?= htmlspecialchars($prof->telefone ?? '') ?>">
                </div>
                <div class="col-md-3">
                    <label class="form-label fw-semibold">E-mail</label>
                    <input type="email" name="email" class="form-control" value="<?= htmlspecialchars($prof->email ?? '') ?>">
                </div>
                <div class="col-md-3">
                    <label class="form-label fw-semibold">Registro CREF</label>
                    <input type="text" name="registro_cref" class="form-control" value="<?= htmlspecialchars($prof->registro_cref ?? '') ?>">
                </div>
            </div>
            <div class="mt-3 d-flex gap-2">
                <button type="submit" class="btn btn-primary"><i class="bi bi-check-lg me-1"></i> Salvar</button>
                <?php if ($prof): ?><a href="index.php" class="btn btn-outline-secondary">Cancelar</a><?php endif; ?>
            </div>
        </form>
    </div>
</div>

<div class="card">
    <div class="card-header"><i class="bi bi-person-badge me-2 text-primary"></i>Lista de Professores</div>
    <div class="card-body p-0">
        <table class="table table-hover mb-0">
            <thead class="table-light"><tr><th>ID</th><th>Nome</th><th>Especialidade</th><th>Telefone</th><th>CREF</th><th>Ações</th></tr></thead>
            <tbody>
            <?php foreach ($professores as $p): ?>
                <tr>
                    <td><?= $p->id_professor ?></td>
                    <td><?= htmlspecialchars($p->nome) ?></td>
                    <td><?= htmlspecialchars($p->especialidade) ?></td>
                    <td><?= htmlspecialchars($p->telefone) ?></td>
                    <td><?= htmlspecialchars($p->registro_cref) ?></td>
                    <td>
                        <a href="index.php?id=<?= $p->id_professor ?>" class="btn btn-sm btn-outline-warning btn-action"><i class="bi bi-pencil"></i></a>
                        <a href="excluir.php?id=<?= $p->id_professor ?>" class="btn btn-sm btn-outline-danger btn-action"
                           onclick="return confirm('Excluir professor?')"><i class="bi bi-trash"></i></a>
                    </td>
                </tr>
            <?php endforeach; ?>
            <?php if (empty($professores)): ?><tr><td colspan="6" class="text-center text-muted py-3">Nenhum professor cadastrado.</td></tr><?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php include '../layout/footer.php'; ?>
