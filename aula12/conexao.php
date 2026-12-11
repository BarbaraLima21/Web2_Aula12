<?php
session_start();
$conexao = new PDO('mysql:host=localhost;dbname=aula12;charset=utf8mb4', 'root', '', [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);
$_SESSION['token'] ??= bin2hex(random_bytes(32));
function h($valor) { return htmlspecialchars((string)$valor, ENT_QUOTES, 'UTF-8'); }
function token() { echo '<input type="hidden" name="token" value="'.h($_SESSION['token']).'">'; }
function post() {
    if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !hash_equals($_SESSION['token'], $_POST['token'] ?? '')) {
        http_response_code(403); exit('Solicitação inválida!');
    }
}
function perfil($tipo) {
    if (($_SESSION['tipo'] ?? '') !== $tipo || !isset($_SESSION['id_usuario'])) {
        header('Location: login.php'); exit;
    }
}
function inicio() {
    $paginas = ['consumidor'=>'consumidor.php','entregador'=>'entregador.php','gerente'=>'gerente.php'];
    header('Location: '.($paginas[$_SESSION['tipo'] ?? ''] ?? 'login.php')); exit;
}
function topo($titulo) {
    echo '<!DOCTYPE html><html lang="pt-BR"><meta charset="UTF-8"><title>'.h($titulo).'</title><body><h2>'.h($titulo).'</h2>';
    if (isset($_SESSION['nome'])) {
        echo 'Olá, '.h($_SESSION['nome']).' | <a href="index.php">Início</a> ';
        echo '<form action="sair.php" method="post" style="display:inline">'; token(); echo '<button>Sair</button></form><hr>';
    }
}
function pacote($e) {
    echo 'Pedido #'.h($e['id']).'<br>Dimensões: '.h($e['largura']).' x '.h($e['altura']).' x '.h($e['profundidade']).' cm<br>Peso: '.h($e['peso']).' kg<br>';
    echo $e['sensivel'] ? '<strong style="color:red">ATENÇÃO: conteúdo sensível!</strong><br>' : 'Conteúdo sensível: não<br>';
    echo 'Status: '.h($e['status']).'<br>';
}
