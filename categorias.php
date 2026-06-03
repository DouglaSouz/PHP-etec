<?php
require 'db.php';

// Ação (padrão: listar)
$action = $_GET['action'] ?? 'list';

// Inicializa variáveis
$categoriaEditar = null;
$erro = '';

// Processa formulários
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if ($_POST['action'] === 'save') {
        $nome = strtoupper(trim($_POST['nome']));
        if (!empty($nome)) {
            $stmt = $pdo->prepare("INSERT INTO categorias (nome) VALUES (:nome)");
            $stmt->execute(['nome' => $nome]);
        }
    } elseif ($_POST['action'] === 'update') {
        $id = $_POST['id'];
        $nome = strtoupper(trim($_POST['nome']));
        $stmt = $pdo->prepare("UPDATE categorias SET nome = :nome WHERE id = :id");
        $stmt->execute(['nome' => $nome, 'id' => $id]);
    }
    header('Location: categorias.php');
    exit;
}

// Excluir via GET
if ($action === 'delete' && isset($_GET['id'])) {
    $stmt = $pdo->prepare("DELETE FROM categorias WHERE id = :id");
    $stmt->execute(['id' => $_GET['id']]);
    header('Location: categorias.php');
    exit;
}

// Editar (preenche formulário)
if ($action === 'edit' && isset($_GET['id'])) {
    $stmt = $pdo->prepare("SELECT * FROM categorias WHERE id = :id");
    $stmt->execute(['id' => $_GET['id']]);
    $categoriaEditar = $stmt->fetch();
}

// Listar todas
$categorias = $pdo->query("SELECT * FROM categorias ORDER BY id")->fetchAll();
?>

<?php include 'views/header.php'; ?>
<?php include 'views/nav.php'; ?>

<div class="container mt-4">
    <!-- FORMULÁRIO -->
    <div class="card shadow-sm mb-4">
        <div class="card-body">
            <h5 class="mb-3"><?= $categoriaEditar ? '✏️ Editar' : '➕ Nova' ?> Categoria</h5>
            <form method="POST">
                <?php if ($categoriaEditar): ?>
                    <input type="hidden" name="action" value="update">
                    <input type="hidden" name="id" value="<?= $categoriaEditar['id'] ?>">
                <?php else: ?>
                    <input type="hidden" name="action" value="save">
                <?php endif; ?>

                <div class="mb-3">
                    <label class="form-label">Nome</label>
                    <input type="text" name="nome" class="form-control form-control-lg" required
                           value="<?= $categoriaEditar ? htmlspecialchars($categoriaEditar['nome']) : '' ?>">
                </div>
                <div class="d-grid">
                    <button class="btn btn-<?= $categoriaEditar ? 'success' : 'primary' ?>">
                        <?= $categoriaEditar ? 'Atualizar' : 'Salvar' ?>
                    </button>
                    <?php if ($categoriaEditar): ?>
                        <a href="categorias.php" class="btn btn-secondary mt-2">Cancelar</a>
                    <?php endif; ?>
                </div>
            </form>
        </div>
    </div>

    <!-- LISTAGEM -->
    <h4 class="mb-3">📂 Categorias</h4>

    <!-- DESKTOP -->
    <div class="d-none d-md-block">
        <table class="table table-bordered table-hover">
            <thead class="table-dark">
                <tr><th>ID</th><th>Nome</th><th width="120">Ações</th></tr>
            </thead>
            <tbody>
                <?php foreach ($categorias as $cat): ?>
                    <tr>
                        <td><?= $cat['id'] ?></td>
                        <td><?= htmlspecialchars($cat['nome']) ?></td>
                        <td>
                            <a href="categorias.php?action=edit&id=<?= $cat['id'] ?>" class="btn btn-warning btn-sm">✏️</a>
                            <a href="categorias.php?action=delete&id=<?= $cat['id'] ?>" class="btn btn-danger btn-sm"
                               onclick="return confirm('Deseja excluir esta categoria?')">🗑️</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>

    <!-- MOBILE -->
    <div class="d-md-none">
        <?php foreach ($categorias as $cat): ?>
            <div class="card mb-3 shadow-sm">
                <div class="card-body">
                    <h5 class="card-title"><?= htmlspecialchars($cat['nome']) ?></h5>
                    <p class="text-muted">ID: <?= $cat['id'] ?></p>
                    <div class="d-grid gap-2">
                        <a href="categorias.php?action=edit&id=<?= $cat['id'] ?>" class="btn btn-warning btn-sm">✏️</a>
                        <a href="categorias.php?action=delete&id=<?= $cat['id'] ?>" class="btn btn-danger btn-sm"
                           onclick="return confirm('Deseja excluir esta categoria?')">❌ Excluir</a>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</div>

<?php include 'views/footer.php'; ?>