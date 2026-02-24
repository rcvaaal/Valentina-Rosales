<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Calificador de Frases</title>
</head>
<body>

    <h2>Calificador de Frases Motivacionales</h2>

    <form method="POST">
        <input type="text" name="frase" placeholder="Escribe tu frase motivacional" required>
        <br><br>
        <input type="submit" value="Calificar">
    </form>

    <br>

<?php

$frase       = $_POST["frase"] ?? "";
$nivel_cringe = 0;
$nivel_cursi  = 0;
$nivel_random = 0;

if (!empty($frase)) {

    $cantidad_palabras = str_word_count($frase);
    $nivel_cringe = $cantidad_palabras;
    $nivel_cursi  = $cantidad_palabras;
    $nivel_random = $cantidad_palabras;

    $frase_minuscula = strtolower($frase);

    if (str_contains($frase_minuscula, "te amo")) {
        $nivel_cringe += 5;
        $nivel_cursi  += 10;
        $nivel_random += 0;
    }

    if (str_contains($frase_minuscula, "cuchurrumin")) {
        $nivel_cringe += 10;
        $nivel_cursi  += 0;
        $nivel_random += 1;
    }

    if (str_contains($frase_minuscula, "estoy loca")) {
        $nivel_cringe += 0;
        $nivel_cursi  += 0;
        $nivel_random += 10;
    }

    $aleatorio     = random_int(0, 20);
    $nivel_cringe += $aleatorio;
    $nivel_cursi  += $aleatorio;
    $nivel_random += $aleatorio;
?>

    <h2>Resultado del Análisis</h2>
    <p><strong>Frase:</strong> <?= htmlspecialchars($frase) ?></p>
    <p>Nivel Cringe: <strong><?= $nivel_cringe ?></strong></p>
    <p>Nivel Cursi:  <strong><?= $nivel_cursi ?></strong></p>
    <p>Nivel Random: <strong><?= $nivel_random ?></strong></p>

<?php } ?>

</body>
</html>