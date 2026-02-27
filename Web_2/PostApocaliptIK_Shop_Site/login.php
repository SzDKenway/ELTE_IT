<?php
session_start();

$errors = [];
$username = $_POST['username'] ?? "";
$password = $_POST['password'] ?? "";

$users = json_decode(file_get_contents("users.json"), true) ?? [];

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    if (trim($username) === "") {
        $errors[] = "Felhasználónév megadása kötelező!";
    }

    if ($password === "") {
        $errors[] = "Jelszó megadása kötelező!";
    }

    if (empty($errors)) {
        foreach ($users as $user) {
            if ($user['username'] === $username && password_verify($password, $user['password'])) {
                $_SESSION['username'] = $user['username'];
                $_SESSION['email'] = $user['email'];
                $_SESSION['role'] = $user['is_admin'] ? "admin" : "buyer";
                $_SESSION['is_admin'] = $user['is_admin'] ?? false;
                header("Location: MainSite.php");
                exit();
            }
        }
        $errors[] = "Hibás felhasználónév vagy jelszó!";
    }
}
?>

<!DOCTYPE html>
<html lang="hu">
<head>
    <meta charset="UTF-8">
    <title>Bejelentkezés</title>
    <link rel="stylesheet" href="login.css?v=1">
</head>
<body>
    <h2>Bejelentkezés</h2>
    <form method="POST">
        <label for="username">Felhasználónév:</label>
        <input type="text" id="username" name="username" value="<?= $username ?>">

        <label for="password">Jelszó:</label>
        <input type="password" id="password" name="password">

        <div class="button-row">
            <button type="submit">Bejelentkezés</button>
            <a href="MainSite.php" class="btn-secondary">Vissza</a>
        </div>

        <?php if (!empty($errors)): ?>
            <div class="error-box">
                <ul>
                    <?php foreach ($errors as $e): ?><li><?= $e ?></li><?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>
    </form>
</body>
</html>
