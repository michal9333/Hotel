<?php
session_start();

$host = 'localhost';
$db = 'rezervacie_system';
$user = 'root'; // zmeň podľa tvojho nastavenia
$pass = ''; 
$charset = 'utf8mb4';

$dsn = "mysql:host=$host;dbname=$db;charset=$charset";
$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
];

try {
    $pdo = new PDO($dsn, $user, $pass, $options);
} catch (PDOException $e) {
    die("Chyba pripojenia k databáze: " . $e->getMessage());
}