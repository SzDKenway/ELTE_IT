<?php

?>
<!DOCTYPE html>
<html lang="hu">
<head>
    <meta charset="UTF-8">
    <title>Kedvenc receptek</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<h1>Kedvenc receptek</h1>

<table>
    <thead>
        <tr>
            <th>Név</th>
            <th>Típus</th>
            <th>Nehézség</th>
            <th>Idő (perc)</th>
        </tr>
    </thead>
    <tbody>
        <tr class="kozepes">
            <td>Gulyásleves</td>
            <td>leves</td>
            <td>közepes</td>
            <td>90</td>
        </tr>
    </tbody>
    <tfoot>
        <tr>
            <td colspan="4">Átlagos elkészítési idő: 90 perc</td>
        </tr>
    </tfoot>
</table>

<h2>Új recept hozzáadása</h2>

<form method="POST">
    <label>
        Név:
        <input type="text" name="name">
    </label>

    <label>
        Típus:
        <input type="text" name="type">
    </label>

    <label>
        Nehézség:
        <select name="difficulty">
            <option value="">-- válassz --</option>
            <option value="könnyű">könnyű</option>
            <option value="közepes">közepes</option>
            <option value="nehéz">nehéz</option>
        </select>
    </label>

    <label>
        Idő (perc):
        <input type="number" name="time" min="1">
    </label>

    <button type="submit">Mentés</button>
</form>

</body>
</html>
