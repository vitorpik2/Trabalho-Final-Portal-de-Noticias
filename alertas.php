<?php
// alertas.php - Página de alertas ambientais
session_start();
require_once 'conexao.php';
require_once 'funcoes.php';

$sql = "SELECT n.*, u.nome AS autor_nome FROM noticias n JOIN usuarios u ON n.autor = u.id WHERE n.impacto = 'alto' ORDER BY n.data DESC";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Alertas Ambientais - Portal</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header>
        <h1>Alertas Ambientais</h1>
    </header>
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container">
            <a class="navbar-brand" href="index.php">Home</a>
            <div class="navbar-nav">
                <?php if (estaLogado()): ?>
                    <a class="nav-link" href="dashboard.php">Dashboard</a>
                    <a class="nav-link" href="editar_usuario.php">Editar Conta</a>
                    <a class="nav-link" href="nova_noticia.php">Nova Notícia</a>
                    <a class="nav-link" href="logout.php">Logout</a>
                <?php else: ?>

                    <a class="nav-link" href="login.php">Login</a>
                    <a class="nav-link" href="cadastro.php">Cadastro</a>
                <?php endif; ?>
            </div>
        </div>
    </nav>
    <main class="container main-content">
        <h2>Notícias com Alto Impacto Ambiental</h2>
        <?php if ($result->num_rows > 0): ?>
            <?php while ($noticia = $result->fetch_assoc()): ?>
                <div class="noticia <?php echo classeImpacto($noticia['impacto']); ?>">
                    <h3><a href="noticia.php?id=<?php echo $noticia['id']; ?>"><?php echo htmlspecialchars($noticia['titulo']); ?></a></h3>
                    <p><?php echo htmlspecialchars(resumoNoticia($noticia['noticia'])); ?></p>
                    <small>Por <?php echo htmlspecialchars($noticia['autor_nome']); ?> em <?php echo date('d/m/Y H:i', strtotime($noticia['data'])); ?> | Impacto: <?php echo htmlspecialchars($noticia['impacto']); ?></small>
                    <?php if ($noticia['imagem']): ?>
                        <img src="<?php echo htmlspecialchars($noticia['imagem']); ?>" alt="Imagem" class="img-fluid mt-2">
                    <?php endif; ?>
                </div>
            <?php endwhile; ?>
        <?php else: ?>
            <p>Nenhuma notícia com alto impacto no momento.</p>
        <?php endif; ?>
    </main>
    <footer>
        <p>&copy; 2026 Portal de Notícias Ambiental</p>
    </footer>
</body>
</html>