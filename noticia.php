<?php
// noticia.php - Página da notícia individual
session_start();
require_once 'conexao.php';
require_once 'funcoes.php';

if (!isset($_GET['id'])) {
    header('Location: index.php');
    exit();
}

$id = (int)$_GET['id'];
$sql = "SELECT n.*, u.nome AS autor_nome FROM noticias n JOIN usuarios u ON n.autor = u.id WHERE n.id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$noticia = $result->fetch_assoc();

if (!$noticia) {
    echo "Notícia não encontrada.";
    exit();
}
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($noticia['titulo']); ?> - Portal Ambiental</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header>
        <h1>Portal de Notícias Ambiental</h1>
    </header>
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container">
            <a class="navbar-brand" href="index.php">Home</a>
            <div class="navbar-nav">
                <?php if (estaLogado()): ?>
                    <a class="nav-link" href="dashboard.php">Dashboard</a>
                    <a class="nav-link" href="editar_usuario.php">Editar Conta</a>
                    <a class="nav-link" href="nova_noticia.php">Nova Notícia</a>
                    <a class="nav-link" href="alertas.php">Alertas</a>
                    <a class="nav-link" href="logout.php">Logout</a>
                <?php else: ?>

                    <a class="nav-link" href="login.php">Login</a>
                    <a class="nav-link" href="cadastro.php">Cadastro</a>
                <?php endif; ?>
            </div>
        </div>
    </nav>
    <main class="container main-content">
        <div class="noticia <?php echo classeImpacto($noticia['impacto']); ?>">
            <h2><?php echo htmlspecialchars($noticia['titulo']); ?></h2>
            <p><?php echo nl2br(htmlspecialchars($noticia['noticia'])); ?></p>
            <?php if ($noticia['imagem']): ?>
                <img src="<?php echo htmlspecialchars($noticia['imagem']); ?>" alt="Imagem" class="img-fluid mt-2">
            <?php endif; ?>
            <small>Por <?php echo htmlspecialchars($noticia['autor_nome']); ?> em <?php echo date('d/m/Y H:i', strtotime($noticia['data'])); ?> | Impacto: <?php echo htmlspecialchars($noticia['impacto']); ?></small>
        </div>
        <?php if (estaLogado() && $noticia['autor'] == $_SESSION['usuario_id']): ?>
            <a href="editar_noticia.php?id=<?php echo $noticia['id']; ?>" class="btn btn-warning">Editar</a>
            <a href="excluir_noticia.php?id=<?php echo $noticia['id']; ?>" class="btn btn-danger" onclick="return confirm('Tem certeza?')">Excluir</a>
        <?php endif; ?>
    </main>
    <footer>
        <p>&copy; 2026 Portal de Notícias Ambiental</p>
    </footer>
</body>
</html>