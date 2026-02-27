/**
 * Főoldal a betegregisztrációs és kezelő rendszerhez.
 *
 * Funkciók:
 * - Kezeli a felhasználói munkamenetet és hitelesítést.
 * - Bejelentkezési űrlapot jelenít meg a nem hitelesített felhasználóknak, hibajelzéssel sikertelen bejelentkezés esetén.
 * - Bejelentkezett felhasználónak megjeleníti a profiladatokat.
 * - Ha a bejelentkezett felhasználó admin, akkor megjeleníti az összes regisztrált beteg táblázatát, új hozzáadás, módosítás vagy törlés lehetőségével.
 * - A felhasználói és regisztrációs adatokat JSON fájlokból tölti be.
 * - Ügyféloldali táblázatfrissítést biztosít JavaScript segítségével.
 *
 * Változók:
 * - $reg: A "data.json"-ból betöltött regisztrált betegek tömbje.
 * - $loginerror: Hibajelzés a bejelentkezési hibákhoz.
 * - $current_user: A jelenlegi felhasználó adatait tartalmazó tömb.
 * - $users: Az összes felhasználót tartalmazó tömb a "users.json"-ból (admin ellenőrzéshez).
 *
 * Munkamenet változók:
 * - $_SESSION['loginerror']: Bejelentkezési hibakódokat tárol.
 * - $_SESSION['userid']: Az aktuálisan bejelentkezett felhasználó azonosítóját tárolja.
 *
 * Használt fájlok:
 * - data.json: A betegregisztrációs adatokat tárolja.
 * - users.json: A felhasználói fiókadatokat és admin státuszt tárolja.
 * - style.css: Az oldal stíluslapja.
 * - refreshTable.js: JavaScript a beteglista frissítéséhez.
 *
 * Hivatkozott oldalak:
 * - logout.php: Kijelentkezteti a felhasználót.
 * - reg.php: Beteg regisztráció és módosítás.
 * - show.php: Beteg adatainak megjelenítése.
 * - delete.php: Beteg törlése.
 * - login.php: Bejelentkezési űrlap feldolgozása.
 */
 
<?php
session_start();
$reg = json_decode(file_get_contents("data.json"), true);
$loginerror = '';
$current_user = [];
if (isset($_SESSION['loginerror'])) {
    $loginerror = match ($_SESSION['loginerror']) {
        1 => 'The username is incorrect',
        2 => 'Wrong Password',
        default => '',
    };
}

if (isset($_SESSION['userid'])) {
    $current_user = $reg[$_SESSION['userid']];
}

var_dump($_COOKIE);
?>

<!DOCTYPE html>
<html lang="hu">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Main Page</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>
    <?php if (isset($_SESSION['userid'])): ?>
        <h1>Hello, <?= $current_user["fullname"] ?>! (<a href="logout.php">Logout </a> )</h1>
        <img src="./img/<?= $current_user["img"] ?>" alt="">
        <ul>
            <li><a href="mailto:<?= $current_user["email"] ?>"><?= $current_user["email"] ?></a></li>
            <li><?= $current_user["age"] ?></li>
            <li><?= $current_user["gender"] == "m" ? "male" : "female" ?></li>
            <li><?= $current_user["notes"] ?></li>
        </ul>
        <?php
        $users = json_decode(file_get_contents("users.json"), true);
        ?>
        <?php if ($users[$_SESSION['userid']]['isAdmin']): ?>

            <h1>Registered patient (<a href="reg.php">+ Add new </a> )</h1>
            <label for="filter">Search:</label><input type="text" name="filter" id="filter"><button id='refresh'>Refresh</button>
            <table>
                <?php foreach ($reg as $value): ?>
                    <tr>
                        <td><a href="show.php?id=<?= $value["id"] ?>"><?= $value["fullname"] ?></a></td>
                        <td><a href="mailto:<?= $value["email"] ?>"><?= $value["email"] ?></a></td>
                        <td><a href="delete.php?id=<?= $value["id"] ?>">DELETE</a></td>
                        <td><a href="reg.php?id=<?= $value["id"] ?>">MODIFY</a></td>
                    </tr>
                <?php endforeach; ?>
            </table>
            <script src="refreshTable.js"></script>
        <?php endif; ?>
    <?php else: ?>
        <h1>Login</h1>
        <form action="login.php" method="post">
            <label for="username">Username: </label><input type="text" name="username" id="username"><br>
            <label for="password">Password: </label><input type="password" name="password" id="password"><br>
            <button type="submit">Login</button>
        </form>
        <span style='color:red'><?= $loginerror ?? '' ?></span>
    <?php endif; ?>


</body>

</html>