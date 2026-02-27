<?php
session_start();

if (isset($_GET['logout'])) {
    session_unset();
    session_destroy();
    header("Location: mainsite.php");
    exit;
}

$products = json_decode(file_get_contents("products.json"), true);

$category = $_GET['category'] ?? '';
$min = $_GET['min'] ?? '';
$max = $_GET['max'] ?? '';

$filtered = [];
$indexMap = []; // szűrt elemek indexe az eredeti products tömbben

foreach ($products as $i => $product) {
    if ($category && ($product['category'] ?? '') !== $category) continue;
    if ($min !== '' && ($product['price'] ?? 0) < $min) continue;
    if ($max !== '' && ($product['price'] ?? 0) > $max) continue;

    $filtered[] = $product;
    $indexMap[] = $i;
}
?>

<!DOCTYPE html>
<html lang="hu">
<head>
    <meta charset="UTF-8">
    <title>PostApocaliptIK Shop</title>
    <link rel="stylesheet" href="mainsite.css">
    <script>
        function checkAddItemPermission() {
            <?php if (!isset($_SESSION['username'])): ?>
                alert("Bejelentkezés szükséges a művelethez!");
                return false;
            <?php elseif (!isset($_SESSION['is_admin']) || !$_SESSION['is_admin']): ?>
                alert("Csak admin adhat hozzá új terméket!");
                return false;
            <?php else: ?>
                window.location.href = "add-product.php";
                return true;
            <?php endif; ?>
        }

        function checkCartAccess() {
            <?php if (!isset($_SESSION['username']) || (isset($_SESSION['is_admin']) && $_SESSION['is_admin'])): ?>
                alert("A kosár csak bejelentkezett vásárlók számára érhető el!");
                return false;
            <?php endif; ?>
        }

        function preventUnauthorizedAddToCart(event) {
            <?php if (!isset($_SESSION['username']) || (isset($_SESSION['is_admin']) && $_SESSION['is_admin'])): ?>
                event.preventDefault();
                alert("Csak bejelentkezett vásárlók tehetnek terméket a kosárba!");
                return false;
            <?php endif; ?>
        }

        function checkProfileAccess() {
            <?php if (!isset($_SESSION['username'])): ?>
                alert("Bejelentkezés szükséges a profil megtekintéséhez!");
                return false;
            <?php else: ?>
                return true;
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
    <h2>Termékek</h2>

    <section id="filters">
        <form method="GET">
            <select name="category">
                <option value="">Mind</option>
                <?php
                $categories = array_unique(array_column($products, 'category'));
                foreach ($categories as $cat) {
                    $selected = $cat === $category ? 'selected' : '';
                    echo "<option value=\"$cat\" $selected>$cat</option>";
                }
                ?>
            </select>
            <input type="number" name="min" placeholder="Min. ár (Ft)" value="<?= $min ?>">
            <input type="number" name="max" placeholder="Max. ár (Ft)" value="<?= $max ?>">
            <button type="submit">Szűrés</button>
        </form>
    </section>

    <section id="product-list">
        <?php foreach ($filtered as $idx => $product): ?>
            <?php $originalIndex = $indexMap[$idx]; ?>
            <div class="product">
                <img src="images/<?= $product['image'] ?? 'no-image.png' ?>" class="product-image" alt="<?= $product['name'] ?? 'Ismeretlen' ?>">
                <h3><?= $product['name'] ?? 'Névtelen termék' ?></h3>
                <p><?= $product['price'] ?? 0 ?> HUF</p>
                <p class="<?= isset($product['stock']) && $product['stock'] > 0 ? 'in-stock' : 'out-of-stock' ?>">
                    <?= isset($product['stock']) && $product['stock'] > 0 ? "Raktáron: {$product['stock']} db" : "Nincs készleten" ?>
                </p>
                <div class="button-group">
                    <form method="POST" action="add_to_cart.php" onsubmit="preventUnauthorizedAddToCart(event)">
                        <input type="hidden" name="id" value="<?= $originalIndex ?>">
                        <button type="submit" <?= empty($product['stock']) ? 'disabled class="disabled"' : '' ?>>Kosárba</button>
                    </form>
                    <form method="GET" action="product_DETAILS.php">
                        <input type="hidden" name="id" value="<?= $originalIndex ?>">
                        <button type="submit">Részletek</button>
                    </form>
                </div>
            </div>
        <?php endforeach; ?>
    </section>
</main>

</body>
</html>
