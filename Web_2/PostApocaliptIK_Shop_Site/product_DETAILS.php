<?php
session_start();

$products = json_decode(file_get_contents("products.json"), true);
$productId = $_GET['id'] ?? '';
$product = $products[$productId] ?? null;
?>
<!DOCTYPE html>
<html lang="hu">
<head>
    <meta charset="UTF-8">
    <title>Termék részletei</title>
    <link rel="stylesheet" href="mainsite.css">
    <script>
        function checkAddItemPermission() {
            <?php if (!isset($_SESSION['username'])): ?>
                alert("Bejelentkezés szükséges a művelethez!");
                return false;
            <?php elseif ($_SESSION['role'] !== 'admin'): ?>
                alert("Csak admin adhat hozzá új terméket!");
                return false;
            <?php else: ?>
                window.location.href = "add-product.php";
                return true;
            <?php endif; ?>
        }

        function checkCartAccess() {
            <?php if (!isset($_SESSION['username']) || $_SESSION['role'] !== 'buyer'): ?>
                alert("A kosár csak bejelentkezett vásárlók számára érhető el!");
                return false;
            <?php else: ?>
                window.location.href = "cart.php";
                return true;
            <?php endif; ?>
        }

        function checkProfileAccess() {
            <?php if (!isset($_SESSION['username'])): ?>
                alert("Bejelentkezés szükséges a profil megtekintéséhez!");
                return false;
            <?php else: ?>
                window.location.href = "profile.php";
                return true;
            <?php endif; ?>
        }

        function preventUnauthorizedAddToCart(event) {
            <?php if (!isset($_SESSION['username']) || $_SESSION['role'] !== 'buyer'): ?>
                event.preventDefault();
                alert("Csak bejelentkezett vásárlók tehetnek terméket a kosárba!");
                return false;
            <?php endif; ?>
        }
    </script>
</head>
<body>
<header>
    <h1>PostApocaliptIK Shop</h1>
    <nav>
        <a href="add_products.php" onclick="return checkAddItemPermission();">Tárgy hozzáadás</a>
        |
        <?php if (isset($_SESSION['username'])): ?>
            <strong><?= $_SESSION['username'] ?></strong>
            (<?= isset($_SESSION['is_admin']) && $_SESSION['is_admin'] ? 'Admin' : 'Vásárló' ?>)
        <?php else: ?>
            Nem vagy bejelentkezve
        <?php endif; ?>
        |
        <a href="#" onclick="return checkProfileAccess();">Profilom</a>
        |
        <a href="#" onclick="return checkCartAccess();">Kosár</a>
        |
        <?php if (isset($_SESSION['username'])): ?>
            <a href="mainsite.php?logout=1">Kijelentkezés</a>
        <?php else: ?>
            <a href="login.php">Bejelentkezés</a> |
            <a href="regist.php">Regisztráció</a>
        <?php endif; ?>
    </nav>
</header>
<main>
    <h2>Termék részletei</h2>
    <?php if ($product): ?>
        <div class="product-detail">
            <img src="images/<?= $product['image'] ?? 'no-image.png' ?>" class="product-image" alt="<?= $product['name'] ?>">
            <h3><?= $product['name'] ?></h3>
            <p>Kategória: <?= $product['category'] ?? 'Nincs megadva' ?></p>
            <p>Ár: <?= $product['price'] ?? 0 ?> HUF</p>
            <p><?= isset($product['stock']) && $product['stock'] > 0 ? "Raktáron: {$product['stock']} db" : "Nincs készleten" ?></p>
            <p>Leírás: <?= $product['description'] ?? 'Nincs leírás' ?></p>
            <div class="button-group">
                <form method="POST" onsubmit="preventUnauthorizedAddToCart(event)">
                    <input type="hidden" name="id" value="<?= $productId ?>">
                    <button type="submit" <?= empty($product['stock']) ? 'disabled class="disabled"' : '' ?>>Kosárba</button>
                </form>
                <a href="mainsite.php"><button>Vissza a főoldalra</button></a>
            </div>
        </div>
    <?php else: ?>
        <p>A termék nem található.</p>
    <?php endif; ?>
</main>
</body>
</html>
