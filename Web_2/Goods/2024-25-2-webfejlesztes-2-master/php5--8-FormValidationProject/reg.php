/**
 * Regisztrációs és módosítási űrlap kezelő felhasználói adatokhoz.
 *
 * Ez a szkript lehetővé teszi admin felhasználók számára felhasználói adatok regisztrálását vagy módosítását.
 * A következőket végzi:
 * - Betölti a meglévő felhasználókat és regisztrációs adatokat JSON fájlokból.
 * - Kezeli az űrlap beküldését új vagy meglévő felhasználói rekord létrehozásához/frissítéséhez.
 * - Ellenőrzi a bemeneti mezőket:
 *   - Teljes név: kötelező, legalább két szó.
 *   - E-mail: érvényes e-mail cím szükséges.
 *   - TAJ szám: pontosan 9 számjegy, csak számok.
 *   - Életkor: pozitív egész szám.
 *   - Nem: kötelező, csak 'm' (férfi) vagy 'f' (nő) lehet.
 *   - EULA elfogadása: kötelező.
 * - Sikeres ellenőrzés esetén:
 *   - Elmenti/frissíti a felhasználói regisztrációs adatokat a 'data.json' fájlban.
 *   - Igény esetén létrehoz egy felhasználói profilt a 'users.json'-ban alapértelmezett jelszóval.
 * - Megjeleníti az ellenőrzési hibákat és a sikeres mentés üzenetét.
 * - Nem admin felhasználókat átirányít a kezdőlapra.
 *
 * Elvárt POST paraméterek:
 * - fullname: string, kötelező
 * - email: string, kötelező
 * - img: string (profilkép fájlnév)
 * - id: string, kötelező, 9 számjegy
 * - age: egész szám, kötelező, pozitív
 * - gender: 'm' vagy 'f', kötelező
 * - regdate: string (ÉÉÉÉ-HH-NN), opcionális
 * - notes: string, opcionális
 * - accept: logikai, kötelező
 * - needProfile: logikai, opcionális (ha be van jelölve, létrehoz felhasználói profilt)
 *
 * Session:
 * - Szükséges az 'userid' az $_SESSION-ben, és admin jogosultság.
 *
 * Fájlok:
 * - Olvassa/írja a 'users.json' és 'data.json' fájlokat az aktuális könyvtárban.
 *
 * Kimenet:
 * - HTML űrlapot jelenít meg regisztrációhoz/módosításhoz.
 * - Megjeleníti az ellenőrzési hibákat és a sikeres mentés üzenetét.
 */
<?php
session_start();
$users = json_decode(file_get_contents("users.json"), true);

$regdate = $_POST['regdate'] ?? date('Y-m-d');
$fullname = $_POST['fullname'] ?? '';
$img = $_POST['img'] ?? 'default.svg';
$email = $_POST['email'] ?? '';
$id = $_POST['id'] ?? '';
$age = $_POST['age'] ?? '';
$gender = $_POST['gender'] ?? '';
$accept = $_POST['accept'] ?? false;
$accept = filter_var($accept, FILTER_VALIDATE_BOOLEAN);
$needProfile = $_POST['needProfile'] ?? false;
$needProfile = filter_var($needProfile, FILTER_VALIDATE_BOOLEAN);
$notes = $_POST['notes'] ?? '';
$errors = [];
$current_user = [];

if (isset($_SESSION['userid']) && $users[$_SESSION['userid']]['isAdmin']) {
    if (isset($_GET["id"])) {
        $reg = json_decode(file_get_contents("data.json"), true);
        if (isset($reg[$_GET["id"]])) {
            $current_user = $reg[$_GET["id"]];
            unset($_GET["id"]);
        }
    }

    if (count($_POST) > 0) {
        $errors = [];
        $current_user = [];

        if (trim($fullname) === '')
            $errors['fullname'] = 'Name field is required!';
        else if (count(explode(' ', trim($fullname))) < 2)
            $errors['fullname'] = 'The name should contain at least two words!';

        if (!filter_var($email, FILTER_VALIDATE_EMAIL))
            $errors['email'] = 'The e-mail address is not valid';

        if (strlen($id) != 9)
            $errors['id'] = 'The ID must be 9 digit long!';
        else {
            if (count(array_filter(str_split($id), fn($char) => $char >= '0' && $char <= '9')) != 9)
                $errors['id'] = 'The ID must contain only numbers!';
        }

        if (filter_var($age, FILTER_VALIDATE_INT) === false) {
            $errors['age'] = 'Age must be an integer';
        } else {
            $age = intval($age);
            if ($age < 1) $errors['age'] = 'Age must be positive';
        }

        if (trim($gender) === '') {
            $errors['gender'] = 'Gender field is required';
        } else if ($gender !== 'm' && $gender !== 'f') {
            $errors['gender'] = 'The gender could be only Male or Female';
        }

        if (!$accept)
            $errors['accept'] = 'Please Accept the EULA';

        $errors = array_map(fn($e) => "<span style='color: red'> $e </span>", $errors);

        if (count($errors) == 0) {
            $reg = json_decode(file_get_contents("data.json"), true);
            $reg[$id] = [
                'fullname' => $fullname,
                'id' => $id,
                'email' => $email,
                'img' => $img,
                'age' => $age,
                'gender' => $gender,
                'regdate' => $regdate,
                'notes' => $notes
            ];
            file_put_contents('data.json', json_encode($reg, JSON_PRETTY_PRINT));

            if ($needProfile) {
                $users = json_decode(file_get_contents("users.json"), true);
                $users[$id] = [
                    'id' => $id,
                    'username' => explode("@", $email)[0],
                    'password' => password_hash('user', PASSWORD_DEFAULT),
                    'isAdmin' => false,
                ];
                file_put_contents('users.json', json_encode($users, JSON_PRETTY_PRINT));
            }
        }
    }
} else header('location: index.php');
?>
<!DOCTYPE html>
<html lang="hu">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= isset($_GET["id"]) ? "Modification" : "Registration" ?></title>

    <link rel="stylesheet" href="style.css">
</head>

<body>
    <?php if (count($_POST) > 0 && count($errors) == 0): ?>
        <span style="color: green;">Successfully saved!</span><br>
    <?php endif; ?>
    <form action="reg.php" method="post">
        Full name: <input type="text" name="fullname" value="<?= $current_user["fullname"] ?? $fullname ?>"> <?= $errors['fullname'] ?? '' ?> <br>
        E-mail: <input type="text" name="email" value="<?= $current_user["email"] ??  $email ?>"> <?= $errors['email'] ?? '' ?><br>
        Profile picture: <input type="text" name="img" value="<?= $current_user["img"] ?? $img ?>" accept="image/svg"><br>
        Healthcare ID: <input type="text" name="id" value="<?= $current_user["id"] ?? $id ?>"> <?= $errors['id'] ?? '' ?><br>
        Age: <input type="text" name="age" value="<?= $current_user["age"] ?? $age ?>"> <?= $errors['age'] ?? '' ?><br>
        Gender:
        <input type="radio" name="gender" value="m" <?= $gender == "m" ? 'checked' : '' ?>>Male
        <input type="radio" name="gender" value="f" <?= $gender == "f" ? 'checked' : '' ?>>Female
        <?= $errors['gender'] ?? '' ?><br>
        Registration date: <input type="date" name="regdate" value="<?= $current_user["regdate"] ?? $regdate ?>"><br>
        Note: <br><textarea name="notes"><?= $current_user["notes"] ?? $notes ?></textarea><br>
        <input type="checkbox" name="accept" <?= $accept ? 'checked' : '' ?>> Accept EULA: <?= $errors['accept'] ?? '' ?> <br>
        <input type="checkbox" name="needProfile"> Generate User Profile<br>
        <button type="submit">Save</button>
    </form>

    <a href="index.php">Back to Home</a>
</body>

</html>