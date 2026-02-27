<?php
$nev = $_POST['nev'] ?? "";
$email = $_POST['email'] ?? "";
$age = $_POST['age'] ?? "";
$id = $_POST['id'] ?? "";
$grade = $_POST['grade'] ?? "";
$accept = $_POST['accept'] ?? false;
$accept = filter_var(value: $accept, filter: FILTER_VALIDATE_BOOLEAN);

if (!empty($_POST)) {

    $data = json_decode(json: file_get_contents(filename: 'data.json'), associative: true); // betöltjük a fájlt

    $errors = [];

    if (trim(string: $nev) === "") $errors["nev"] = "Név megadása kötelező";
    else if (strlen(string: trim(string: $nev)) < 8) $errors["nev"] = "Név minimum 8 karakter hosszú kell legyen!";
    else if (count(value: explode(separator: ' ', string: trim(string: $nev))) < 2) $errors["nev"] = "Név minimum 2 szóból kell álljon!";

    if (trim(string: $email) === "") $errors["email"] = "E-mail megadása kötelező";
    else if (filter_var(value: $email, filter: FILTER_VALIDATE_EMAIL) === false) $errors["email"] = "E-mail formátum nem megfelelő (username@example.com)!";

    if (trim(string: $age) === "") $errors["age"] = "Életkor megadása kötelező";
    else if (intval(value: trim(string: $age)) < 12) $errors["age"] = "Az életkor túl alacsony";
    else if (intval(value: trim(string: $age)) > 99) $errors["age"] = "Az életkor túl magas";

    if (trim(string: $id) === "") {
        $errors["id"] = "Igazolvány szám megadása kötelező";
    } else if (!filter_var(value: $id, filter: FILTER_VALIDATE_REGEXP, options: ["options" => ["regexp" => "/^[a-zA-Z]{7}\d{2}$/"]])) { // 7 karakter betű, 2 szám, ^ → elején, / → végén
        $errors["id"] = "Igazolvány szám nem megfelelő formátumú!";
    } else if (strlen(string: trim(string: $id)) < 9) {
        $errors["id"] = "Igazolvány szám túl rövid (minimum 9 karakter)!";
    } else if (array_key_exists(key: $id, array: $data)) {
        $errors["id"] = "Ez az igazolvány szám már létezik!";
    }

    if (array_search(needle: $grade, haystack: ["alt_isk","erettsegi","okj","diploma"]) === false)
        $errors["grade"] = "Nem megfelelő iskolai végzettség";
    
    if (!$accept)
        $errors["checkbox"] = "Feltételek elfogadása kötelező!";

    if (count(value: $errors) == 0) { // Ha nincs hiba, akkor mentjük az adatokat
        $data[$id] = [
            'nev' => $nev,
            'email' => $email,
            'age' => $age,
            'id' => $id,
            'grade' => $grade,
            'regdate' => date(format: 'Y-m-d'),
        ];

        file_put_contents(filename: "data.json", data: json_encode(value: $data, flags: JSON_PRETTY_PRINT)); // fájl mentése
    } else {
        $errors = array_map(
            callback: fn($e): string => "<span class='error'>$e</span>",
            array: $errors
        );
    }
}

?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>

    <link rel="stylesheet" href="style3.css">
</head>

<body>
    <!-- <?= $errors["nev"] ?? "" ?> → ha hibás volt a név, kiírja a hibaüzenetet. -->
    <form action="" method="post">
        <label for="nev">Név:</label><input type="text" name="nev" id="nev" value="<?= trim(string: $nev) ?? "" ?>"><?= $errors["nev"] ?? "" ?><br>
        <label for="email">E-mail:</label><input type="text" name="email" id="email" value="<?= trim(string: $email) ?? "" ?>"><?= $errors["email"] ?? "" ?><br>
        <label for="age">Életkor:</label><input type="text" name="age" id="age" value="<?= trim(string: $age) ?? "" ?>"><?= $errors["age"] ?? "" ?><br>
        <label for="id">Személyi igazolvány száma:</label><input type="text" name="id" id="id" value="<?= trim(string: $id) ?? "" ?>"><?= $errors["id"] ?? "" ?><br>
        <label for="grade">Legmagasabb iskolai végzettség:</label>
        <select name="grade" id="grade">
            <option value="alt_isk" <?= $grade == 'alt_isk'? 'selected' : ''?> >8 általános</option>
            <option value="erettsegi" <?= $grade == 'erettsegi'? 'selected' : ''?>>Érettségi</option>
            <option value="okj" <?= $grade == 'okj'? 'selected' : ''?>>OKJ</option>
            <option value="diploma" <?= $grade == 'diploma'? 'selected' : ''?>>Diploma</option>
        </select><?= $errors["grade"] ?? "" ?>
        <div class="checkbox-group">
            <input type="checkbox" name="accept" id="accept"><label for="accept">Általános szerződési feltételek</label><?= $errors["checkbox"] ?? "" ?>
        </div>
        <button type="submit">Küldés</button>
    </form>
    <!-- 
        <ul>
            <?php foreach ($_SERVER as $key => $value) : ?>
                <li><b><?= $key ?></b>-- <?= $value ?></li>
            <?php endforeach ?>
        </ul>
    -->

</body>

</html>