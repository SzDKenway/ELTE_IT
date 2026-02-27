<?php
session_start();

$username = $_POST['username'] ?? "";
$email = $_POST['email'] ?? "";
$password = $_POST['password'] ?? "";
$password2 = $_POST['password2'] ?? "";
$role = $_POST['role'] ?? "";
$errors = [];

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    if (trim($username) === "" || strlen(trim($username)) < 3) {
        $errors[] = "Felhasználónév legalább 3 karakter kell legyen!";
    }
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Az e-mail cím formátuma nem megfelelő!";
    }
    if ($password === "" || strlen(trim($password)) < 6) {
        $errors[] = "Jelszónak legalább 6 karakteresnek kell lennie!";
    }
    if ($password !== $password2) {
        $errors[] = "A jelszavak nem egyeznek!";
    }
    if ($role === "") {
        $errors[] = "Szerep kiválasztása kötelező!";
    }

    $users = json_decode(file_get_contents("users.json"), true) ?? [];

    foreach ($users as $u) {
        if ($u['username'] === $username) {
            $errors[] = "A felhasználónév már foglalt!";
            break;
        }
        if ($u['email'] === $email) {
            $errors[] = "Az e-mail cím már használatban van!";
            break;
        }
    }

    if (empty($errors)) {
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
        $users[] = [
            'username' => $username,
            'email' => $email,
            'password' => $hashedPassword,
            'is_admin' => ($role === 'admin')
        ];
        file_put_contents("users.json", json_encode($users, JSON_PRETTY_PRINT));
        $_SESSION['username'] = $username;
        $_SESSION['email'] = $email;
        $_SESSION['role'] = $role;
        $_SESSION['is_admin'] = ($role === 'admin');
        header("Location: MainSite.php");
        exit();
    }
}
?>
<!DOCTYPE html>
<html lang="hu">
<head>
    <meta charset="UTF-8">
    <title>Regisztráció</title>
    <link rel="stylesheet" href="login.css?v=1">
</head>
<body>
    <h2>Regisztráció</h2>
    <form method="POST" novalidate>
        <label for="username">Felhasználónév:</label>
        <input type="text" id="username" name="username" value="<?= $username ?>">

        <label for="email">E-mail:</label>
        <input type="email" id="email" name="email" value="<?= $email ?>">

        <label for="password">Jelszó:</label>
        <input type="password" id="password" name="password">

        <label for="password2">Jelszó újra:</label>
        <input type="password" id="password2" name="password2">

        <label>Szerep:</label>
        <div class="radio-group">
            <label><input type="radio" name="role" value="buyer" <?= $role === "buyer" ? "checked" : "" ?>> Vásárló</label>
            <label><input type="radio" name="role" value="admin" <?= $role === "admin" ? "checked" : "" ?>> Admin</label>
        </div>

        <div class="button-row">
            <button type="submit">Regisztráció</button>
            <a href="MainSite.php" class="btn-secondary">Vissza a főoldalra</a>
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
