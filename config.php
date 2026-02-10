<?php
$host = 'localhost';          // ou l'hôte de ton hébergeur
$dbname = 'Todo';
$user = 'root';               // souvent 'root' en local, ou ton username hébergeur
$pass = '';                   // mot de passe (vide en local souvent)

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Erreur de connexion : " . $e->getMessage());
}
?>