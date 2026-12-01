<?php
$host = "sql306.infinityfree.com";
$port = "3306";
$dbName = "if0_43524013_inglesver";
$userName = "if0_43524013";
$password = "SUA_SENHA_DO_MYSQL";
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
