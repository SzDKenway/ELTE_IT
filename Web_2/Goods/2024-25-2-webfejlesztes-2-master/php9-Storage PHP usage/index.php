/**
 * Diáknyilvántartó Főoldal
 *
 * Ez a szkript megjeleníti a diákok listáját, amelyeket egy JSON tároló fájlból tölt be.
 * Lehetővé teszi a diákok szűrését évfolyam és osztály szerint GET paraméterekkel.
 * A diákokat egy táblázatban jeleníti meg, szerkesztési és törlési lehetőségekkel.
 * 
 * Funkciók:
 * - Diákadatok betöltése a Storage és JsonIO osztályok segítségével.
 * - Diákok szűrése 'grade' (évfolyam) és 'class' (osztály) lekérdezési paraméterek alapján.
 * - Diákok megjelenítése táblázatban: név, évfolyam, osztály, kedvenc tantárgy, szorgalom.
 * - Szerkesztési és törlési hivatkozások minden diákhoz.
 * - Szűrő űrlap és új diák hozzáadása gomb.
 *
 * Függőségek:
 * - storage.php: Tartalmazza a Storage és JsonIO osztályokat az adatkezeléshez.
 * - style.css: Stíluslap az oldal elrendezéséhez és megjelenéséhez.
 *
 * GET paraméterek:
 * - grade: (opcionális) Diákok szűrése évfolyam szerint (részleges egyezés, nem érzékeny a kis- és nagybetűkre).
 * - class: (opcionális) Diákok szűrése osztály szerint (részleges egyezés, nem érzékeny a kis- és nagybetűkre).
 *
 * Példa használatra:
 *   index.php?grade=10&class=A
 */
<?php
// index.php
require_once 'storage.php';

$storage = new Storage(new JsonIO("storage/students.json"));

$filter_grade = trim($_GET['grade'] ?? '');
$filter_class = trim($_GET['class'] ?? '');

$students = $storage->findMany(function($student) use ($filter_grade, $filter_class) {
    $grade_match = $filter_grade === '' || stripos((string)((array)$student)['grade'], $filter_grade) !== false;
    $class_match = $filter_class === '' || stripos((string)((array)$student)['class'], $filter_class) !== false;
    return $grade_match && $class_match;
});
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Student Registry</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h1>Student Registry</h1>
    <form method="get" class="filter-form">
        <label>Grade: <input type="text" name="grade" value="<?= htmlspecialchars($filter_grade) ?>"></label>
        <label>Class: <input type="text" name="class" value="<?= htmlspecialchars($filter_class) ?>"></label>
        <button type="submit">Filter</button>
        <a href="index.php">Clear</a>
    </form>

    <table>
        <tr>
            <th>Name</th><th>Grade</th><th>Class</th><th>Favorite Subject</th><th>Diligence</th><th>Actions</th>
        </tr>
        <?php if (empty($students)): ?>
        <tr>
            <td colspan="6" style="text-align: center; color: #888;">No students found.</td>
        </tr>
        <?php endif; ?>
        <?php foreach ($students as $id => $student): ?>
        <tr>
            <td><?= htmlspecialchars($student['name']) ?></td>
            <td><?= htmlspecialchars($student['grade']) ?></td>
            <td><?= htmlspecialchars($student['class']) ?></td>
            <td><?= htmlspecialchars($student['subject']) ?></td>
            <td><?= htmlspecialchars($student['diligence']) ?></td>
            <td class="actions">
                <a href="edit.php?id=<?= $id ?>">Edit</a>
                <a href="delete.php?id=<?= $id ?>" onclick="return confirm('Are you sure you want to delete this student?');">Delete</a>
            </td>
        </tr>
        <?php endforeach; ?>
    </table>

    <a class="add-button" href="add.php">+ Add New Student</a>
</body>
</html>