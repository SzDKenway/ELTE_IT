/**
 * Felhasználó részletes adatainak megjelenítése.
 *
 * Ez a szkript ellenőrzi, hogy a jelenlegi munkamenet felhasználója admin-e, vagy a megtekinteni kívánt profil tulajdonosa-e
 * (az 'id' GET paraméter alapján). Jogosultság esetén betölti a felhasználó adatait a 'data.json' állományból,
 * és megjeleníti a kiválasztott felhasználó részleteit: teljes név, profilkép, e-mail, életkor, nem,
 * regisztráció dátuma és megjegyzések.
 *
 * Hozzáférés-ellenőrzés:
 * - Csak adminok vagy saját profiljukat megtekintő felhasználók láthatják az adatokat.
 * - Jogosulatlan hozzáférés esetén átirányítás az 'index.php'-ra.
 *
 * Adatforrások:
 * - 'users.json': Felhasználói hitelesítési és adminisztrátori adatok.
 * - 'data.json': Felhasználói profiladatok.
 *
 * Kimenet:
 * - HTML oldal jelenik meg a felhasználó adataival.
 *
 */
<?php
session_start();
$users = json_decode(file_get_contents("users.json"), true);
if (isset($_GET["id"]) && isset($_SESSION['userid']) && ($users[$_SESSION['userid']]['isAdmin'] || $_SESSION['userid'] === $_GET["id"])) {
    $reg = json_decode(file_get_contents("data.json"), true);
    if (isset($reg[$_GET["id"]])) {
        $current_user = $reg[$_GET["id"]];
    } else {
        header('Location: index.php');
        exit();
    }
} else {
    header('Location: index.php');
    exit();
}
?>

<!DOCTYPE html>
<html lang="hu">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Show User Data</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>
    <h1><?= $current_user["fullname"] ?></h1>
    <img src="./img/<?= $current_user["img"] ?>" alt="">
    <ul>
        <li><a href="mailto:<?= $current_user["email"] ?>"><?= $current_user["email"] ?></a></li>
        <li><?= $current_user["age"] ?></li>
        <li><?= $current_user["gender"] == "m" ? "male" : "female" ?></li>
        <li><?= $current_user["regdate"] ?></li>
        <li><?= $current_user["notes"] ?></li>
    </ul>

    <a href="index.php">Back to Home</a>
</body>

</html>