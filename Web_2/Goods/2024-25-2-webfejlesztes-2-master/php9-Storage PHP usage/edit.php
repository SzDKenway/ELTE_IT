/**
 * Diák szerkesztése oldal
 *
 * Ez a szkript lehetővé teszi egy meglévő diák adatainak szerkesztését, amelyeket egy JSON fájl tárol.
 * 
 * Működés:
 * - Betölti a diák rekordját az azonosító (ID) lekérdezési paraméter alapján.
 * - Ha a diák nem létezik, átirányít az index oldalra.
 * - POST kérés esetén ellenőrzi, hogy minden mező ki van-e töltve.
 * - Ha az ellenőrzés sikeres, frissíti a diák adatait és visszairányít az index oldalra.
 * - Ha az ellenőrzés sikertelen, hibaüzenetet jelenít meg.
 * - Megjelenít egy űrlapot, amely előre kitölti a diák jelenlegi adataival.
 *
 * Függőségek:
 * - Szükséges a 'storage.php' a Storage és JsonIO osztályokhoz.
 * - A diákadatokat a 'storage/students.json' fájlban várja.
 *
 * Változók:
 * - $storage: Storage példány a diákadatokhoz.
 * - $id: Diák azonosítója a GET paraméterből.
 * - $student: A szerkesztendő diák rekordja.
 * - $error: Hibaüzenet az űrlap ellenőrzéséhez.
 */
<?php
require_once 'storage.php';

$storage = new Storage(new JsonIO("storage/students.json"));

$id = $_GET['id'] ?? '';
$student = $storage->findById($id);
$error = '';

if (!$student) {
    header('Location: index.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $grade = trim($_POST['grade'] ?? '');
    $class = trim($_POST['class'] ?? '');
    $subject = trim($_POST['subject'] ?? '');
    $diligence = trim($_POST['diligence'] ?? '');

    if ($name && $grade && $class && $subject && $diligence) {
        $storage->update($id, [
            'id' => $id,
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
    <title>Edit Student</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <form method="post">
        <h2>Edit Student</h2>
        <?php if (!empty($error)): ?>
            <div class="error"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>
        <label>Name: <input type="text" name="name" value="<?= htmlspecialchars($student['name']) ?>" required></label><br><br>
        <label>Grade: <input type="text" name="grade" value="<?= htmlspecialchars($student['grade']) ?>" required></label><br><br>
        <label>Class: <input type="text" name="class" value="<?= htmlspecialchars($student['class']) ?>" required></label><br><br>
        <label>Favorite Subject: <input type="text" name="subject" value="<?= htmlspecialchars($student['subject']) ?>" required></label><br><br>
        <label>Diligence: <input type="text" name="diligence" value="<?= htmlspecialchars($student['diligence']) ?>" required></label><br><br>
        <button type="submit">Update Student</button><br><br>
        <a href="index.php">&larr; Back to list</a>
    </form>
</body>
</html>
