<?php
// nova_noticia.php - Criar nova notícia
require_once 'verifica_login.php';
require_once 'conexao.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $titulo = sanitizar($_POST['titulo']);
    $noticia = sanitizar($_POST['noticia']);
    $impacto = sanitizar($_POST['impacto']);
    $imagem = '';
    $autor = $_SESSION['usuario_id'];

    if (isset($_FILES['imagem'])) {
        $imagem = salvarImagemUpload($_FILES['imagem'], $erro_imagem);
        if ($erro_imagem) {
            $erro = $erro_imagem;
        }
    }

    if (!isset($erro)) {
        $sql = "INSERT INTO noticias (titulo, noticia, autor, imagem, impacto) VALUES (?, ?, ?, ?, ?)";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ssiss", $titulo, $noticia, $autor, $imagem, $impacto);

        if ($stmt->execute()) {
            header('Location: dashboard.php');
            exit();
        } else {
            $erro = "Erro ao publicar notícia.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nova Notícia - Portal Ambiental</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header>
        <h1>Nova Notícia</h1>
    </header>
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container">
            <a class="navbar-brand" href="index.php">Home</a>
            <a class="nav-link" href="dashboard.php">Dashboard</a>            <a class="nav-link" href="editar_usuario.php">Editar Conta</a>            <a class="nav-link" href="logout.php">Logout</a>
        </div>
    </nav>
    <main class="container main-content">
        <h2>Criar Nova Notícia</h2>
        <?php if (isset($erro)): ?>
            <div class="alert alert-danger"><?php echo $erro; ?></div>
        <?php endif; ?>
        <form method="post" enctype="multipart/form-data">
            <div class="form-group">
                <label for="titulo">Título:</label>
                <input type="text" name="titulo" id="titulo" class="form-control" required>
            </div>
            <div class="form-group">
                <label for="noticia">Notícia:</label>
                <textarea name="noticia" id="noticia" class="form-control" rows="10" required></textarea>
            </div>
            <div class="form-group">
                <label for="impacto">Impacto Ambiental:</label>
                <select name="impacto" id="impacto" class="form-control" required>
                    <option value="baixo">Baixo</option>
                    <option value="medio">Médio</option>
                    <option value="alto">Alto</option>
                </select>
            </div>
            <div class="form-group">
                <label for="imagem">Imagem local (opcional):</label>
                <input type="file" name="imagem" id="imagem" class="form-control-file" accept="image/*">
            </div>
            <button type="submit" class="btn btn-primary">Publicar</button>
        </form>
    </main>
    <footer>
        <p>&copy; 2026 Portal de Notícias Ambiental</p>
    </footer>
</body>
</html>