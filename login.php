<?php
require_once 'funcoes.php';
$senha = $_POST['senha'] ?? '';
$usuario = $_POST['usuario'] ?? '';
verificaLogin($usuario, $senha);
?>