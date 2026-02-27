/**
 * Egy regisztrációs bejegyzés törlését kezeli a 'data.json'-ból, ha a felhasználó admin.
 *
 * - Elindítja a session-t a session változók eléréséhez.
 * - Betölti a felhasználói adatokat a 'users.json'-ból.
 * - Ellenőrzi, hogy az 'id' paraméter be van-e állítva a GET kérésben, a felhasználó be van-e jelentkezve,
 *   és hogy a jelenlegi felhasználó admin jogosultságokkal rendelkezik. -- delete.php?id=...
 * - Ha a fenti feltételek teljesülnek és a megadott 'id'-val rendelkező regisztrációs bejegyzés létezik a 'data.json'-ban,
 *   eltávolítja azt, majd frissíti a fájlt.
 * - A művelet után átirányítja a felhasználót az 'index.php'-ra.
 *
 * Biztonság:
 * - Csak akkor engedélyezi a törlést, ha a felhasználó admin.
 * - A hitelesítéshez session-kezelést használ.
 */
<?php
    session_start();
    $users = json_decode(file_get_contents("users.json"), true);
    if (isset($_GET["id"]) && isset($_SESSION['userid']) && $users[$_SESSION['userid']]['isAdmin']) {
        $reg = json_decode(file_get_contents("data.json"), true);
        if (isset($reg[$_GET["id"]])) {
            unset($reg[$_GET["id"]]);
            file_put_contents('data.json',json_encode($reg,JSON_PRETTY_PRINT));
        } 
    }
    
    header('location: index.php');
