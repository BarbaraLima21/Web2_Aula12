<?php
require 'conexao.php';
perfil('gerente');
$msg = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    post();
    $id = (int)($_POST['id'] ?? 0);
    if (($_POST['acao'] ?? '') === 'cancelar') {
        $stm = $conexao->prepare("UPDATE entregas SET status = 'cancelado' WHERE id = ? AND status IN ('disponivel','em_rota')");
        $stm->execute([$id]);
        $msg = $stm->rowCount() ? 'Pedido cancelado!' : 'Não foi possível cancelar!';
    }
    if (($_POST['acao'] ?? '') === 'excluir') {
        $stm = $conexao->prepare('DELETE FROM entregas WHERE id = ?');
        $stm->execute([$id]);
        $msg = $stm->rowCount() ? 'Pedido excluído!' : 'Pedido não encontrado!';
    }
}
$status = $_GET['status'] ?? '';
$opcoes = ['disponivel','em_rota','entregue','cancelado'];
topo('Painel do gerente');
echo h($msg);
?>
<form method="get">
    Status: <select name="status">
        <option value="">Todos</option>
        <?php foreach ($opcoes as $opcao) { ?>
            <option value="<?= h($opcao) ?>" <?= $status === $opcao ? 'selected' : '' ?>><?= h($opcao) ?></option>
        <?php } ?>
    </select>
    <button>Filtrar</button>
</form><hr>
<?php
$sql = 'SELECT e.*,c.nome AS consumidor,t.nome AS entregador FROM entregas e JOIN usuarios c ON e.id_consumidor = c.id LEFT JOIN usuarios t ON e.id_entregador = t.id';
if (in_array($status,$opcoes,true)) {
    $stm = $conexao->prepare($sql.' WHERE e.status = ? ORDER BY e.id DESC');
    $stm->execute([$status]);
} else {
    $stm = $conexao->query($sql.' ORDER BY e.id DESC');
}
foreach ($stm->fetchAll(PDO::FETCH_ASSOC) as $e) {
    pacote($e);
    echo 'Consumidor: '.h($e['consumidor']).'<br>Entregador: '.h($e['entregador'] ?? 'Não atribuído').'<br>';
    ?>
    <form method="post">
        <?php token(); ?>
        <input type="hidden" name="id" value="<?= h($e['id']) ?>">
        <?php if (in_array($e['status'],['disponivel','em_rota'],true)) { ?>
            <button name="acao" value="cancelar">Cancelar</button>
        <?php } ?>
        <button name="acao" value="excluir" onclick="return confirm('Excluir este pedido?')">Excluir</button>
    </form><hr>
    <?php
}
