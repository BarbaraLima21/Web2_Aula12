<?php
require 'conexao.php';
$msg = isset($_GET['cadastro']) ? 'Usuário cadastrado!' : '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    post();
    $email = trim($_POST['email'] ?? '');
    $senha = hash('sha256', $_POST['senha'] ?? '');
    $stm = $conexao->prepare('SELECT * FROM usuarios WHERE email = ? AND senha = ?');
    $stm->execute([$email,$senha]);
    $usuario = $stm->fetch(PDO::FETCH_ASSOC);
    if ($usuario) {
        session_regenerate_id(true);
        $_SESSION['id_usuario'] = $usuario['id'];
        $_SESSION['nome'] = $usuario['nome'];
        $_SESSION['tipo'] = $usuario['tipo'];
        $_SESSION['token'] = bin2hex(random_bytes(32));
        inicio();
    }
    $msg = 'E-mail ou senha incorretos!';
}
topo('Login');
echo h($msg);
?>
<form method="post">
    <?php token(); ?>
    E-mail: <input type="email" name="email" required><br>
    Senha: <input type="password" name="senha" required><br>
    <button>Entrar</button>
</form>
<a href="cadastro.php">Cadastrar</a>
