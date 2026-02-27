<?php

// Recept adatainak betöltése egy JSON fájlból
function loadRecipes($filename) {
    if (!file_exists($filename)) return []; // Ha nem létezik a fájl, térjen vissza üres tömbbel
    $json = file_get_contents($filename);   // Fájl tartalmának beolvasása
    return json_decode($json, true) ?? [];  // JSON dekódolása tömbbé (asszociatív), hiba esetén üres tömb
}

// Recept adatainak MENTÉSE egy JSON fájlba
function saveRecipes($filename, $data) {
    file_put_contents(
        $filename, 
        json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) // Szépen formázott, UTF-8 kompatibilis mentés
    );
}

// Átlagos elkészítési idő kiszámítása
function averageTime($recipes) {
    if (count($recipes) === 0) return 0; // Ha nincs recept, az átlag 0
    return round(array_sum(array_column($recipes, 'time')) / count($recipes)); // 'time' mezők összege / elemszám
}

// A JSON fájl elérési útja
$filename = 'recipes.json';

// Receptek betöltése
$recipes = loadRecipes($filename);

$errors = [];
$name = '';
$type = '';
$difficulty = '';
$time = '';

// Ha az űrlap POST metódussal lett elküldve
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Beküldött adatok beolvasása és előfeldolgozása
    $name = trim($_POST['name'] ?? '');               // Név mező (szóközök levágása)
    $type = trim($_POST['type'] ?? '');               // Típus mező
    $difficulty = $_POST['difficulty'] ?? '';         // Nehézség mező
    $time = intval($_POST['time'] ?? 0);              // Elkészítési idő egész számmá alakítva

    // Validációs ellenőrzések
    if (strlen($name) < 2)
        $errors['name'] = "A név legalább 2 karakter legyen.";

    if (strlen($type) < 3)
        $errors['type'] = "A típus legalább 3 karakter legyen.";

    if (!in_array($difficulty, ['könnyű', 'közepes', 'nehéz']))
        $errors['difficulty'] = "Érvénytelen nehézség.";

    if ($time <= 0)
        $errors['time'] = "Az idő legyen pozitív egész szám.";

    // Ha nincs hiba, akkor mentjük az új receptet
    if (empty($errors)) {
        $recipes[] = [
            'name' => $name,
            'type' => $type,
            'difficulty' => $difficulty,
            'time' => $time
        ];

        // Receptek rendezése elkészítési idő szerint növekvően
        usort($recipes, fn($a, $b) => $a['time'] <=> $b['time']);

        // Receptek mentése a fájlba
        saveRecipes($filename, $recipes);

        // Átirányítás az oldalra, hogy elkerüljük a form újraküldést (refresh utáni duplikáció)
        header("Location: " . $_SERVER['PHP_SELF']);
        exit;
    }
}

?>
<!--------------------------- HTML rész ------------------------->
<!DOCTYPE html>
<html lang="hu">
<head>
    <meta charset="UTF-8">
    <title>Kedvenc receptek – megoldás</title> 
    <link rel="stylesheet" href="style.css"> 
</head>
<body>

<h1>Kedvenc receptek</h1>

<table>
    <thead>
        <tr>
            <th>Név</th>
            <th>Típus</th>
            <th>Nehézség</th>
            <th>Idő (perc)</th>
        </tr>
    </thead>
    <tbody>
        <!-- PHP ciklus, amely végigmegy az összes recepten és soronként megjeleníti -->
        <?php foreach ($recipes as $recipe): ?>
            <tr class="<?= htmlspecialchars($recipe['difficulty']) ?>"> <!-- Sor CSS osztálya a nehézség alapján -->
                <td><?= htmlspecialchars($recipe['name']) ?></td> <!-- Név megjelenítése -->
                <td><?= htmlspecialchars($recipe['type']) ?></td> <!-- Típus megjelenítése -->
                <td><?= htmlspecialchars($recipe['difficulty']) ?></td> <!-- Nehézség megjelenítése -->
                <td><?= htmlspecialchars($recipe['time']) ?></td> <!-- Idő megjelenítése -->
            </tr>
        <?php endforeach; ?>
    </tbody>
    <tfoot> <!-- Táblázat lábléce -->
        <tr>
            <td colspan="4">Átlagos elkészítési idő: <?= averageTime($recipes) ?> perc</td> <!-- Átlagos idő kiírása -->
        </tr>
    </tfoot>
</table>

<h2>Új recept hozzáadása</h2> <!-- Űrlap címe -->

<!----------------------- Receptbeküldő űrlap ------------------>
<form method="POST"> <!-- POST metódusú form beküldés, visszatér ugyanide -->

    <!-- Név mező -->
    <label>
        Név:
        <input type="text" name="name" value="<?= htmlspecialchars($name) ?>"> <!-- Felhasználó által korábban megadott érték -->
        <div class="error"><?= $errors['name'] ?? '' ?></div> <!-- Hibák megjelenítése, ha van -->
    </label>

    <!-- Típus mező -->
    <label>
        Típus:
        <input type="text" name="type" value="<?= htmlspecialchars($type) ?>"> <!-- Korábban megadott típus -->
        <div class="error"><?= $errors['type'] ?? '' ?></div> <!-- Hibaüzenet típussal kapcsolatban -->
    </label>

    <!-- Nehézség kiválasztása legördülő listából -->
    <label>
        Nehézség:
        <select name="difficulty">
            <option value="">-- válassz --</option> <!-- Alapértelmezett üres opció -->
            <option value="könnyű" <?= $difficulty === 'könnyű' ? 'selected' : '' ?>>könnyű</option>
            <option value="közepes" <?= $difficulty === 'közepes' ? 'selected' : '' ?>>közepes</option>
            <option value="nehéz" <?= $difficulty === 'nehéz' ? 'selected' : '' ?>>nehéz</option>
        </select>
        <div class="error"><?= $errors['difficulty'] ?? '' ?></div> <!-- Hibák a nehézség mezőre -->
    </label>

    <!-- Idő mező -->
    <label>
        Idő (perc):
        <input type="number" name="time" value="<?= htmlspecialchars($time) ?>"> <!-- Beküldött idő visszatöltése -->
        <div class="error"><?= $errors['time'] ?? '' ?></div> <!-- Hibák az idő mezőre -->
    </label>

    
    <button type="submit">Mentés</button> 
</form>

</body>
</html>
