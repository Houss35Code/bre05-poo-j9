<?php
require 'User.php';
require 'connexion.php';

// -------------------------------------------------------
// Étape 2 : Hydratation depuis un tableau associatif
// -------------------------------------------------------
$superman = [
    "first_name" => "Clark",
    "last_name"  => "Kent",
    "email"      => "clark.kent@test.fr"
];

$userFromArray = new User($superman['first_name'], $superman['last_name'], $superman['email']);

echo $userFromArray->getFirstName() . ' ' . $userFromArray->getLastName() . ' — ' . $userFromArray->getEmail() . '<br>';

// -------------------------------------------------------
// Étape 3 : Hydrater une instance depuis la BDD (1 user)
// -------------------------------------------------------
$stmt = $pdo->query('SELECT * FROM users LIMIT 1');
$row  = $stmt->fetch();

$userFromDb = new User($row['first_name'], $row['last_name'], $row['email']);
$userFromDb->setId($row['id']);

echo $userFromDb->getId() . ' — ' . $userFromDb->getFirstName() . ' ' . $userFromDb->getLastName() . '<br>';

// -------------------------------------------------------
// Étape 4 : Hydrater un tableau d'instances depuis la BDD
// -------------------------------------------------------
$stmt  = $pdo->query('SELECT * FROM users');
$rows  = $stmt->fetchAll();
$users = [];

foreach ($rows as $row) {
    $user = new User($row['first_name'], $row['last_name'], $row['email']);
    $user->setId($row['id']);
    $users[] = $user;
}

foreach ($users as $user) {
    echo $user->getId() . ' — ' . $user->getFirstName() . ' ' . $user->getLastName() . ' — ' . $user->getEmail() . '<br>';
}

// -------------------------------------------------------
// Étape 5 : Sauvegarder une instance dans la BDD
// -------------------------------------------------------
$newUser = new User('Clark', 'Kent', 'clark.kent@test.fr');

$stmt = $pdo->prepare('INSERT INTO users (first_name, last_name, email) VALUES (:firstName, :lastName, :email)');
$stmt->execute([
    ':firstName' => $newUser->getFirstName(),
    ':lastName'  => $newUser->getLastName(),
    ':email'     => $newUser->getEmail()
]);

$newUser->setId((int) $pdo->lastInsertId());

echo 'Nouvel utilisateur inséré avec l\'id : ' . $newUser->getId() . '<br>';