<?php
require_once "config.php";

$message = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $email = trim($_POST["email"] ?? "");
    $password = trim($_POST["password"] ?? "");

    $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
    $stmt->execute([$email]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($user && password_verify($password, $user["password"])) {
        $_SESSION["user_id"] = $user["id"];
        $_SESSION["user_name"] = $user["name"];
        header("Location: dashboard.php");
        exit;
    } else {
        $message = "Špatný email nebo heslo.";
    }
}
?>
<!DOCTYPE html>
<html lang="cs">
<head>
    <meta charset="UTF-8">
    <title>Přihlášení</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="wrapper">
    <form class="card" method="POST">
        <h2>Přihlášení</h2>
        <?php if ($message): ?><p class="msg"><?php echo htmlspecialchars($message); ?></p><?php endif; ?>

        <label>Email</label>
        <input type="email" name="email" required>

        <label>Heslo</label>
        <input type="password" name="password" required>

        <button type="submit" class="btn">Přihlásit se</button>
        <a href="index.php" class="link">Zpět</a>
    </form>
</div>
</body>
</html>