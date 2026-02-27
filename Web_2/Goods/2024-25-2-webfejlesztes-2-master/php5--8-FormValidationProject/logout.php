/**
 * Kijelentkezteti a jelenlegi felhasználót a munkamenet megsemmisítésével, majd átirányít az index oldalra.
 *
 * Ez a szkript elindítja a munkamenetet, törli az összes munkamenet adatot a felhasználó kijelentkeztetéséhez,
 * majd átirányítja a felhasználót az 'index.php' oldalra.
 *
 * Használat:
 *   Ezt a szkriptet meghívva vagy ide navigálva kijelentkeztethető a jelenlegi felhasználó.
 */
<?php
    session_start();
    session_destroy();

    header('location: index.php');
