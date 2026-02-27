/**
 * Ez a szkript mintadiák adatokat generál és elmenti egy JSON fájlba.
 *
 * - 10 véletlenszerű felhasználói profilt tölt le a randomuser.me API-ról (amerikai nemzetiség).
 * - Minden felhasználóból létrehoz egy diák bejegyzést a következőkkel:
 *   - 'name': Nagy kezdőbetűs keresztnév és vezetéknév.
 *   - 'grade': Véletlenszerű egész szám 1 és 12 között.
 *   - 'class': Véletlenszerű betű 'A' és 'D' között.
 *   - 'subject': Véletlenszerűen választva: 'Math', 'History', 'Biology' vagy 'Art'.
 *   - 'diligence': Véletlenszerű egész szám 1 és 5 között.
 * - Minden diák egyedi azonosítóval van ellátva.
 * - Az eredményül kapott tömb pretty-printed JSON-ként kerül mentésre a 'storage/students.json' fájlba.
 * - Üzenetet ír a STDERR-re, amikor a mintaadatok elkészültek.
 */
<?php
$stderr = fopen('php://stderr', 'w');

$response = file_get_contents('https://randomuser.me/api/?results=10&nat=us');
$data = json_decode($response, true);

$students = [];
foreach ($data['results'] as $user) {
    $students[uniqid()] = [
        'name' => ucfirst($user['name']['first']) . ' ' . ucfirst($user['name']['last']),
        'grade' => rand(1, 12),
        'class' => chr(rand(65, 68)), // A–D
        'subject' => ['Math', 'History', 'Biology', 'Art'][array_rand([1, 2, 3, 4])],
        'diligence' => rand(1, 5)
    ];
}

file_put_contents('storage/students.json', json_encode($students, JSON_PRETTY_PRINT));
fwrite(STDERR, "Sample data generated.\n");fwrite($stderr, "Sample data generated.\n");