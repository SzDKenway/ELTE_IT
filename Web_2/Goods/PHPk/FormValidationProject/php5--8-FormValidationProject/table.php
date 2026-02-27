/**
 * Felhasználói adatok szűrt listáját adja vissza JSON formátumban admin felhasználók számára.
 *
 * - Elindítja a munkamenetet, és betölti a felhasználói és adat információkat JSON fájlokból.
 * - Ellenőrzi, hogy a jelenlegi munkamenet felhasználója admin-e.
 * - Opcionálisan szűri az adatokat a 'fullname' mező alapján a 'filter' GET paraméterrel.
 * - Minden eredményhez hozzáadja a jelenlegi felhasználó 'isAdmin' státuszát.
 * - A szűrt adatokat szépen formázott JSON tömbként adja vissza.
 *
 * Követelmények:
 * - A 'users.json' és 'data.json' fájloknak létezniük kell, és érvényes JSON-t kell tartalmazniuk.
 * - A munkamenetben szerepelnie kell egy érvényes 'userid' kulcsnak.
 * - Csak admin felhasználók (a users.json 'isAdmin' mezője alapján) férhetnek hozzá az adatokhoz.
 *
 * Kimenet:
 * - Szűrt felhasználói adatok JSON tömbje, minden bejegyzés tartalmaz egy 'isAdmin' mezőt.
 */
<?php
session_start();
$users = json_decode(file_get_contents("users.json"), true);
$result = [];

if (isset($_SESSION['userid']) && $users[$_SESSION['userid']]['isAdmin']) {

    $filter =  $_GET['filter'] ?? '';
    $data = json_decode(file_get_contents("data.json"), true);

    foreach ($data as $value) {
        if (trim($filter) === '' || strpos($value['fullname'], $filter) !== false) {
            $value['isAdmin'] = $users[$_SESSION['userid']]['isAdmin'];
            $result[] = $value;
        }
    }
}

echo json_encode($result, JSON_PRETTY_PRINT);
