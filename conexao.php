<?php
// conexao.php - Conexão com o banco de dados MySQL
$host = 'localhost';
$user = 'root'; // Altere se necessário
$pass = ''; // Altere se necessário
$db = 'portal_noticias';

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die("Erro na conexão: " . $conn->connect_error);
}
?>