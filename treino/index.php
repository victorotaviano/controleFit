<?php
include '../sessao.php';
include '../conexao.php';

$titulo = 'Treinos';
$pagina = 'treinos';
$base   = '../';

$treinos = $conexao->query("
    SELECT t.*, a.nome AS nome_aluno, p.nome AS nome_professor
    FROM treinos t
    JOIN alunos a ON t.id_aluno = a.id_aluno
    JOIN professores p ON t.id_professor = p.id_professor
    ORDER BY t.data_treino DESC
")->fetchAll(PDO::FETCH_OBJ);

$alunos     = $conexao->query("SELECT id_aluno, nome FROM alunos ORDER BY nome")->fetchAll(PDO::FETCH_OBJ);
$professores = $conexao->query("SELECT id_professor, nome FROM professores ORDER BY nome")->fetchAll(PDO::FETCH_OBJ);

$treino = null;
$id     = isset($_GET['id']) ? (int)$_GET['id'] : null;
if ($id) {
    $s = $conexao->prepare("SELECT * FROM treinos WHERE id_treino = :id");
    $s->bindParam(':id', $id);
    $s->execute();
    $treino = $s->fetch(PDO::FETCH_OBJ);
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
    <div class="card-header"><i class="bi bi-clipboard2-pulse me-2 text-primary"></i><?= $treino ? 'Editar Treino' : 'Novo Treino' ?></div>
    <div class="card-body">
        <form action="<?= $treino ? 'editar.php' : 'inserir.php' ?>" method="get">
            <?php if ($treino): ?><input type="hidden" name="id" value="<?= $treino->id_treino ?>"><?php endif; ?>
            <div class="row g-3">
                <div class="col-md-4">
                    <label class="form-label fw-semibold">Aluno</label>
                    <select name="id_aluno" class="form-select" required>
                        <option value="">Selecione o aluno...</option>
                        <?php foreach ($alunos as $a): ?>
                            <option value="<?= $a->id_aluno ?>" <?= ($treino && $treino->id_aluno == $a->id_aluno) ? 'selected' : '' ?>>
                                <?= htmlspecialchars($a->nome) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-semibold">Professor</label>
                    <select name="id_professor" class="form-select" required>
                        <option value="">Selecione o professor...</option>
                        <?php foreach ($professores as $p): ?>
                            <option value="<?= $p->id_professor ?>" <?= ($treino && $treino->id_professor == $p->id_professor) ? 'selected' : '' ?>>
                                <?= htmlspecialchars($p->nome) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-2">
                    <label class="form-label fw-semibold">Data do Treino</label>
                    <input type="date" name="data_treino" class="form-control" required value="<?= $treino->data_treino ?? '' ?>">
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Descrição do Treino</label>
                    <textarea name="descricao" class="form-control" rows="3" required><?= htmlspecialchars($treino->descricao ?? '') ?></textarea>
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Observações</label>
                    <textarea name="observacoes" class="form-control" rows="3"><?= htmlspecialchars($treino->observacoes ?? '') ?></textarea>
                </div>
            </div>
            <div class="mt-3 d-flex gap-2">
                <button type="submit" class="btn btn-primary"><i class="bi bi-check-lg me-1"></i> Salvar</button>
                <?php if ($treino): ?><a href="index.php" class="btn btn-outline-secondary">Cancelar</a><?php endif; ?>
            </div>
        </form>
    </div>
</div>

<div class="card">
    <div class="card-header"><i class="bi bi-clipboard2-pulse me-2 text-primary"></i>Lista de Treinos</div>
    <div class="card-body p-0">
        <table class="table table-hover mb-0">
            <thead class="table-light"><tr><th>ID</th><th>Aluno</th><th>Professor</th><th>Data</th><th>Descrição</th><th>Ações</th></tr></thead>
            <tbody>
            <?php foreach ($treinos as $t): ?>
                <tr>
                    <td><?= $t->id_treino ?></td>
                    <td><?= htmlspecialchars($t->nome_aluno) ?></td>
                    <td><?= htmlspecialchars($t->nome_professor) ?></td>
                    <td><?= date('d/m/Y', strtotime($t->data_treino)) ?></td>
                    <td><?= htmlspecialchars(mb_substr($t->descricao, 0, 60)) ?>...</td>
                    <td>
                        <a href="index.php?id=<?= $t->id_treino ?>" class="btn btn-sm btn-outline-warning btn-action"><i class="bi bi-pencil"></i></a>
                        <a href="excluir.php?id=<?= $t->id_treino ?>" class="btn btn-sm btn-outline-danger btn-action"
                           onclick="return confirm('Excluir treino?')"><i class="bi bi-trash"></i></a>
                    </td>
                </tr>
            <?php endforeach; ?>
            <?php if (empty($treinos)): ?><tr><td colspan="6" class="text-center text-muted py-3">Nenhum treino cadastrado.</td></tr><?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php include '../layout/footer.php'; ?>
