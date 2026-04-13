<?php
// dashboard.php - Dashboard do usuário
require_once 'verifica_login.php';
require_once 'conexao.php';

$usuario_id = $_SESSION['usuario_id'];
$sql = "SELECT * FROM noticias WHERE autor = ? ORDER BY data DESC";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $usuario_id);
$stmt->execute();
$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Portal Ambiental</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header>
        <h1>Dashboard - <?php echo htmlspecialchars($_SESSION['usuario_nome']); ?></h1>
    </header>
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container">
            <a class="navbar-brand" href="index.php">Home</a>
            <a class="nav-link" href="nova_noticia.php">Nova Notícia</a>
            <a class="nav-link" href="alertas.php">Alertas</a>
            <a class="nav-link" href="editar_usuario.php">Editar Conta</a>
            <a class="nav-link" href="logout.php">Logout</a>
        </div>
    </nav>
    <main class="container main-content">
        <h2>Suas Notícias</h2>
        <a href="nova_noticia.php" class="btn btn-success mb-3">Criar Nova Notícia</a>
        <?php if ($result->num_rows > 0): ?>
            <?php while ($noticia = $result->fetch_assoc()): ?>
                <div class="noticia <?php echo classeImpacto($noticia['impacto']); ?>">
                    <h3><?php echo htmlspecialchars($noticia['titulo']); ?></h3>
                    <p><?php echo htmlspecialchars(resumoNoticia($noticia['noticia'])); ?></p>
                    <small><?php echo date('d/m/Y H:i', strtotime($noticia['data'])); ?> | Impacto: <?php echo htmlspecialchars($noticia['impacto']); ?></small>
                    <a href="editar_noticia.php?id=<?php echo $noticia['id']; ?>" class="btn btn-warning btn-sm">Editar</a>
                    <a href="excluir_noticia.php?id=<?php echo $noticia['id']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Tem certeza?')">Excluir</a>
                </div>
            <?php endwhile; ?>
        <?php else: ?>
            <p>Você ainda não publicou nenhuma notícia.</p>
        <?php endif; ?>
    </main>
    <footer>
        <p>&copy; 2026 Portal de Notícias Ambiental</p>
    </footer>
</body>
</html>