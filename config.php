<?php

try {
    $pdo = new PDO(
        "mysql:host=db;port=3306;dbname=floradesk;charset=utf8mb4",
        "root",
        "root",
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
        ]
    );

} catch (PDOException $e) {
    echo "Error!: " . "<br/>";
    die("Erreur de connexion à la base de données.");
}