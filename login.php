
<?php
session_start();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $user = $_POST["username"];
    $pass = $_POST["password"];

    if ($user === "admin" && $pass === "1234") {
        $_SESSION["logged_in_user"] = $user;
        header("Location: admin.php");
        exit();
    } else {
        echo "Fel användarnamn eller lösenord.";
    }
}
?>

<!DOCTYPE html>
<html lang="sv">
<head>
    <meta charset="UTF-8">
    <title>Inloggning</title>
</head>
<body>
    <h1>Logga in</h1>

    <form action="login.php" method="POST">
        <label for="username">Användarnamn:</label>
        <input type="text" id="username" name="username" required>

        <br><br>

        <label for="password">Lösenord:</label>
        <input type="password" id="password" name="password" required>

        <br><br>

        <button type="submit">Logga in</button>
    </form>
</body>
</html>
