<?php
require 'db.php';

$action = $_GET['action'] ?? 'list';
$funcionarioEditar = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if ($_POST['action'] === 'save') {
        $nome = strtoupper(trim($_POST['nome']));
        $email = trim($_POST['email']);
        $cargo = strtoupper(trim($_POST['cargo']));
        $stmt = $pdo->prepare("INSERT INTO funcionarios (nome, email, cargo) VALUES (:nome, :email, :cargo)");
        $stmt->execute(['nome' => $nome, 'email' => $email, 'cargo' => $cargo]);
    } elseif ($_POST['action'] === 'update') {
        $id = $_POST['id'];
        $nome = strtoupper(trim($_POST['nome']));
        $email = trim($_POST['email']);
        $cargo = strtoupper(trim($_POST['cargo']));
        $stmt = $pdo->prepare("UPDATE funcionarios SET nome = :nome, email = :email, cargo = :cargo WHERE id = :id");
        $stmt->execute(['nome' => $nome, 'email' => $email, 'cargo' => $cargo, 'id' => $id]);
    }
    header('Location: funcionarios.php');
    exit;
}

if ($action === 'delete' && isset($_GET['id'])) {
    $stmt = $pdo->prepare("DELETE FROM funcionarios WHERE id = :id");
    $stmt->execute(['id' => $_GET['id']]);
    header('Location: funcionarios.php');
    exit;
}

if ($action === 'edit' && isset($_GET['id'])) {
    $stmt = $pdo->prepare("SELECT * FROM funcionarios WHERE id = :id");
    $stmt->execute(['id' => $_GET['id']]);
    $funcionarioEditar = $stmt->fetch();
}

$funcionarios = $pdo->query("SELECT * FROM funcionarios ORDER BY id")->fetchAll();
?>

<?php include 'views/header.php'; ?>
<?php include 'views/nav.php'; ?>

<div class="container mt-4">
    <!-- FORMULÁRIO -->
    <div class="card shadow-sm mb-4">
        <div class="card-body">
            <h5 class="mb-3"><?= $funcionarioEditar ? '✏️ Editar' : '➕ Novo' ?> Funcionário</h5>
            <form method="POST">
                <?php if ($funcionarioEditar): ?>
                    <input type="hidden" name="action" value="update">
                    <input type="hidden" name="id" value="<?= $funcionarioEditar['id'] ?>">
                <?php else: ?>
                    <input type="hidden" name="action" value="save">
                <?php endif; ?>

                <div class="mb-3">
                    <label class="form-label">Nome</label>
                    <input type="text" name="nome" class="form-control form-control-lg" required
                           value="<?= $funcionarioEditar ? htmlspecialchars($funcionarioEditar['nome']) : '' ?>">
                </div>
                <div class="mb-3">
                    <label class="form-label">E-mail</label>
                    <input type="email" name="email" class="form-control form-control-lg" required
                           value="<?= $funcionarioEditar ? htmlspecialchars($funcionarioEditar['email']) : '' ?>">
                </div>
                <div class="mb-3">
                    <label class="form-label">Cargo</label>
                    <input type="text" name="cargo" class="form-control form-control-lg" required
                           value="<?= $funcionarioEditar ? htmlspecialchars($funcionarioEditar['cargo']) : '' ?>">
                </div>
                <div class="d-grid">
                    <button class="btn btn-<?= $funcionarioEditar ? 'success' : 'primary' ?>">
                        <?= $funcionarioEditar ? 'Atualizar' : 'Salvar' ?>
                    </button>
                    <?php if ($funcionarioEditar): ?>
                        <a href="funcionarios.php" class="btn btn-secondary mt-2">Cancelar</a>
                    <?php endif; ?>
                </div>
            </form>
        </div>
    </div>

    <!-- LISTAGEM -->
    <h4 class="mb-3">👷 Funcionários</h4>

    <!-- DESKTOP -->
    <div class="d-none d-md-block">
        <table class="table table-bordered table-hover">
            <thead class="table-dark">
                <tr><th>ID</th><th>Nome</th><th>E-mail</th><th>Cargo</th><th width="160">Ações</th></tr>
            </thead>
            <tbody>
                <?php foreach ($funcionarios as $fun): ?>
                    <tr>
                        <td><?= $fun['id'] ?></td>
                        <td><?= htmlspecialchars($fun['nome']) ?></td>
                        <td><?= htmlspecialchars($fun['email']) ?></td>
                        <td><?= htmlspecialchars($fun['cargo']) ?></td>
                        <td>
                            <a href="funcionarios.php?action=edit&id=<?= $fun['id'] ?>" class="btn btn-warning btn-sm">✏️</a>
                            <a href="funcionarios.php?action=delete&id=<?= $fun['id'] ?>" class="btn btn-danger btn-sm"
                               onclick="return confirm('Deseja excluir este funcionário?')">🗑️</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>

    <!-- MOBILE -->
    <div class="d-md-none">
        <?php foreach ($funcionarios as $fun): ?>
            <div class="card mb-3 shadow-sm">
                <div class="card-body">
                    <h5><?= htmlspecialchars($fun['nome']) ?></h5>
                    <p>ID: <?= $fun['id'] ?><br>E-mail: <?= htmlspecialchars($fun['email']) ?><br>Cargo: <?= htmlspecialchars($fun['cargo']) ?></p>
                    <div class="d-grid gap-2">
                        <a href="funcionarios.php?action=edit&id=<?= $fun['id'] ?>" class="btn btn-warning btn-sm">✏️ Editar</a>
                        <a href="funcionarios.php?action=delete&id=<?= $fun['id'] ?>" class="btn btn-danger btn-sm"
                           onclick="return confirm('Deseja excluir este funcionário?')">❌ Excluir</a>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</div>

<?php include 'views/footer.php'; ?>