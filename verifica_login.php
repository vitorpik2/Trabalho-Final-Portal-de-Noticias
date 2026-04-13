<?php
// verifica_login.php - Verificar se usuário está logado
session_start();
require_once 'funcoes.php';

if (!estaLogado()) {
    header('Location: login.php');
    exit();
}
?>