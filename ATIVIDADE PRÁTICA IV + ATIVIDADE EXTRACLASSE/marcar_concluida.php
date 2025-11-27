<?php
session_start();
if (empty($_SESSION['usuario_id'])) {
    header("Location: login.php");
    exit;
}
require_once __DIR__ . "/includes/conexao.php";

if (!isset($_GET['id'])) {
    header("Location: tarefas.php");
    exit;
}

$id = (int) $_GET['id'];

$sql = "UPDATE tarefas
        SET concluida = 1
        WHERE id = ? AND usuario_id = ?";
$stmt = $pdo->prepare($sql);
$stmt->execute([$id, $_SESSION['usuario_id']]);

header("Location: tarefas.php");
exit;
