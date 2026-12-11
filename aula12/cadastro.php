<?php
require 'conexao.php';
$msg = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    post();
    $nome = trim($_POST['nome'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $senha = $_POST['senha'] ?? '';
    $tipo = $_POST['tipo'] ?? '';
    if ($nome === '' || !filter_var($email, FILTER_VALIDATE_EMAIL) || $senha === '' || !in_array($tipo, ['consumidor','entregador'], true)) {
        $msg = 'Preencha os dados corretamente!';
    } else {
        $senha = hash('sha256', $senha);
        try {
            $stm = $conexao->prepare('INSERT INTO usuarios (nome,email,senha,tipo) VALUES (?,?,?,?)');
            $stm->execute([$nome,$email,$senha,$tipo]);
            header('Location: login.php?cadastro=ok'); exit;
        } catch (PDOException $e) {
            if ($e->getCode() !== '23000') { throw $e; }
            $msg = 'E-mail já cadastrado!';
        }
    }
}
topo('Cadastro');
echo h($msg);
?>
<form method="post">
    <?php token(); ?>
    Nome: <input name="nome" maxlength="200" required><br>
    E-mail: <input type="email" name="email" maxlength="200" required><br>
    Senha: <input type="password" name="senha" required><br>
    Perfil: <select name="tipo"><option value="consumidor">Consumidor</option><option value="entregador">Entregador</option></select><br>
    <button>Cadastrar</button>
</form>
<a href="login.php">Login</a>
