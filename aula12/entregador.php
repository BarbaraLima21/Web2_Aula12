<?php
require 'conexao.php';
perfil('entregador');
$msg = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    post();
    $id = (int)($_POST['id'] ?? 0);
    if (($_POST['acao'] ?? '') === 'aceitar') {
        $stm = $conexao->prepare("UPDATE entregas SET id_entregador = ?, status = 'em_rota' WHERE id = ? AND status = 'disponivel' AND id_entregador IS NULL");
        $stm->execute([$_SESSION['id_usuario'],$id]);
        $msg = $stm->rowCount() ? 'Entrega aceita!' : 'Entrega não está mais disponível!';
    }
    if (($_POST['acao'] ?? '') === 'finalizar') {
        $stm = $conexao->prepare("UPDATE entregas SET status = 'entregue' WHERE id = ? AND id_entregador = ? AND status = 'em_rota'");
        $stm->execute([$id,$_SESSION['id_usuario']]);
        $msg = $stm->rowCount() ? 'Entrega finalizada!' : 'Não foi possível finalizar!';
    }
}
topo('Entregas disponíveis');
echo h($msg).'<hr>';
function botao($id,$acao,$texto) {
    echo '<form method="post">'; token();
    echo '<input type="hidden" name="id" value="'.h($id).'"><button name="acao" value="'.h($acao).'">'.h($texto).'</button></form>';
}
$stm = $conexao->query("SELECT * FROM entregas WHERE status = 'disponivel' AND id_entregador IS NULL ORDER BY id DESC");
foreach ($stm->fetchAll(PDO::FETCH_ASSOC) as $e) {
    pacote($e); botao($e['id'],'aceitar','Aceitar Entrega'); echo '<hr>';
}
echo '<h2>Minhas Entregas</h2>';
$stm = $conexao->prepare('SELECT * FROM entregas WHERE id_entregador = ? ORDER BY id DESC');
$stm->execute([$_SESSION['id_usuario']]);
foreach ($stm->fetchAll(PDO::FETCH_ASSOC) as $e) {
    pacote($e);
    if ($e['status'] === 'em_rota') { botao($e['id'],'finalizar','Marcar como entregue'); }
    echo '<hr>';
}
