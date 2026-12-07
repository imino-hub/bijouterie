<?php
// Connexion PDO à MySQL (XAMPP : utilisateur root, mot de passe vide)
$pdo = new PDO(
    'mysql:host=localhost;dbname=bijouterie;charset=utf8mb4',
    'root',
    ''
);
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
$pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
