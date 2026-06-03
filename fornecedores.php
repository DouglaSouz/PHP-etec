<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

require __DIR__ . '/db.php';

$action = $_GET['action'] ?? 'list';
$fornecedorEditar = null;

// ========== PROCESSAMENTO DE FORMULÁRIOS ==========
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['action']) && $_POST['action'] === 'save') {
        $nome = strtoupper(trim($_POST['nome']));
        $telefone = trim($_POST['telefone']);
        if (!empty($nome)) {
            $stmt = $pdo->prepare("INSERT INTO fornecedores (nome, telefone) VALUES (:nome, :telefone)");
            $stmt->execute(['nome' => $nome, 'telefone' => $telefone]);
        }
        header('Location: fornecedores.php');
        exit;

    } elseif (isset($_POST['action']) && $_POST['action'] === 'update') {
        $id = $_POST['id'];
        $nome = strtoupper(trim($_POST['nome']));
        $telefone = trim($_POST['telefone']);
        $stmt = $pdo->prepare("UPDATE fornecedores SET nome = :nome, telefone = :telefone WHERE id = :id");
        $stmt->execute(['nome' => $nome, 'telefone' => $telefone, 'id' => $id]);
        header('Location: fornecedores.php');
        exit;
    }
}

// ========== EXCLUSÃO ==========
if ($action === 'delete' && isset($_GET['id'])) {
    $stmt = $pdo->prepare("DELETE FROM fornecedores WHERE id = :id");
    $stmt->execute(['id' => $_GET['id']]);
    header('Location: fornecedores.php');
    exit;
}

// ========== CARREGAR PARA EDIÇÃO ==========
if ($action === 'edit' && isset($_GET['id'])) {
    $stmt = $pdo->prepare("SELECT * FROM fornecedores WHERE id = :id");
    $stmt->execute(['id' => $_GET['id']]);
    $fornecedorEditar = $stmt->fetch();
}

// ========== LISTAR TODOS ==========
$fornecedores = $pdo->query("SELECT * FROM fornecedores ORDER BY id")->fetchAll();
?>

<?php include __DIR__ . '/views/header.php'; ?>
<?php include __DIR__ . '/views/nav.php'; ?>

<div class="container mt-4">
    <!-- FORMULÁRIO UNIFICADO -->
    <div class="card shadow-sm mb-4">
        <div class="card-body">
            <h5 class="mb-3"><?= $fornecedorEditar ? '✏️ Editar Fornecedor' : '➕ Novo Fornecedor' ?></h5>
            <form method="POST">
                <?php if ($fornecedorEditar): ?>
                    <input type="hidden" name="action" value="update">
                    <input type="hidden" name="id" value="<?= $fornecedorEditar['id'] ?>">
                <?php else: ?>
                    <input type="hidden" name="action" value="save">
                <?php endif; ?>

                <div class="mb-3">
                    <label class="form-label">Nome</label>
                    <input type="text" name="nome" class="form-control form-control-lg" required
                           value="<?= $fornecedorEditar ? htmlspecialchars($fornecedorEditar['nome']) : '' ?>">
                </div>
                <div class="mb-3">
                    <label class="form-label">Telefone</label>
                    <input type="text" name="telefone" class="form-control form-control-lg" required
                           value="<?= $fornecedorEditar ? htmlspecialchars($fornecedorEditar['telefone']) : '' ?>">
                </div>
                <div class="d-grid">
                    <button class="btn btn-<?= $fornecedorEditar ? 'success' : 'primary' ?>">
                        <?= $fornecedorEditar ? 'Atualizar' : 'Salvar' ?>
                    </button>
                    <?php if ($fornecedorEditar): ?>
                        <a href="fornecedores.php" class="btn btn-secondary mt-2">Cancelar</a>
                    <?php endif; ?>
                </div>
            </form>
        </div>
    </div>

    <!-- LISTAGEM -->
    <h4 class="mb-3">🚚 Fornecedores</h4>

    <!-- DESKTOP -->
    <div class="d-none d-md-block">
        <table class="table table-bordered table-hover">
            <thead class="table-dark">
                <tr><th>ID</th><th>Nome</th><th>Telefone</th><th width="160">Ações</th></tr>
            </thead>
            <tbody>
                <?php foreach ($fornecedores as $f): ?>
                    <tr>
                        <td><?= $f['id'] ?></td>
                        <td><?= htmlspecialchars($f['nome']) ?></td>
                        <td><?= htmlspecialchars($f['telefone']) ?></td>
                        <td>
                            <a href="fornecedores.php?action=edit&id=<?= $f['id'] ?>" class="btn btn-warning btn-sm">✏️</a>
                            <a href="fornecedores.php?action=delete&id=<?= $f['id'] ?>" class="btn btn-danger btn-sm"
                               onclick="return confirm('Deseja excluir este fornecedor?')">🗑️</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>

    <!-- MOBILE -->
    <div class="d-md-none">
        <?php foreach ($fornecedores as $f): ?>
            <div class="card mb-3 shadow-sm">
                <div class="card-body">
                    <h5><?= htmlspecialchars($f['nome']) ?></h5>
                    <p class="text-muted">ID: <?= $f['id'] ?><br>Tel: <?= htmlspecialchars($f['telefone']) ?></p>
                    <div class="d-grid gap-2">
                        <a href="fornecedores.php?action=edit&id=<?= $f['id'] ?>" class="btn btn-warning btn-sm">✏️ Editar</a>
                        <a href="fornecedores.php?action=delete&id=<?= $f['id'] ?>" class="btn btn-danger btn-sm"
                           onclick="return confirm('Deseja excluir este fornecedor?')">❌ Excluir</a>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</div>

<?php include __DIR__ . '/views/footer.php'; ?>