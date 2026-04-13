<?php
// editar_noticia.php - Editar notícia
require_once 'verifica_login.php';
require_once 'conexao.php';
require_once 'funcoes.php';

if (!isset($_GET['id'])) {
    header('Location: dashboard.php');
    exit();
}

$id = (int)$_GET['id'];
$usuario_id = $_SESSION['usuario_id'];

$sql = "SELECT * FROM noticias WHERE id = ? AND autor = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("ii", $id, $usuario_id);
$stmt->execute();
$result = $stmt->get_result();
$noticia = $result->fetch_assoc();

if (!$noticia) {
    echo "Notícia não encontrada ou você não tem permissão.";
    exit();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $titulo = sanitizar($_POST['titulo']);
    $noticia_texto = sanitizar($_POST['noticia']);
    $impacto = sanitizar($_POST['impacto']);
    $imagem = $noticia['imagem'];

    if (isset($_FILES['imagem']) && $_FILES['imagem']['error'] !== UPLOAD_ERR_NO_FILE) {
        $imagem_nova = salvarImagemUpload($_FILES['imagem'], $erro_imagem);
        if ($erro_imagem) {
            $erro = $erro_imagem;
        } elseif ($imagem_nova) {
            $imagem = $imagem_nova;
        }
    }

    if (!isset($erro)) {
        $sql_update = "UPDATE noticias SET titulo = ?, noticia = ?, imagem = ?, impacto = ? WHERE id = ? AND autor = ?";
        $stmt_update = $conn->prepare($sql_update);
        $stmt_update->bind_param("ssssii", $titulo, $noticia_texto, $imagem, $impacto, $id, $usuario_id);

        if ($stmt_update->execute()) {
            if (!empty($imagem_nova) && !empty($noticia['imagem']) && $noticia['imagem'] !== $imagem_nova) {
                excluirImagemLocal($noticia['imagem']);
            }
            header('Location: dashboard.php');
            exit();
        } else {
            if (!empty($imagem_nova)) {
                excluirImagemLocal($imagem_nova);
            }
            $erro = "Erro ao atualizar notícia.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Notícia - Portal Ambiental</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header>
        <h1>Editar Notícia</h1>
    </header>
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container">
            <a class="navbar-brand" href="index.php">Home</a>
            <a class="nav-link" href="dashboard.php">Dashboard</a>            <a class="nav-link" href="editar_usuario.php">Editar Conta</a>            <a class="nav-link" href="logout.php">Logout</a>
        </div>
    </nav>
    <main class="container main-content">
        <h2>Editar Notícia</h2>
        <?php if (isset($erro)): ?>
            <div class="alert alert-danger"><?php echo $erro; ?></div>
        <?php endif; ?>
        <form method="post" enctype="multipart/form-data">
            <div class="form-group">
                <label for="titulo">Título:</label>
                <input type="text" name="titulo" id="titulo" class="form-control" value="<?php echo htmlspecialchars($noticia['titulo']); ?>" required>
            </div>
            <div class="form-group">
                <label for="noticia">Notícia:</label>
                <textarea name="noticia" id="noticia" class="form-control" rows="10" required><?php echo htmlspecialchars($noticia['noticia']); ?></textarea>
            </div>
            <div class="form-group">
                <label for="impacto">Impacto Ambiental:</label>
                <select name="impacto" id="impacto" class="form-control" required>
                    <option value="baixo" <?php if ($noticia['impacto'] == 'baixo') echo 'selected'; ?>>Baixo</option>
                    <option value="medio" <?php if ($noticia['impacto'] == 'medio') echo 'selected'; ?>>Médio</option>
                    <option value="alto" <?php if ($noticia['impacto'] == 'alto') echo 'selected'; ?>>Alto</option>
                </select>
            </div>
            <div class="form-group">
                <label for="imagem">Imagem local (opcional):</label>
                <?php if ($noticia['imagem']): ?>
                    <div class="mb-2">
                        <img src="<?php echo htmlspecialchars($noticia['imagem']); ?>" alt="Imagem atual" class="img-fluid" style="max-height: 200px;">
                    </div>
                <?php endif; ?>
                <input type="file" name="imagem" id="imagem" class="form-control-file" accept="image/*">
            </div>
            <button type="submit" class="btn btn-primary">Atualizar</button>
        </form>
    </main>
    <footer>
        <p>&copy; 2026 Portal de Notícias Ambiental</p>
    </footer>
</body>
</html>