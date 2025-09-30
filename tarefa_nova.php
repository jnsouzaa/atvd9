<?php
require_once 'header.php'; // Inclui o cabeçalho e a verificação de login

$titulo = $descricao = $prazo = '';
$error = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $titulo = trim($_POST['titulo']);
    $descricao = trim($_POST['descricao']);
    $prazo = $_POST['prazo'];
    $user_id = $_SESSION['user_id'];

    if (empty($titulo)) {
        $error = "O título da tarefa é obrigatório.";
    } else {
        $sql = "INSERT INTO tarefas (user_id, titulo, descricao, prazo) VALUES (?, ?, ?, ?)";
        $stmt = mysqli_prepare($conn, $sql);
        
        // Se o prazo estiver vazio, insere NULL no banco
        $prazo_final = empty($prazo) ? null : $prazo;

        mysqli_stmt_bind_param($stmt, "isss", $user_id, $titulo, $descricao, $prazo_final);

        if (mysqli_stmt_execute($stmt)) {
            redirect('tarefas.php');
        } else {
            $error = "Erro ao criar a tarefa. Tente novamente.";
        }
        mysqli_stmt_close($stmt);
    }
}
?>

<style>
    /* Estilos para o formulário */
    .form-tarefa { max-width: 600px; }
    .form-group { margin-bottom: 15px; }
    label { display: block; margin-bottom: 5px; }
    input[type="text"], input[type="date"], textarea { width: 100%; padding: 8px; box-sizing: border-box; }
    textarea { height: 100px; }
    .btn { padding: 10px 15px; background-color: #28a745; color: white; border: none; cursor: pointer; }
    .error { color: red; }
</style>

<h2>Criar Nova Tarefa</h2>

<?php if ($error): ?>
    <p class="error"><?php echo $error; ?></p>
<?php endif; ?>

<form action="tarefa_nova.php" method="post" class="form-tarefa">
    <div class="form-group">
        <label for="titulo">Título (obrigatório)</label>
        <input type="text" name="titulo" id="titulo" value="<?php echo htmlspecialchars($titulo); ?>" required>
    </div>
    <div class="form-group">
        <label for="descricao">Descrição</label>
        <textarea name="descricao" id="descricao"><?php echo htmlspecialchars($descricao); ?></textarea>
    </div>
    <div class="form-group">
        <label for="prazo">Prazo</label>
        <input type="date" name="prazo" id="prazo" value="<?php echo htmlspecialchars($prazo); ?>">
    </div>
    <div class="form-group">
        <button type="submit" class="btn">Salvar Tarefa</button>
    </div>
</form>

<?php require_once 'footer.php'; ?>