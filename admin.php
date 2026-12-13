<?php
session_start();

if (!isset($_SESSION["logged_in_user"])) {
    header("Location: login.php");
    exit();
}

require 'db.php';

$stmt = $pdo->prepare("SELECT * FROM meddelanden");
$stmt->execute();
$meddelanden = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="sv">
<head>
    <meta charset="UTF-8">
    <title>Adminsida</title>
</head>
<body>
    <h1>Välkommen!</h1>

    <h2>Sparade meddelanden</h2>

    <?php foreach ($meddelanden as $row): ?>
        <p>
            ID: <?php echo htmlspecialchars($row['id']); ?><br>
            Namn: <?php echo htmlspecialchars($row['namn']); ?><br>
            Meddelande: <?php echo htmlspecialchars($row['meddelande']); ?><br>
            Datum: <?php echo htmlspecialchars($row['datum']); ?>
        </p>
        <hr>
    <?php endforeach; ?>

    <a href="logout.php">Logga ut</a>
</body>
</html>