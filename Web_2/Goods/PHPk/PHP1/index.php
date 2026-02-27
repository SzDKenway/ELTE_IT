<?php
declare(strict_types=1); //ne lehessen converzio, pl csak int-el lehet összeadni

$numbers = [1, 2, 3, 4, 5, 6, 7, 8, 9, 10];

function factorial($n): int
{
    if ($n == 0)
    {
        return 1;
    }
    return $n * factorial($n - 1);
}

$fact_results = factorial(5);
echo "Factorial of 5= {$fact_results} <br>";
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h3>1. feladat (faktoriális számítás)</h3>
    <?= "Factorial of 5: {$fact_results} <br>"; ?>

    <?php
    for ($i = 1; $i < 7; $i++) { 
        echo "<h{$i}>Hello world!</h{$i}>";
    }
    ?>

    <?php for($i = 6; $i >= 1; $i--): ?>
        <h<?= $i ?>>Hello Sir</h<?= $i ?>>
    <?php endfor; ?>

    <?php
    function paros($n): bool {
        return $n % 2 === 0;
    }
    ?>
</body>
</html>
