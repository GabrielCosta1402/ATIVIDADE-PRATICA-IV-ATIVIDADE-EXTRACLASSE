<?php
session_start();
if (empty($_SESSION['usuario_id'])) {
    header("Location: login.php");
    exit;
}

$titulo_pagina = "Minhas tarefas";
require_once __DIR__ . "/includes/conexao.php";
require_once __DIR__ . "/includes/header.php";
require_once __DIR__ . "/includes/navbar.php";

$usuario_id = $_SESSION['usuario_id'];

$status = $_GET['status'] ?? '';
$busca  = trim($_GET['busca'] ?? '');

if ($busca !== '') {
    $sql = "SELECT id, titulo, descricao, concluida, data_criacao
            FROM tarefas
            WHERE usuario_id = ? AND descricao LIKE CONCAT('%', ?, '%')
            ORDER BY data_criacao DESC";
    $params = [$usuario_id, $busca];

} elseif ($status !== '') {
    $sql = "SELECT id, titulo, descricao, concluida, data_criacao
            FROM tarefas
            WHERE usuario_id = ? AND concluida = ?
            ORDER BY data_criacao DESC";
    $params = [$usuario_id, $status];

} else {
    $sql = "SELECT id, titulo, descricao, concluida, data_criacao
            FROM tarefas
            WHERE usuario_id = ?
            ORDER BY data_criacao DESC";
    $params = [$usuario_id];
}

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$tarefas = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<main>
    <h2>Minhas tarefas</h2>

    <p>
        <a class="btn" href="adicionar_tarefa.php">Nova tarefa</a>
    </p>

    <form method="get">
        <div class="form-group">
            <label>Buscar na descrição</label>
            <input type="text" name="busca" value="<?php echo htmlspecialchars($busca); ?>">
        </div>

        <div class="form-group">
            <label>Status</label>
            <select name="status">
                <option value="">Todos</option>
                <option value="0" <?php if ($status === '0') echo 'selected'; ?>>Pendentes</option>
                <option value="1" <?php if ($status === '1') echo 'selected'; ?>>Concluídas</option>
            </select>
        </div>

        <button type="submit" class="btn">Filtrar</button>
        <a href="tarefas.php" class="btn btn-secondary">Limpar</a>
    </form>

    <?php if (empty($tarefas)): ?>
        <p>Não foram encontradas tarefas.</p>
    <?php else: ?>
        <table>
            <thead>
                <tr>
                    <th>Título</th>
                    <th>Descrição</th>
                    <th>Status</th>
                    <th>Data criação</th>
                    <th>Ações</th>
                </tr>
            </thead>
            <tbody>
            <?php foreach ($tarefas as $t): ?>
                <tr>
                    <td><?php echo htmlspecialchars($t['titulo']); ?></td>
                    <td><?php echo nl2br(htmlspecialchars($t['descricao'])); ?></td>
                    <td>
                        <?php if ($t['concluida']): ?>
                            <span class="badge badge-success">Concluída</span>
                        <?php else: ?>
                            <span class="badge badge-warning">Pendente</span>
                        <?php endif; ?>
                    </td>
                    <td><?php echo htmlspecialchars($t['data_criacao']); ?></td>
                    <td>
                        <?php if (!$t['concluida']): ?>
                            <a class="btn btn-success"
                               href="marcar_concluida.php?id=<?php echo $t['id']; ?>">Concluir</a>
                        <?php endif; ?>
                        <a class="btn btn-warning"
                           href="editar_tarefa.php?id=<?php echo $t['id']; ?>">Editar</a>
                        <a class="btn btn-danger"
                           href="excluir_tarefa.php?id=<?php echo $t['id']; ?>"
                           onclick="return confirm('Tem certeza que deseja excluir esta tarefa?');">
                           Excluir
                        </a>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
</main>

<?php require_once __DIR__ . "/includes/footer.php"; ?>
