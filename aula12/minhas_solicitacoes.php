<?php
require 'conexao.php';
perfil('consumidor');
topo('Minhas solicitações');
echo '<a href="consumidor.php">Nova entrega</a><hr>';
$stm = $conexao->prepare('SELECT e.*,u.nome AS entregador FROM entregas e LEFT JOIN usuarios u ON e.id_entregador = u.id WHERE e.id_consumidor = ? ORDER BY e.id DESC');
$stm->execute([$_SESSION['id_usuario']]);
foreach ($stm->fetchAll(PDO::FETCH_ASSOC) as $e) {
    pacote($e);
    echo 'Entregador: '.h($e['entregador'] ?? 'Ainda não aceito').'<hr>';
}
