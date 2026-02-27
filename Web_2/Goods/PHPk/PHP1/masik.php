<?php
// declare(strict_types=1);
// XAMPP helyett lehet: C:\xampp\php\php.exe -S localhost:9000

$page_title = "PHP Bolondozások";
$numbers = [1, 2, 3, 4, 5, 6, 7, 8, 9, 10];

$bevasarloLista = [
    'Zöldségek' => [
        ['nev' => 'paradicsom', 'mennyiseg' => 3, 'mertekegyseg' => 'db', 'ar' => 180],
        ['nev' => 'uborka', 'mennyiseg' => 2, 'mertekegyseg' => 'db', 'ar' => 150],
        ['nev' => 'paprika', 'mennyiseg' => 4, 'mertekegyseg' => 'db', 'ar' => 220],
        ['nev' => 'hagyma', 'mennyiseg' => 1, 'mertekegyseg' => 'kg', 'ar' => 90],
        ['nev' => 'répa', 'mennyiseg' => 0.5, 'mertekegyseg' => 'kg', 'ar' => 60],
    ],
    'Gyümölcsök' => [
        ['nev' => 'alma', 'mennyiseg' => 1.5, 'mertekegyseg' => 'kg', 'ar' => 130],
        ['nev' => 'banán', 'mennyiseg' => 1, 'mertekegyseg' => 'kg', 'ar' => 170],
        ['nev' => 'narancs', 'mennyiseg' => 4, 'mertekegyseg' => 'db', 'ar' => 200],
        ['nev' => 'eper', 'mennyiseg' => 0.25, 'mertekegyseg' => 'kg', 'ar' => 500],
        ['nev' => 'szőlő', 'mennyiseg' => 1, 'mertekegyseg' => 'fürt', 'ar' => 600],
    ],
    'Tejtermékek' => [
        ['nev' => 'tej', 'mennyiseg' => 2, 'mertekegyseg' => 'l', 'ar' => 300],
        ['nev' => 'vaj', 'mennyiseg' => 1, 'mertekegyseg' => 'csomag', 'ar' => 500],
        ['nev' => 'sajt', 'mennyiseg' => 0.3, 'mertekegyseg' => 'kg', 'ar' => 800],
        ['nev' => 'joghurt', 'mennyiseg' => 4, 'mertekegyseg' => 'db', 'ar' => 180],
        ['nev' => 'túró', 'mennyiseg' => 0.5, 'mertekegyseg' => 'kg', 'ar' => 350],
    ],
    'Húsok' => [
        ['nev' => 'csirkemell', 'mennyiseg' => 0.8, 'mertekegyseg' => 'kg', 'ar' => 1200],
        ['nev' => 'darálthús', 'mennyiseg' => 0.5, 'mertekegyseg' => 'kg', 'ar' => 1300],
        ['nev' => 'sonka', 'mennyiseg' => 3, 'mertekegyseg' => 'szelet', 'ar' => 650],
        ['nev' => 'kolbász', 'mennyiseg' => 1, 'mertekegyseg' => 'rúd', 'ar' => 950],
    ],
    'Pékáru' => [
        ['nev' => 'kenyér', 'mennyiseg' => 1, 'mertekegyseg' => 'db', 'ar' => 500],
        ['nev' => 'zsemle', 'mennyiseg' => 6, 'mertekegyseg' => 'db', 'ar' => 80],
        ['nev' => 'croissant', 'mennyiseg' => 3, 'mertekegyseg' => 'db', 'ar' => 250],
    ],
    'Italok' => [
        ['nev' => 'ásványvíz', 'mennyiseg' => 3, 'mertekegyseg' => 'palack', 'ar' => 120],
        ['nev' => 'narancslé', 'mennyiseg' => 1, 'mertekegyseg' => 'l', 'ar' => 600],
        ['nev' => 'tej', 'mennyiseg' => 1, 'mertekegyseg' => 'l', 'ar' => 300],
        ['nev' => 'kávé', 'mennyiseg' => 0.25, 'mertekegyseg' => 'kg', 'ar' => 1500],
    ],
    'Egyebek' => [
        ['nev' => 'tojás', 'mennyiseg' => 10, 'mertekegyseg' => 'db', 'ar' => 60],
        ['nev' => 'liszt', 'mennyiseg' => 1, 'mertekegyseg' => 'kg', 'ar' => 350],
        ['nev' => 'cukor', 'mennyiseg' => 1, 'mertekegyseg' => 'kg', 'ar' => 400],
        ['nev' => 'só', 'mennyiseg' => 1, 'mertekegyseg' => 'csomag', 'ar' => 100],
        ['nev' => 'tészta', 'mennyiseg' => 2, 'mertekegyseg' => 'csomag', 'ar' => 300],
    ]
];

function atlagar($bevasarloLista){ 
    $db = 0;
    $sum = 0;

    foreach ($bevasarloLista as $termekek) {
        foreach ($termekek as $termek) {
            $db++;
            $sum += $termek['ar'];
        }
    }

    return $sum/$db;
}

function factorial(int $n): int
{
    if ($n == 0) {
        return 1;
    }

    return $n * factorial(n: $n - 1);
}

$fact_results = factorial(n: 5);
$atlag = atlagar($bevasarloLista);


?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $page_title ?></title>

    <link rel="stylesheet" href="style.css">
</head>

<body>
    <h3>1.Feladat - Faktoriális számítás</h3>

    <?= "Factorial of 5: {$fact_results}<br>"; ?>

    <h3>2. feladat - Tömbfüggvény</h3>
    <?php
    /*
        print_r(value: array_map(callback: function($n): int{
            return $n * 3;
        },array: array_filter(array: $numbers,callback: function($n): int{
            return $n % 2;
        })));
        */
    print_r(value: array_map(callback: fn($n): int => $n * 3, array: 
    array_filter(array: $numbers,callback: fn($n): int => $n % 2))); // $n % 2 nem nulla akkor bennemarad
    //priint_r : tömb kiírása
    //array_map: tömb elemeit egyesével megkapja, és 3 szorozza
    //array_filter: tömb elemeit egyesével megkapja, és csak azokat adja vissza, amik megfelelnek a feltételnek,

    // array_map(callback: $muvelet, array: $tomb); 
    //array_filter(array: $tomb, callback: $feltetel);
    ?>
    <h3>3. Feladat - Every Own</h3>
    <?php
    function array_every_own(array $arr, callable $fn): bool //callable $fn → Ez a függvény (feltétel), amit minden egyes elemre alkalmazunk
    {
        foreach ($arr as $e)
            if (!$fn($e))
                return false;
        return true;
    }
    $szamok = [5, 8, 12, 4];

    $mindParos = array_every_own($szamok, fn($n) => $n % 2 === 0);

    if ($mindParos) {
        echo "Minden szám páros.";
    } else {
        echo "Van benne páratlan szám is.";
    }

    ?>

    <h3>4. Feladat - Adatból HTML</h3>
    <div class="bevasarlo-lista">
        <?php foreach ($bevasarloLista as $kategoria => $termekek): ?> //kulcs => érték 
            <div class="kategoriak">
                <h2><?= $kategoria ?></h2>
                <?php foreach ($termekek as $termek): ?>
                    <div class="termek-sor <?=  $termek['ar'] > $atlag ? "draga" : "" ?> "> //HA termék ára nagyobb, mint az átlagár ($atlag), akkor kapja meg a "draga" CSS osztályt.
                        <div class="termek-nev"><?= $termek['nev'] ?></div>
                        <div class="termek-mennyiseg"><?=  $termek['mennyiseg'] . " " . $termek['mertekegyseg'] ?></div>
                        <div class="termek-ar"><?= $termek['ar'] . " Ft" ?></div>
                        <div class="termek-osszeg"><?= strval( floatval($termek['mennyiseg']) * floatval($termek['ar'])) . " Ft"  ?></div>
                    </div>
                <?php endforeach ?>
            </div>
        <?php endforeach ?>
    </div>

</body>

</html>