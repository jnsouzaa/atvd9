<?php
require_once 'header.php'; // Inclui o cabeçalho e a verificação de login

$user_id = $_SESSION['user_id'];
$tarefa_id = null;
$tarefa = null;
$error = '';

// PARTE 1: Processar o formulário quando ele for enviado (UPDATE)
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Pegar os dados do formulário
    $tarefa_id = $_POST['id_tarefa'];
    $titulo = trim($_POST['titulo']);
    $descricao = trim($_POST['descricao']);
    $prazo = $_POST['prazo'];

    // Validação simples
    if (empty($titulo)) {
        $error = "O título da tarefa é obrigatório.";
    } else {
        // Query para ATUALIZAR a tarefa
        // A CONDIÇÃO "AND user_id = ?" É A MAIS IMPORTANTE PARA A SEGURANÇA!
        // Ela garante que um usuário só pode editar as suas próprias tarefas.
        $sql = "UPDATE tarefas SET titulo = ?, descricao = ?, prazo = ? WHERE id = ? AND user_id = ?";
        $stmt = mysqli_prepare($conn, $sql);

        $prazo_final = empty($prazo) ? null : $prazo;
        
        mysqli_stmt_bind_param($stmt, "sssii", $titulo, $descricao, $prazo_final, $tarefa_id, $user_id);

        if (mysqli_stmt_execute($stmt)) {
            // Se a atualização deu certo, redireciona para a lista
            redirect('tarefas.php');
        } else {
            $error = "Erro ao atualizar a tarefa. Tente novamente.";
        }
        mysqli_stmt_close($stmt);
    }
}

// PARTE 2: Buscar os dados da tarefa para preencher o formulário (SELECT)
// Verifica se um ID foi passado pela URL
if (isset($_GET['id'])) {
    $tarefa_id = $_GET['id'];

    // Prepara a consulta para buscar a tarefa
    // Novamente, a verificação do user_id é crucial!
    $sql = "SELECT titulo, descricao, prazo FROM tarefas WHERE id = ? AND user_id = ?";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "ii", $tarefa_id, $user_id);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $tarefa = mysqli_fetch_assoc($result);
    mysqli_stmt_close($stmt);

    // Se a tarefa não for encontrada (ID inválido ou não pertence ao usuário), exibe um erro
    if (!$tarefa) {
        echo "<p>Tarefa não encontrada ou não pertence a você.</p>";
        require_once 'footer.php';
        exit(); // Interrompe o script
    }
} else if ($_SERVER["REQUEST_METHOD"] != "POST") {
    // Se nenhum ID foi passado e não é um POST, é um acesso inválido.
    echo "<p>ID da tarefa não especificado.</p>";
    require_once 'footer.php';
    exit();
}
?>

<style>
    /* Estilos para o formulário (pode usar o mesmo de tarefa_nova.php) */
    .form-tarefa { max-width: 600px; }
    .form-group { margin-bottom: 15px; }
    label { display: block; margin-bottom: 5px; }
    input[type="text"], input[type="date"], textarea { width: 100%; padding: 8px; box-sizing: border-box; }
    textarea { height: 100px; }
    .btn { padding: 10px 15px; background-color: #28a745; color: white; border: none; cursor: pointer; }
    .error { color: red; }
</style>

<h2>Editar Tarefa</h2>

<?php if ($error): ?>
    <p class="error"><?php echo $error; ?></p>
<?php endif; ?>

<form action="tarefa_editar.php" method="post" class="form-tarefa">
    <input type="hidden" name="id_tarefa" value="<?php echo $tarefa_id; ?>">

    <div class="form-group">
        <label for="titulo">Título (obrigatório)</label>
        <input type="text" name="titulo" id="titulo" value="<?php echo htmlspecialchars($tarefa['titulo']); ?>" required>
    </div>
    <div class="form-group">
        <label for="descricao">Descrição</label>
        <textarea name="descricao" id="descricao"><?php echo htmlspecialchars($tarefa['descricao']); ?></textarea>
    </div>
    <div class="form-group">
        <label for="prazo">Prazo</label>
        <input type="date" name="prazo" id="prazo" value="<?php echo htmlspecialchars($tarefa['prazo']); ?>">
    </div>
    <div class="form-group">
        <button type="submit" class="btn">Salvar Alterações</button>
    </div>
</form>

<?php require_once 'footer.php'; ?>