<?php
// Conexão com o banco de dados MariaDB/MySQL usando PDO.
// ATENÇÃO: este arquivo contém a senha do banco. Não envie para o GitHub nem para ninguém.

<<<<<<< HEAD
$host     = "sql306.infinityfree.com";
$port     = "3306";
$dbName   = "if0_43524013_inglesver"; // Substitua pelo nome correto do banco no MariaDB
$userName = "if0_43524013";          // Substitua pelo usuário correto do MariaDB
$password = "A7y0j6hdp0pL";
=======
$host     = "aws-0-sa-east-1.pooler.supabase.com";
$port     = "5432";
$dbName   = "postgres";
$userName = "postgres.hycusvywovklivlopaeu";
$password = "SIfPYggmIk85PFhS";
>>>>>>> fea568a20735af7d6b75232f64a0fcb850f22a07

try {
    // Mudança de 'pgsql:' para 'mysql:' no DSN do PDO
    $conexao = new PDO(
        "mysql:host=$host;port=$port;dbname=$dbName;charset=utf8mb4",
        $userName,
        $password,
        [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        ]
    );
} catch (PDOException $e) {
    // Durante os testes mostramos o erro. Em produção, troque por error_log() e uma mensagem genérica.
    exit("Erro na conexão: " . $e->getMessage());
}