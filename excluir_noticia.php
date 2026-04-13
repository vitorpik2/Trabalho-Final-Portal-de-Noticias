<?php
// excluir_noticia.php - Excluir notícia
require_once 'verifica_login.php';
require_once 'conexao.php';
require_once 'funcoes.php';

if (!isset($_GET['id'])) {
    header('Location: dashboard.php');
    exit();
}

$id = (int)$_GET['id'];
$usuario_id = $_SESSION['usuario_id'];

$sql_select = "SELECT imagem FROM noticias WHERE id = ? AND autor = ?";
$stmt_select = $conn->prepare($sql_select);
$stmt_select->bind_param("ii", $id, $usuario_id);
$stmt_select->execute();
$result_select = $stmt_select->get_result();
$noticia = $result_select->fetch_assoc();

if ($noticia && !empty($noticia['imagem'])) {
    excluirImagemLocal($noticia['imagem']);
}

$sql = "DELETE FROM noticias WHERE id = ? AND autor = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("ii", $id, $usuario_id);

if ($stmt->execute()) {
    header('Location: dashboard.php');
    exit();
} else {
    echo "Erro ao excluir notícia.";
}
?>