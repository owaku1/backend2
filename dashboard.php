<?php
require_once "config.php";

if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="cs">
<head>
    <meta charset="UTF-8">
    <title>Dashboard</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="wrapper">
    <div class="card">
        <h1>Vítej, <?php echo htmlspecialchars($_SESSION["user_name"]); ?></h1>
        <p>Jsi úspěšně přihlášen.</p>
        <a href="logout.php" class="btn danger">Odhlásit se</a>
    </div>
</div>
</body>
</html>