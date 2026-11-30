
<?php
session_start();
require_once('../../config/database.php');
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    exit('Método não permitido.');
}
if (empty($_SESSION['csrf']) || !isset($_POST['csrf']) || !hash_equals($_SESSION['csrf'], $_POST['csrf'])) {
    exit('Requisição inválida.');
}
$id = filter_input(INPUT_POST, 'delete', FILTER_VALIDATE_INT);
if (!$id || $id < 1) {
    exit('Imagem inválida.');
}
try {
    $stmt = $conexao->prepare("SELECT nome FROM public.imagemfooter WHERE id = :id");
    $stmt->execute([':id' => $id]);
    $imagem = $stmt->fetch(PDO::FETCH_ASSOC);
    if (!$imagem) {
        exit('Imagem não encontrada.');
    }
    $stmt = $conexao->prepare("DELETE FROM public.imagemfooter WHERE id = :id");
    $stmt->execute([':id' => $id]);
    $nome = basename($imagem['nome']);
    $caminho = __DIR__ . DIRECTORY_SEPARATOR . $nome;
    if (is_file($caminho)) {
        unlink($caminho);
    }
    header('Location: ../../files.php');
    exit;
} catch (PDOException $e) {
    error_log($e->getMessage());
    exit('Erro ao excluir imagem do footer.');
}
