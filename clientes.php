<?php
// Exibe erros (remova em produção)
ini_set('display_errors', 1);
error_reporting(E_ALL);

require __DIR__ . '/db.php';

$action = $_GET['action'] ?? 'list';
$clienteEditar = null;

// ========== PROCESSAMENTO DE FORMULÁRIOS ==========
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['action']) && $_POST['action'] === 'save') {
        // Cadastrar novo cliente
        $nome = strtoupper(trim($_POST['nome']));
        $email = trim($_POST['email']);
        if (!empty($nome)) {
            $stmt = $pdo->prepare("INSERT INTO clientes (nome, email) VALUES (:nome, :email)");
            $stmt->execute(['nome' => $nome, 'email' => $email]);
        }
        header('Location: clientes.php');
        exit;

    } elseif (isset($_POST['action']) && $_POST['action'] === 'update') {
        // Atualizar cliente existente
        $id = $_POST['id'];
        $nome = strtoupper(trim($_POST['nome']));
        $email = trim($_POST['email']);
        $stmt = $pdo->prepare("UPDATE clientes SET nome = :nome, email = :email WHERE id = :id");
        $stmt->execute(['nome' => $nome, 'email' => $email, 'id' => $id]);
        header('Location: clientes.php');
        exit;
    }
}

// ========== EXCLUSÃO ==========
if ($action === 'delete' && isset($_GET['id'])) {
    $stmt = $pdo->prepare("DELETE FROM clientes WHERE id = :id");
    $stmt->execute(['id' => $_GET['id']]);
    header('Location: clientes.php');
    exit;
}

// ========== CARREGAR DADOS PARA EDIÇÃO ==========
if ($action === 'edit' && isset($_GET['id'])) {
    $stmt = $pdo->prepare("SELECT * FROM clientes WHERE id = :id");
    $stmt->execute(['id' => $_GET['id']]);
    $clienteEditar = $stmt->fetch();
}

// ========== LISTAR TODOS ==========
$clientes = $pdo->query("SELECT * FROM clientes ORDER BY id")->fetchAll();
?>

<?php include __DIR__ . '/views/header.php'; ?>
<?php include __DIR__ . '/views/nav.php'; ?>

<div class="container mt-4">
    <!-- FORMULÁRIO UNIFICADO (CADASTRO / EDIÇÃO) -->
    <div class="card shadow-sm mb-4">
        <div class="card-body">
            <h5 class="mb-3"><?= $clienteEditar ? '✏️ Editar Cliente' : '➕ Novo Cliente' ?></h5>
            <form method="POST">
                <?php if ($clienteEditar): ?>
                    <input type="hidden" name="action" value="update">
                    <input type="hidden" name="id" value="<?= $clienteEditar['id'] ?>">
                <?php else: ?>
                    <input type="hidden" name="action" value="save">
                <?php endif; ?>

                <div class="mb-3">
                    <label class="form-label">Nome</label>
                    <input type="text" name="nome" class="form-control form-control-lg" required
                           value="<?= $clienteEditar ? htmlspecialchars($clienteEditar['nome']) : '' ?>">
                </div>
                <div class="mb-3">
                    <label class="form-label">E-mail</label>
                    <input type="email" name="email" class="form-control form-control-lg" required
                           value="<?= $clienteEditar ? htmlspecialchars($clienteEditar['email']) : '' ?>">
                </div>
                <div class="d-grid">
                    <button class="btn btn-<?= $clienteEditar ? 'success' : 'primary' ?>">
                        <?= $clienteEditar ? 'Atualizar' : 'Salvar' ?>
                    </button>
                    <?php if ($clienteEditar): ?>
                        <a href="clientes.php" class="btn btn-secondary mt-2">Cancelar</a>
                    <?php endif; ?>
                </div>
            </form>
        </div>
    </div>

    <!-- LISTAGEM -->
    <h4 class="mb-3">👥 Clientes</h4>

    <!-- DESKTOP -->
    <div class="d-none d-md-block">
        <table class="table table-bordered table-hover">
            <thead class="table-dark">
                <tr><th>ID</th><th>Nome</th><th>E-mail</th><th width="160">Ações</th></tr>
            </thead>
            <tbody>
                <?php foreach ($clientes as $cli): ?>
                    <tr>
                        <td><?= $cli['id'] ?></td>
                        <td><?= htmlspecialchars($cli['nome']) ?></td>
                        <td><?= htmlspecialchars($cli['email']) ?></td>
                        <td>
                            <a href="clientes.php?action=edit&id=<?= $cli['id'] ?>" class="btn btn-warning btn-sm">✏️</a>
                            <a href="clientes.php?action=delete&id=<?= $cli['id'] ?>" class="btn btn-danger btn-sm"
                               onclick="return confirm('Deseja excluir este cliente?')">🗑️</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>

    <!-- MOBILE -->
    <div class="d-md-none">
        <?php foreach ($clientes as $cli): ?>
            <div class="card mb-3 shadow-sm">
                <div class="card-body">
                    <h5><?= htmlspecialchars($cli['nome']) ?></h5>
                    <p class="text-muted">ID: <?= $cli['id'] ?><br>E-mail: <?= htmlspecialchars($cli['email']) ?></p>
                    <div class="d-grid gap-2">
                        <a href="clientes.php?action=edit&id=<?= $cli['id'] ?>" class="btn btn-warning btn-sm">✏️ Editar</a>
                        <a href="clientes.php?action=delete&id=<?= $cli['id'] ?>" class="btn btn-danger btn-sm"
                           onclick="return confirm('Deseja excluir este cliente?')">❌ Excluir</a>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</div>

<?php include __DIR__ . '/views/footer.php'; ?>