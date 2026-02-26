<?php

$dsn      = 'mysql:host=localhost;dbname=houssounihalifa_pooj9;charset=utf8';
$username = 'root';
$password = ''; // mot de passe vide par défaut sur XAMPP

try {
    $pdo = new PDO($dsn, $username, $password, [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
    ]);
} catch (PDOException $e) {
    die('Connexion échouée : ' . $e->getMessage());
}