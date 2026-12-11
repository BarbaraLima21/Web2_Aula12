<?php
require 'conexao.php';
post();
$_SESSION = [];
session_destroy();
header('Location: login.php');
exit;
