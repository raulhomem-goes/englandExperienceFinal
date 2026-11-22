<?php
require_once __DIR__ . '/visual_comum.php';
exigirPost();

$f = $_FILES['imagem'] ?? null;
if (!$f || $f['error'] !== UPLOAD_ERR_OK || $f['size'] > 5 * 1024 * 1024) {
    voltar('visualbanner_img');
}

$mime = (new finfo(FILEINFO_MIME_TYPE))->file($f['tmp_name']);
$ext = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp'][$mime] ?? null;
if (!$ext || !@getimagesize($f['tmp_name'])) {
    voltar('visualbanner_img');
}

if (!is_dir(PASTA_BANNER) && !mkdir(PASTA_BANNER, 0755, true)) {
    error_log('Não foi possível criar ' . PASTA_BANNER);
    voltar('visualbanner_img');
}

$arquivo = bin2hex(random_bytes(12)) . '.' . $ext;
if (!move_uploaded_file($f['tmp_name'], PASTA_BANNER . $arquivo)) {
    voltar('visualbanner_img');
}

try {
    $st = $conexao->prepare('INSERT INTO public.imagensenviadasvisual (nome, datahoraupload) VALUES (:nome, NOW())');
    $st->execute([':nome' => $arquivo]);
} catch (Throwable $e) {
    removerBanner($arquivo);
    error_log('Erro ao salvar imagem do banner: ' . $e->getMessage());
    voltar('visualbanner_db');
}

voltar('visualbanner_ok');
