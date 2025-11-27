<nav>
    <?php if (!empty($_SESSION['usuario_id'])): ?>
        <span>Olá, <?php echo htmlspecialchars($_SESSION['usuario_nome']); ?> | </span>
        <a href="dashboard.php">Dashboard</a>
        <a href="tarefas.php">Minhas tarefas</a>
        <a href="logout.php">Sair</a>
    <?php else: ?>
        <a href="login.php">Login</a>
        <a href="registrar.php">Registrar</a>
    <?php endif; ?>
</nav>
