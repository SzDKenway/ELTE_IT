/**
 * Egy diák rekord törlését kezeli a tárolóból.
 *
 * Ez a szkript egy 'id' paramétert vár GET kérésben, amely azonosítja a törlendő diákot.
 * Ha az 'id' meg van adva, törli a megfelelő diákot a JSON tárolóból.
 * A művelet után visszairányítja a felhasználót az 'index.php' oldalra.
 *
 * Függőségek:
 * - Szükséges a 'storage.php' a Storage és JsonIO osztályokhoz.
 * - A diákadatokat a 'storage/students.json' fájlban tárolja.
 *
 * Használat:
 *   delete.php?id={diak_azonosito}
 */
 
<?php
require_once 'storage.php';

$storage = new Storage(new JsonIO("storage/students.json"));

$id = $_GET['id'] ?? '';

if ($id) {
    $storage->delete($id);
}

header('Location: index.php');
exit;