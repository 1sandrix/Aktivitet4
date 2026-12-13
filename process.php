<?php
require 'db.php';

$namn = $_POST["namn"];
$meddelande = $_POST["meddelande"];

$stmt = $pdo->prepare("INSERT INTO meddelanden (namn, meddelande)
VALUES (:namn, :meddelande)");

$stmt->execute([
    ':namn' => $namn,
    ':meddelande' => $meddelande
]);
?>