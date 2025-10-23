<?php

require_once 'conexao.php';
require_once 'funcoes.php';
session_start();
if (!isset($_SESSION['usuario_id'])) {
    header('Location: index.php'); exit;
}
$id = intval($_GET['id'] ?? 0);
removerVeiculo($id, $_SESSION['usuario_id'], $conn);
header('Location: listar.php');
exit;
?>