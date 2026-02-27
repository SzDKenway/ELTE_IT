<?php

function loadRecipes($filename) {
    if (!file_exists($filename)) return [];
    $json = file_get_contents($filename);
    return json_decode($json, true) ?? [];
}

function saveRecipes($filename, $data) {
    file_put_contents($filename, json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
}

function averageTime($recipes) {
    if (count($recipes) === 0) return 0;
    return round(array_sum(array_column($recipes, 'time')) / count($recipes));
}

$filename = 'recipes.json';
$recipes = loadRecipes($filename);

$errors = [];
$name = '';
$type = '';
$difficulty = '';
$time = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $type = trim($_POST['type'] ?? '');
    $difficulty = $_POST['difficulty'] ?? '';
    $time = intval($_POST['time'] ?? 0);

    // Validáció
    if (strlen($name) < 2) $errors['name'] = "A név legalább 2 karakter legyen.";
    if (strlen($type) < 3) $errors['type'] = "A típus legalább 3 karakter legyen.";
    if (!in_array($difficulty, ['könnyű', 'közepes', 'nehéz'])) $errors['difficulty'] = "Érvénytelen nehézség.";
    if ($time <= 0) $errors['time'] = "Az idő legyen pozitív egész szám.";

    if (empty($errors)) {
        $recipes[] = [
            'name' => $name,
            'type' => $type,
            'difficulty' => $difficulty,
            'time' => $time
        ];
        usort($recipes, fn($a, $b) => $a['time'] <=> $b['time']);
        saveRecipes($filename, $recipes);
        header("Location: " . $_SERVER['PHP_SELF']);
        exit;
    }
}
?>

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
        <?php foreach ($recipes as $recipe): ?>
            <tr class="<?= htmlspecialchars($recipe['difficulty']) ?>">
                <td><?= htmlspecialchars($recipe['name']) ?></td>
                <td><?= htmlspecialchars($recipe['type']) ?></td>
                <td><?= htmlspecialchars($recipe['difficulty']) ?></td>
                <td><?= htmlspecialchars($recipe['time']) ?></td>
            </tr>
        <?php endforeach; ?>
    </tbody>
    <tfoot>
        <tr>
            <td colspan="4">Átlagos elkészítési idő: <?= averageTime($recipes) ?> perc</td>
        </tr>
    </tfoot>
</table>

<h2>Új recept hozzáadása</h2>

<form method="POST">
    <label>
        Név:
        <input type="text" name="name" value="<?= htmlspecialchars($name) ?>">
        <div class="error"><?= $errors['name'] ?? '' ?></div>
    </label>

    <label>
        Típus:
        <input type="text" name="type" value="<?= htmlspecialchars($type) ?>">
        <div class="error"><?= $errors['type'] ?? '' ?></div>
    </label>

    <label>
        Nehézség:
        <select name="difficulty">
            <option value="">-- válassz --</option>
            <option value="könnyű" <?= $difficulty === 'könnyű' ? 'selected' : '' ?>>könnyű</option>
            <option value="közepes" <?= $difficulty === 'közepes' ? 'selected' : '' ?>>közepes</option>
            <option value="nehéz" <?= $difficulty === 'nehéz' ? 'selected' : '' ?>>nehéz</option>
        </select>
        <div class="error"><?= $errors['difficulty'] ?? '' ?></div>
    </label>

    <label>
        Idő (perc):
        <input type="number" name="time" value="<?= htmlspecialchars($time) ?>">
        <div class="error"><?= $errors['time'] ?? '' ?></div>
    </label>

    <button type="submit">Mentés</button>
</form>

</body>
</html>
