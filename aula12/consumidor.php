<?php
require 'conexao.php';
perfil('consumidor');
$msg = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    post();
    $dados = [];
    foreach (['largura','altura','profundidade','peso'] as $campo) {
        $valor = filter_var($_POST[$campo] ?? '', FILTER_VALIDATE_FLOAT);
        if ($valor === false || $valor < 0.01 || $valor > 99999999.99) { $msg = 'Informe medidas válidas!'; break; }
        $dados[] = $valor;
    }
    if ($msg === '') {
        $stm = $conexao->prepare("INSERT INTO entregas (id_consumidor,id_entregador,largura,altura,profundidade,peso,sensivel,status) VALUES (?,NULL,?,?,?,?,?,'disponivel')");
        $stm->execute(array_merge([$_SESSION['id_usuario']],$dados,[($_POST['sensivel'] ?? '') === '1' ? 1 : 0]));
        header('Location: minhas_solicitacoes.php'); exit;
    }
}
topo('Solicitar entrega');
echo h($msg);
?>
<form method="post">
    <?php token(); ?>
    Largura (cm): <input type="number" name="largura" min="0.01" step="0.01" required><br>
    Altura (cm): <input type="number" name="altura" min="0.01" step="0.01" required><br>
    Profundidade (cm): <input type="number" name="profundidade" min="0.01" step="0.01" required><br>
    Peso (kg): <input type="number" name="peso" min="0.01" step="0.01" required><br>
    Conteúdo sensível: <select name="sensivel"><option value="0">Não</option><option value="1">Sim</option></select><br>
    <button>Solicitar entrega</button>
</form>
<a href="minhas_solicitacoes.php">Minhas solicitações</a>
