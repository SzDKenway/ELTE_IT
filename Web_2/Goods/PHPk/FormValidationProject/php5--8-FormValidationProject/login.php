/**
 * Felhasználói bejelentkezés hitelesítésének kezelése.
 *
 * - Elindítja a munkamenetet (session).
 * - Ellenőrzi, hogy a felhasználó még nincs-e bejelentkezve, és van-e POST adat.
 * - Lekéri a felhasználónevet és jelszót a POST kérésből.
 * - Betölti a felhasználói adatokat egy JSON fájlból ("users.json").
 * - Megkeresi a megadott felhasználónevet a felhasználók között.
 * - Ha talál egyező felhasználót, ellenőrzi a jelszót a password_verify() függvénnyel.
 *   - Ha a jelszó helyes, beállítja a session 'userid' értékét.
 *   - Ha a jelszó hibás, beállítja a session 'loginerror' kódot (2).
 * - Ha nem található egyező felhasználó, beállítja a session 'loginerror' kódot (1).
 * - A feldolgozás után átirányít az 'index.php' oldalra.
 */
<?php
    session_start();
    
    if(!isset($_SESSION['userid']) && count($_POST) > 0){
        $username = $_POST['username'] ?? '';
        $password = $_POST['password'] ?? '';

        $users = json_decode(file_get_contents("users.json"), true);
        $filtered = array_filter($users, fn($u) => $u['username'] === $username);
        $ids = array_keys($filtered);

        if (!empty($ids)) {
            $id = $ids[0];
            if(password_verify($password, $users[$id]['password'])) 
                $_SESSION['userid'] = $id;
            else $_SESSION['loginerror'] = 2;
        } else {
            $_SESSION['loginerror'] = 1;
        }
    }

    header('location: index.php');