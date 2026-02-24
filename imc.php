<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Calculadora de IMC</title>
</head>
<body>

    <h2>Calculadora de IMC</h2>

    <form method="POST">
        <label>Peso (kg):</label><br><br>
        <input type="number" step="0.01" name="peso" min="0" required>
        <br><br>
        <label>Altura (mts):</label><br><br>
        <input type="number" step="0.01" name="altura" min="0" required>
        <br><br>
        <button type="submit">Calcular IMC</button>
    </form>

    <br>

<?php

$imc = null;
$categoria = "";
$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $peso   = isset($_POST["peso"])   ? trim($_POST["peso"])   : "";
    $altura = isset($_POST["altura"]) ? trim($_POST["altura"]) : "";

    if (!is_numeric($peso) || !is_numeric($altura) || $peso <= 0 || $altura <= 0) {
        $error = "Por favor ingresa valores válidos mayores a 0.";
    } else {
        $peso   = (float)$peso;
        $altura = (float)$altura;

        $imc = $peso / ($altura ** 2);

        if ($imc < 18.5) {
            $categoria = "Bajo peso";
        } elseif ($imc < 24.9) {
            $categoria = "Peso normal";
        } elseif ($imc < 29.9) {
            $categoria = "Sobrepeso";
        } else {
            $categoria = "Obesidad";
        }
    }
}
?>

<?php if ($error): ?>
    <p style="color: red;"><?= $error ?></p>

<?php elseif ($imc !== null): ?>
    <h3>Resultado:</h3>
    <p>Tu IMC es: <strong><?= number_format($imc, 2) ?></strong></p>
    <p>Categoría: <strong><?= $categoria ?></strong></p>
<?php endif; ?>

</body>
</html>