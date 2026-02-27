<?php
// Adatok beolvasása POST-ból, trimeléssel
$nev = trim($_POST['nev'] ?? "");
$email = trim($_POST['email'] ?? "");
$jelszo = $_POST['jelszo'] ?? "";
$errors = []; // Hibaüzenetek tárolása

// Ha történt POST kérés
if (!empty($_POST)) { //akkor ellenőrzünk bármit miután elküldtük az űrlapot

    // Név ellenőrzés
    if (trim($nev) === "") {
        $errors["nev"] = "Név megadása kötelező!";
    } else if (strlen(trim($nev)) < 8) {
        $errors["nev"] = "A név legyen minimum 8 karakter hosszú!";
    } else if (count(explode(' ', trim($nev))) < 2) {
        $errors["nev"] = "A név legalább két szóból álljon!";
    }

    // Email ellenőrzés
    if (trim($email) === "") {
        $errors["email"] = "E-mail megadása kötelező!";
    } else if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors["email"] = "Érvénytelen e-mail formátum!";
    }

     // Jelszó ellenőrzés
    if (trim($jelszo) === "") { // <-- új feltétel
        $errors["jelszo"] = "Jelszó megadása kötelező!";
    } else if (strlen($jelszo) < 6) {
        $errors["jelszo"] = "A jelszónak legalább 6 karakter hosszúnak kell lennie!";
    }
}
?>

<!DOCTYPE html>
<html lang="hu">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Űrlap Ellenőrzés</title>
    <style>
        .error {
            color: red;
            font-size: 0.9em;
        }
        input.error-border {
            border: 2px solid red;
        }
    </style>
</head>

<body>
    <h2>Űrlap kitöltése</h2>
    <form action="" method="post"> <!-- Ha beküldik az űrlapot, a kód újratölti az oldalt, és kiírja az esetleges hibákat. -->
        <div>
            <label for="nev">Név:</label>
            <input
                type="text"
                name="nev"
                id="nev"
                value="<?= htmlspecialchars($nev) ?>" //A mező value attribútuma visszatölti a korábban megadott értéket.
                class="<?= isset($errors['nev']) ? 'error-border' : '' ?>" //ha a név hibás akkor piros keret
            >
            <span class="error"><?= $errors["nev"] ?? "" ?></span> <!-- ha van hibaüzenet, akkor kiírja -->
        </div>

        <div>
            <label for="email">Email:</label>
            <input
                type="text"
                name="email"
                id="email"
                value="<?= htmlspecialchars($email) ?>"
                class="<?= isset($errors['email']) ? 'error-border' : '' ?>"
            >
            <span class="error"><?= $errors["email"] ?? "" ?></span>
        </div>
        <div>
            <!-- ha INPUT TYPE="password" akkor ** lesznek a jelszónál -->
            <label for="jelszo">Jelszó:</label>
            <input
                type="password"   
                name="jelszo"
                id="jelszo"
                class="<?= isset($errors['jelszo']) ? 'error-border' : '' ?>"
            >
            <span class="error"><?= $errors["jelszo"] ?? "" ?></span>
        </div>

        <br>
        <button type="submit">Küldés</button>
        
    </form>

    <!-- Debug mód: $_SERVER tartalom kilistázása (opcionális) -->
    <!--
    <ul>
        <?php foreach ($_SERVER as $key => $value): ?>
            <li><b><?= htmlspecialchars($key) ?></b> -- <?= htmlspecialchars($value) ?></li>
        <?php endforeach; ?>
    </ul>
    -->
</body>

</html>
