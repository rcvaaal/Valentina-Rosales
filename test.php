<?php

$nombre1 = $_POST['nombre1'];
$nombre2 = $_POST['nombre2'];

$parte1 = substr($nombre1,0,1);
$parte2 = substr($nombre2,0,1);
$alias = $parte1 . $parte2;

$cant1 = strlen($nombre1);
$cant2 = strlen($nombre2);

$porcentaje = 0;

if ($a = str_contains($nombre1, "a")){
    $porcentaje = $porcentaje + 15;
}
if ($a = str_contains($nombre2, "a")){
    $porcentaje = $porcentaje + 15;
}



$porcentaje = $porcentaje + random_int(0, 25);
echo "La cantidad de letras de $nombre1 es: $cant1 <br>";
echo "La cantidad de letras de $nombre2 es: $cant2 <br>";
echo "Número random: $porcentaje <br>";
echo "El alias de $nombre1 y $nombre2 es: $alias <br>";
echo "El porcentaje de compatibilidad es: $porcentaje%";
