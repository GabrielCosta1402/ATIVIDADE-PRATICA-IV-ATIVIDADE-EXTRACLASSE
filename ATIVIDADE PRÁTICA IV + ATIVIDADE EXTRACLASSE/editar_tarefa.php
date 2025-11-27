<?php
session_start();
if (empty($_SESSION['usuario_id'])) {
    header("Location: login.php");
    exit;
}

$titulo_pagina = "Editar tarefa";
require_once __DIR__ . "/includes/conexao.php";
require_once __DIR__ . "/includes/header.php";
require_once __DIR__ . "/includes/navbar.php";

if (!isset($_GET['id'])) {
    header("Location: tarefas.php");
    exit;
}

$id = (int) $_GET['id'];

$sql = "SELECT * FROM tarefas WHERE id = ? AND usuario_id = ?";
$stmt = $pdo->prepare($sql);
$stmt->execute([$id, $_SESSION['usuario_id']]);
$tarefa = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$tarefa) {
    header("Location: tarefas.php");
    exit;
}

$erro = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $titulo = trim($_POST["titulo"] ?? "");
    $descricao = trim($_POST["descricao"] ?? "");

    if ($titulo === "") {
        $erro = "O título é obrigatório.";
    } else {
        $sql = "UPDATE tarefas
                SET titulo = ?, descricao = ?
                WHERE id = ? AND usuario_id = ?";
        $stmt = $pdo->prepare($sql);
        if ($stmt->execute([$titulo, $descricao, $id, $_SESSION['usuario_id']])) {
            header("Location: tarefas.php");
            exit;
        } else {
            $erro = "Erro ao atualizar tarefa.";
        }
    }
}
?>

<main>
    <h2>Editar tarefa</h2>

    <?php if ($erro): ?>
        <div class="alert alert-danger"><?php echo htmlspecialchars($erro); ?></div>
    <?php endif; ?>

    <form method="post">
        <div class="form-group">
            <label>Título</label>
            <input type="text" name="titulo"
                   value="<?php echo htmlspecialchars($tarefa['titulo']); ?>" required>
        </div>

        <div class="form-group">
            <label>Descrição</label>
            <textarea name="descricao" rows="4"><?php
                echo htmlspecialchars($tarefa['descricao']);
            ?></textarea>
        </div>

        <button type="submit" class="btn">Salvar</button>
        <a href="tarefas.php" class="btn btn-secondary">Cancelar</a>
    </form>
</main>

<?php require_once __DIR__ . "/includes/footer.php"; ?>
