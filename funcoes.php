<?php
// funcoes.php - Funções auxiliares
require_once 'conexao.php';



// Função para sanitizar input
function sanitizar($data) {
    global $conn;
    return mysqli_real_escape_string($conn, trim($data));
}

// Função para verificar se usuário está logado
function estaLogado() {
    return isset($_SESSION['usuario_id']);
}

// Função para obter nome do usuário
function obterNomeUsuario($id) {
    global $conn;
    $stmt = $conn->prepare("SELECT nome FROM usuarios WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    $usuario = $result->fetch_assoc();
    return $usuario ? $usuario['nome'] : 'Desconhecido';
}

function salvarImagemUpload($file, &$erro = null) {
    $erro = null;

    if (!isset($file) || $file['error'] === UPLOAD_ERR_NO_FILE) {
        return '';
    }

    if ($file['error'] !== UPLOAD_ERR_OK) {
        $erro = 'Erro ao enviar imagem. Tente novamente.';
        return '';
    }

    $tiposPermitidos = [
        'image/jpeg' => 'jpg',
        'image/png' => 'png',
        'image/gif' => 'gif'
    ];

    $tipo = mime_content_type($file['tmp_name']);
    if (!isset($tiposPermitidos[$tipo])) {
        $erro = 'Formato de imagem inválido. Use JPG, PNG ou GIF.';
        return '';
    }

    if ($file['size'] > 2 * 1024 * 1024) {
        $erro = 'A imagem deve ter no máximo 2MB.';
        return '';
    }

    $extensao = $tiposPermitidos[$tipo];
    $nomeArquivo = uniqid('img_', true) . '.' . $extensao;
    $pastaDestino = 'images/';

    if (!is_dir($pastaDestino)) {
        mkdir($pastaDestino, 0755, true);
    }

    $caminhoDestino = $pastaDestino . $nomeArquivo;

    $maxWidth = 800;
    $maxHeight = 600;
    $info = @getimagesize($file['tmp_name']);
    if (!$info) {
        $erro = 'Não foi possível ler a imagem.';
        return '';
    }

    if ($info[0] > $maxWidth || $info[1] > $maxHeight) {
        if (!redimensionarImagem($file['tmp_name'], $caminhoDestino, $tipo, $maxWidth, $maxHeight)) {
            $erro = 'Não foi possível redimensionar a imagem. Tente outra imagem menor.';
            return '';
        }
    } else {
        if (!move_uploaded_file($file['tmp_name'], $caminhoDestino)) {
            $erro = 'Não foi possível salvar a imagem.';
            return '';
        }
    }

    return $caminhoDestino;
}

function redimensionarImagem($origem, $destino, $tipo, $maxWidth, $maxHeight) {
    if (!function_exists('imagecreatetruecolor')) {
        return false;
    }

    $info = @getimagesize($origem);
    if (!$info) {
        return false;
    }

    list($width, $height) = $info;
    $ratio = min($maxWidth / $width, $maxHeight / $height);
    if ($ratio >= 1) {
        return move_uploaded_file($origem, $destino);
    }

    $newWidth = (int)($width * $ratio);
    $newHeight = (int)($height * $ratio);

    switch ($tipo) {
        case 'image/jpeg':
            $sourceImage = imagecreatefromjpeg($origem);
            break;
        case 'image/png':
            $sourceImage = imagecreatefrompng($origem);
            break;
        case 'image/gif':
            $sourceImage = imagecreatefromgif($origem);
            break;
        default:
            return false;
    }

    if (!$sourceImage) {
        return false;
    }

    $resized = imagecreatetruecolor($newWidth, $newHeight);
    if ($tipo === 'image/png' || $tipo === 'image/gif') {
        imagecolortransparent($resized, imagecolorallocatealpha($resized, 0, 0, 0, 127));
        imagealphablending($resized, false);
        imagesavealpha($resized, true);
    }

    imagecopyresampled($resized, $sourceImage, 0, 0, 0, 0, $newWidth, $newHeight, $width, $height);

    $saved = false;
    switch ($tipo) {
        case 'image/jpeg':
            $saved = imagejpeg($resized, $destino, 85);
            break;
        case 'image/png':
            $saved = imagepng($resized, $destino, 6);
            break;
        case 'image/gif':
            $saved = imagegif($resized, $destino);
            break;
    }

    imagedestroy($sourceImage);
    imagedestroy($resized);

    return $saved;
}

function excluirImagemLocal($caminho) {
    if (empty($caminho)) {
        return;
    }

    // Apenas remova imagens armazenadas na pasta local images/
    if (strpos($caminho, 'images/') !== 0) {
        return;
    }

    $caminhoCompleto = __DIR__ . DIRECTORY_SEPARATOR . $caminho;
    if (is_file($caminhoCompleto)) {
        @unlink($caminhoCompleto);
    }
}

// Função para obter classe CSS baseada no impacto
function classeImpacto($impacto) {
    switch (strtolower($impacto)) {
        case 'baixo':
            return 'impacto-baixo';
        case 'medio':
            return 'impacto-medio';
        case 'alto':
            return 'impacto-alto';
        default:
            return '';
    }
}

// Função para resumo da notícia
function resumoNoticia($noticia, $limite = 200) {
    return strlen($noticia) > $limite ? substr($noticia, 0, $limite) . '...' : $noticia;
}
?>