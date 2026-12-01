<?php
/*
 * Conexão MySQL (PDO).
 * Preencha os dados abaixo OU crie config/database.local.php retornando
 * ['host'=>..., 'port'=>..., 'name'=>..., 'user'=>..., 'password'=>...]
 * (esse arquivo fica fora do git). Variáveis de ambiente DB_* também funcionam.
 */
$local = is_file(__DIR__ . '/database.local.php') ? require __DIR__ . '/database.local.php' : [];

$host     = getenv('DB_HOST')     ?: ($local['host']     ?? 'sql306.infinityfree.com');
$port     = getenv('DB_PORT')     ?: ($local['port']     ?? '3306');
$dbName   = getenv('DB_NAME')     ?: ($local['name']     ?? 'if0_43524013_inglesver');
$userName = getenv('DB_USER')     ?: ($local['user']     ?? 'if0_43524013');
$password = getenv('DB_PASSWORD') ?: ($local['password'] ?? 'SUA_SENHA_DO_MYSQL');

try {
    $conexao = new PDO(
        "mysql:host=$host;port=$port;dbname=$dbName;charset=utf8mb4",
        $userName,
        $password,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        ]
    );
} catch (PDOException $e) {
    error_log($e->getMessage());
    exit("Não foi possível conectar ao banco de dados.");
}
