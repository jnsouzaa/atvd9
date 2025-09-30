<?php
// Este arquivo será incluído no topo das páginas protegidas.
// Ele verifica se o usuário está logado.
require_once 'db.php';

if (!isset($_SESSION['user_id'])) {
    // Se não houver sessão de usuário, redireciona para o login.
    redirect('login.php');
}

// Pega o nome do arquivo atual para destacar o link no menu
$pagina_atual = basename($_SERVER['PHP_SELF']);
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Minhas Tarefas</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="navbar">
        <a href="tarefas.php" class="<?php echo ($pagina_atual == 'tarefas.php') ? 'active' : ''; ?>">Minhas Tarefas</a>
        <a href="tarefa_nova.php" class="<?php echo ($pagina_atual == 'tarefa_nova.php') ? 'active' : ''; ?>">Nova Tarefa</a>
        <a href="logout.php" class="logout">Sair</a>
    </div>

    <div class="container">
        <div class="welcome">
            <h3>Olá, <?php echo htmlspecialchars($_SESSION['user_name']); ?>!</h3>
        </div>