<?php
include '../sessao.php';
include '../conexao.php';

$titulo = 'Planos';
$pagina = 'planos';
$base   = '../';

$planos = $conexao->query("SELECT * FROM planos ORDER BY nome_plano")->fetchAll(PDO::FETCH_OBJ);

$plano = null;
$id    = isset($_GET['id']) ? (int)$_GET['id'] : null;
if ($id) {
    $s = $conexao->prepare("SELECT * FROM planos WHERE id_plano = :id");
    $s->bindParam(':id', $id);
    $s->execute();
    $plano = $s->fetch(PDO::FETCH_OBJ);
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
    <div class="card-header"><i class="bi bi-card-list me-2 text-primary"></i><?= $plano ? 'Editar Plano' : 'Novo Plano' ?></div>
    <div class="card-body">
        <form action="<?= $plano ? 'editar.php' : 'inserir.php' ?>" method="get">
            <?php if ($plano): ?><input type="hidden" name="id" value="<?= $plano->id_plano ?>"><?php endif; ?>
            <div class="row g-3">
                <div class="col-md-4">
                    <label class="form-label fw-semibold">Nome do plano</label>
                    <input type="text" name="nome_plano" class="form-control" required value="<?= htmlspecialchars($plano->nome_plano ?? '') ?>">
                </div>
                <div class="col-md-5">
                    <label class="form-label fw-semibold">Descrição</label>
                    <input type="text" name="descricao" class="form-control" value="<?= htmlspecialchars($plano->descricao ?? '') ?>">
                </div>
                <div class="col-md-2">
                    <label class="form-label fw-semibold">Valor (R$)</label>
                    <input type="number" name="valor" class="form-control" step="0.01" min="0" required value="<?= $plano->valor ?? '' ?>">
                </div>
                <div class="col-md-1">
                    <label class="form-label fw-semibold">Duração (meses)</label>
                    <input type="number" name="duracao_meses" class="form-control" min="1" required value="<?= $plano->duracao_meses ?? '' ?>">
                </div>
            </div>
            <div class="mt-3 d-flex gap-2">
                <button type="submit" class="btn btn-primary"><i class="bi bi-check-lg me-1"></i> Salvar</button>
                <?php if ($plano): ?><a href="index.php" class="btn btn-outline-secondary">Cancelar</a><?php endif; ?>
            </div>
        </form>
    </div>
</div>

<div class="card">
    <div class="card-header"><i class="bi bi-card-list me-2 text-primary"></i>Lista de Planos</div>
    <div class="card-body p-0">
        <table class="table table-hover mb-0">
            <thead class="table-light"><tr><th>ID</th><th>Nome</th><th>Descrição</th><th>Valor</th><th>Duração</th><th>Ações</th></tr></thead>
            <tbody>
            <?php foreach ($planos as $p): ?>
                <tr>
                    <td><?= $p->id_plano ?></td>
                    <td><?= htmlspecialchars($p->nome_plano) ?></td>
                    <td><?= htmlspecialchars($p->descricao) ?></td>
                    <td>R$ <?= number_format($p->valor, 2, ',', '.') ?></td>
                    <td><?= $p->duracao_meses ?> mês(es)</td>
                    <td>
                        <a href="index.php?id=<?= $p->id_plano ?>" class="btn btn-sm btn-outline-warning btn-action"><i class="bi bi-pencil"></i></a>
                        <a href="excluir.php?id=<?= $p->id_plano ?>" class="btn btn-sm btn-outline-danger btn-action"
                           onclick="return confirm('Excluir plano?')"><i class="bi bi-trash"></i></a>
                    </td>
                </tr>
            <?php endforeach; ?>
            <?php if (empty($planos)): ?><tr><td colspan="6" class="text-center text-muted py-3">Nenhum plano cadastrado.</td></tr><?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php include '../layout/footer.php'; ?>
