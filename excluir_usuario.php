<?php
// excluir_usuario.php - Excluir conta do usuário
require_once 'verifica_login.php';
require_once 'conexao.php';

$usuario_id = $_SESSION['usuario_id'];

$sql = "DELETE FROM usuarios WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $usuario_id);

if ($stmt->execute()) {
    session_destroy();
    header('Location: index.php');
    exit();
} else {
    echo "Erro ao excluir conta.";
}
?>