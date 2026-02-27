<?php
session_start();

if (!isset($_SESSION['username']) || $_SESSION['role'] !== 'admin') {
    header("Location: mainsite.php");
    exit();
}

$products = json_decode(file_get_contents("products.json"), true) ?? [];
$categories = array_unique(array_column($products, 'category'));

$name = $_POST['name'] ?? '';
$category = $_POST['category'] ?? '';
$description = $_POST['description'] ?? '';
$price = $_POST['price'] ?? '';
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (trim($name) === '') {
        $errors[] = "A név megadása kötelező!";
    } elseif (strlen(trim($name)) < 3) {
        $errors[] = "A név legalább 3 karakter hosszú legyen!";
    }

    if (trim($description) === '') {
        $errors[] = "A leírás megadása kötelező!";
    } elseif (strlen(trim($description)) < 10) {
        $errors[] = "A leírás legalább 10 karakter hosszú legyen!";
    }

    if (trim($category) === '') {
        $errors[] = "Kategória kiválasztása kötelező!";
    } elseif (!in_array($category, $categories)) {
        $errors[] = "Nem megfelelő kategória!";
    }

    if (trim($price) === '') {
        $errors[] = "Az ár megadása kötelező!";
    } elseif (!ctype_digit($price) || (int)$price <= 0) {
        $errors[] = "Az ár csak pozitív egész szám lehet!";
    }

    if (empty($errors)) {
        $newProduct = [
            'name' => $name,
            'category' => $category,
            'description' => $description,
            'stock' => 5,
            'price' => (int)$price,
            'image' => 'unknown.png'
        ];

        $products[] = $newProduct;
        file_put_contents('products.json', json_encode($products, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
        header("Location: mainsite.php");
        exit();
    }
}
?>
<!DOCTYPE html>
<html lang="hu">
<head>
    <meta charset="UTF-8">
    <title>Új termék hozzáadása</title>
    <link rel="stylesheet" href="add.css">
</head>
<body>
    <h2>Új termék hozzáadása</h2>
    <form method="POST">
        <label for="name">Termék neve:</label>
        <input type="text" name="name" id="name" value="<?= $name ?>">

        <label for="category">Kategória:</label>
        <select name="category" id="category">
            <option value="">-- Válassz kategóriát --</option>
            <?php foreach ($categories as $cat): ?>
                <option value="<?= $cat ?>" <?= $cat === $category ? 'selected' : '' ?>>
                    <?= $cat ?>
                </option>
            <?php endforeach; ?>
        </select>

        <label for="description">Leírás:</label>
        <textarea name="description" id="description" rows="4"><?= $description ?></textarea>

        <label for="price">Ár (HUF):</label>
        <input type="number" name="price" id="price" value="<?= $price ?>" min="1">

        <button type="submit">Hozzáadás</button>
        <a href="mainsite.php"><button type="button">Vissza a főoldalra</button></a>

        <?php if (!empty($errors)): ?>
            <div class="error-box">
                <strong>Hibák:</strong>
                <ul>
                    <?php foreach ($errors as $e): ?>
                        <li><?= $e ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>
    </form>
</body>
</html>
