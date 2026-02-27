/**
 * Ez a szkript egy űrlapot biztosít egy új diák hozzáadásához a tárolóhoz.
 * 
 * Működés:
 * - Betölti a 'storage.php'-t a tároló kezeléséhez.
 * - Létrehoz egy Storage objektumot, amely egy JSON fájlt használ háttérként.
 * - POST kérés esetén:
 *   - Lekéri és megtisztítja a bemeneti mezőket: név, évfolyam, osztály, tantárgy, szorgalom.
 *   - Ellenőrzi, hogy minden mező ki van-e töltve.
 *   - Ha minden rendben, hozzáadja az új diákot a tárolóhoz, majd átirányít az index.php-ra.
 *   - Ha nem, hibaüzenetet jelenít meg.
 * - HTML űrlapot jelenít meg a felhasználói adatbevitelhez.
 *
 * Mezők:
 * - name: Diák neve (szöveg)
 * - grade: Diák évfolyama (szöveg)
 * - class: Diák osztálya (szöveg)
 * - subject: Kedvenc tantárgy (szöveg)
 * - diligence: Szorgalom (szöveg)
 *
 * Függőségek:
 * - storage.php
 * - JsonIO osztály
 * - storage/students.json (adatfájl)
 *
 * Átirányítás:
 * - Sikeres hozzáadás esetén átirányít az index.php-ra.
 *
 * Hibakezelés:
 * - Hibaüzenetet jelenít meg, ha bármelyik mező hiányzik.
 */
<?php
require_once 'storage.php';

$storage = new Storage(new JsonIO("storage/students.json"));

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $grade = trim($_POST['grade'] ?? '');
    $class = trim($_POST['class'] ?? '');
    $subject = trim($_POST['subject'] ?? '');
    $diligence = trim($_POST['diligence'] ?? '');

    if ($name && $grade && $class && $subject && $diligence) {
        $storage->add([
            'name' => $name,
            'grade' => $grade,
            'class' => $class,
            'subject' => $subject,
            'diligence' => $diligence
        ]);
        header('Location: index.php');
        exit;
    }

    $error = "All fields are required.";
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Add Student</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <form method="post">
        <h2>Add New Student</h2>
        <?php if (!empty($error)): ?>
            <div class="error"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>
        <label>Name: <input type="text" name="name" required></label><br><br>
        <label>Grade: <input type="text" name="grade" required></label><br><br>
        <label>Class: <input type="text" name="class" required></label><br><br>
        <label>Favorite Subject: <input type="text" name="subject" required></label><br><br>
        <label>Diligence: <input type="text" name="diligence" required></label><br><br>
        <button type="submit">Add Student</button><br><br>
        <a href="index.php">&larr; Back to list</a><br>
    </form>
</body>
</html>
