<?php
require_once __DIR__ . '/surfe_comum.php';
exigirPost();

$f = $_FILES['imagem'] ?? null;
if (!$f || $f['error'] !== UPLOAD_ERR_OK || $f['size'] > 5 * 1024 * 1024) {
    voltar('surfebanner_img');
}

$mime = (new finfo(FILEINFO_MIME_TYPE))->file($f['tmp_name']);
$ext = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp'][$mime] ?? null;
if (!$ext || !@getimagesize($f['tmp_name'])) {
    voltar('surfebanner_img');
}

if (!is_dir(PASTA_BANNER) && !mkdir(PASTA_BANNER, 0755, true)) {
    error_log('Não foi possível criar ' . PASTA_BANNER);
    voltar('surfebanner_img');
}

$arquivo = bin2hex(random_bytes(12)) . '.' . $ext;
if (!move_uploaded_file($f['tmp_name'], PASTA_BANNER . $arquivo)) {
    voltar('surfebanner_img');
}

try {
    $st = $conexao->prepare('INSERT INTO public.imagensenviadassurfe (nome, datahoraupload) VALUES (:nome, NOW())');
    $st->execute([':nome' => $arquivo]);
} catch (Throwable $e) {
    removerBanner($arquivo);
    error_log('Erro ao salvar imagem do banner de surfe: ' . $e->getMessage());
    voltar('surfebanner_db');
}

voltar('surfebanner_ok');
