<?php
    $host = "localhost";
    $db_name = "aulapioli";
    $user = "root";
    $pass = "";
    $charset = "utf8mb4";
    $dsn = "mysql:host=$host;dbname=$db_name;charset=$charset";
    $options = [
        PDO::ATTR_ERRMODE =>PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
    ];
    try {
        $spo = new PDO($dsn, $user, $pass, $options);
        //echo "Conectado!";
        echo "Conectado!";
    } catch (PDOException $e) {
        exit("Erro:".$e ->GetMessage());
    }
?>
