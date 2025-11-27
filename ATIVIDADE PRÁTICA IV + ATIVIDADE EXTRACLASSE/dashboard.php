<?php
session_start();
if (empty($_SESSION['usuario_id'])) {
    header("Location: login.php");
    exit;
}

$titulo_pagina = "Dashboard";
require_once __DIR__ . "/includes/conexao.php";
require_once __DIR__ . "/includes/header.php";
require_once __DIR__ . "/includes/navbar.php";

$usuario_id = $_SESSION['usuario_id'];

$sqlPend = "SELECT COUNT(*) FROM tarefas WHERE usuario_id = ? AND concluida = 0";
$stmt = $pdo->prepare($sqlPend);
$stmt->execute([$usuario_id]);
$totalPendentes = (int)$stmt->fetchColumn();

$sqlConc = "SELECT COUNT(*) FROM tarefas WHERE usuario_id = ? AND concluida = 1";
$stmt = $pdo->prepare($sqlConc);
$stmt->execute([$usuario_id]);
$totalConcluidas = (int)$stmt->fetchColumn();

$sqlListaPend = "SELECT id, titulo, descricao, data_criacao
                 FROM tarefas
                 WHERE usuario_id = ? AND concluida = 0
                 ORDER BY data_criacao ASC";
$stmt = $pdo->prepare($sqlListaPend);
$stmt->execute([$usuario_id]);
$tarefasPendentes = $stmt->fetchAll(PDO::FETCH_ASSOC);

?>

<main>
    <h2>Dashboard</h2>

    <h3>Resumo geral</h3>

    <div style="max-width: 450px; margin-bottom: 20px;">
        <canvas id="graficoTarefas"></canvas>
    </div>

    <script>
        const ctx = document.getElementById('graficoTarefas').getContext('2d');

        new Chart(ctx, {
            type: 'bar',
            data: {
                labels: ['Pendentes', 'Concluídas'],
                datasets: [{
                    label: 'Quantidade de Tarefas',
                    data: [
                        <?php echo $totalPendentes; ?>,
                        <?php echo $totalConcluidas; ?>
                    ],
                    backgroundColor: ['#ffcc00', '#28a745'],
                }]
            },
            options: {
                responsive: true,
                scales: {
                    y: { beginAtZero: true }
                }
            }
        });
    </script>

    <h3>Tarefas pendentes</h3>

    <?php if (empty($tarefasPendentes)): ?>
        <p>Não há tarefas pendentes no momento.</p>
    <?php else: ?>

        <table>
            <thead>
            <tr>
                <th>Título</th>
                <th>Descrição</th>
                <th>Data</th>
                <th>Ação</th>
            </tr>
            </thead>
            <tbody>
            <?php foreach ($tarefasPendentes as $t): ?>
                <tr>
                    <td><?php echo htmlspecialchars($t['titulo']); ?></td>
                    <td><?php echo nl2br(htmlspecialchars($t['descricao'])); ?></td>
                    <td><?php echo htmlspecialchars($t['data_criacao']); ?></td>
                    <td>
                        <a class="btn btn-success"
                           href="marcar_concluida.php?id=<?php echo $t['id']; ?>">
                           Concluir
                        </a>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>

    <?php endif; ?>

</main>

<?php require_once __DIR__ . "/includes/footer.php"; ?>
