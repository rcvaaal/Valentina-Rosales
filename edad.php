<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Tiempo Vivido</title>
</head>
<body>

    <h2>Calculadora de Tiempo Vivido</h2>

    <form method="POST">
        <label>Ingresa tu edad:</label><br><br>
        <input type="number" name="edad" min="0" required>
        <br><br>
        <button type="submit">Calcular</button>
    </form>

    <br>

<?php

$dias = $horas = $minutos = null;
$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $edad = isset($_POST["edad"]) ? trim($_POST["edad"]) : "";

    if ($edad === "" || !is_numeric($edad) || $edad < 0) {
        $error = "Por favor ingresa una edad válida (número mayor o igual a 0).";
    } else {
        $edad = (float)$edad;

        $dias    = $edad * 365;
        $horas   = $dias * 24;
        $minutos = $horas * 60;
    }
}
?>

<?php if ($error): ?>
    <p style="color: red;"><?= $error ?></p>

<?php elseif ($dias !== null): ?>
    <h3>Has vivido aproximadamente:</h3>
    <ul>
        <li><strong><?= number_format($dias) ?></strong> días</li>
        <li><strong><?= number_format($horas) ?></strong> horas</li>
        <li><strong><?= number_format($minutos) ?></strong> minutos</li>
    </ul>
<?php endif; ?>

</body>
</html>