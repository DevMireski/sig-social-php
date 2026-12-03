<?php
    require_once __DIR__ . '/../../env.php';

    try {
        $strbanco = "mysql:host=%s;dbname=%s;charset=%s";
        $banco = sprintf($strbanco, DB_HOST, DB_NAME, DB_CHARSET);
        $conn = new PDO($banco, DB_USER, DB_PASS);
        $conn->setAttribute(PDO::ATTR_ERRMODE,PDO::ERRMODE_EXCEPTION);
    } catch (PDOException $e) {
        echo ("ERRO! Não foi possível conectar ao Banco de Dados ".$e->getMessage());
   exit();
    }
?>
