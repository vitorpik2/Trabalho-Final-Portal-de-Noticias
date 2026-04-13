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

    if (!redimensionarImagemProporcional($file['tmp_name'], $caminhoDestino, 800, 600)) {
        $erro = 'Não foi possível processar a imagem.';
        return '';
    }

    return $caminhoDestino;
}

function redimensionarImagemProporcional($tmpName, $destino, $maxLargura, $maxAltura) {
    list($larguraOriginal, $alturaOriginal) = getimagesize($tmpName);

    // Calcula proporção
    $ratio = min(
        $maxLargura / $larguraOriginal,
        $maxAltura / $alturaOriginal
    );

    // Controla o comportamento - permite aumentar até 1.5x
    $ratio = min($ratio, 1.5);

    $novaLargura = intval($larguraOriginal * $ratio);
    $novaAltura  = intval($alturaOriginal * $ratio);

    // Detecta tipo da imagem
    $tipo = exif_imagetype($tmpName);

    switch ($tipo) {
        case IMAGETYPE_JPEG:
            $imagem = imagecreatefromjpeg($tmpName);
            break;
        case IMAGETYPE_PNG:
            $imagem = imagecreatefrompng($tmpName);
            break;
        default:
            return false;
    }

    $novaImagem = imagecreatetruecolor($novaLargura, $novaAltura);

    // Mantém transparência PNG
    if ($tipo == IMAGETYPE_PNG) {
        imagealphablending($novaImagem, false);
        imagesavealpha($novaImagem, true);
    }

    imagecopyresampled(
        $novaImagem, $imagem,
        0, 0, 0, 0,
        $novaLargura, $novaAltura,
        $larguraOriginal, $alturaOriginal
    );

    // Salva
    if ($tipo == IMAGETYPE_JPEG) {
        imagejpeg($novaImagem, $destino, 90);
    } else {
        imagepng($novaImagem, $destino);
    }

    return true;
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