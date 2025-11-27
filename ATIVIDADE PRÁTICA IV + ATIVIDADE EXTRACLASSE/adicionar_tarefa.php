<?php
session_start();
if (empty($_SESSION['usuario_id'])) {
    header("Location: login.php");
    exit;
}

$titulo_pagina = "Nova tarefa";
require_once __DIR__ . "/includes/conexao.php";
require_once __DIR__ . "/includes/header.php";
require_once __DIR__ . "/includes/navbar.php";

$erro = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $titulo = trim($_POST["titulo"] ?? "");
    $descricao = trim($_POST["descricao"] ?? "");

    if ($titulo === "") {
        $erro = "O título da tarefa é obrigatório.";
    } else {
        $sql = "INSERT INTO tarefas (usuario_id, titulo, descricao)
                VALUES (?, ?, ?)";
        $stmt = $pdo->prepare($sql);

        if ($stmt->execute([$_SESSION['usuario_id'], $titulo, $descricao])) {
            header("Location: tarefas.php");
            exit;
        } else {
            $erro = "Erro ao inserir tarefa.";
        }
    }
}
?>

<main>
    <h2>Nova tarefa</h2>

    <?php if ($erro): ?>
        <div class="alert alert-danger"><?php echo htmlspecialchars($erro); ?></div>
    <?php endif; ?>

    <form method="post">
        <div class="form-group">
            <label>Título</label>
            <input type="text" name="titulo" required>
        </div>

        <div class="form-group">
            <label>Descrição</label>
            <textarea name="descricao" rows="4"></textarea>
        </div>

        <button type="submit" class="btn">Salvar</button>
        <a href="tarefas.php" class="btn btn-secondary">Cancelar</a>
    </form>
</main>

<?php require_once __DIR__ . "/includes/footer.php"; ?>
