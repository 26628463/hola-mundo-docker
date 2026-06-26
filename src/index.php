<?php

$conexion = new mysqli(
    "mysql",
    "usuario",
    "1234",
    "practica"
);

echo "<h1>Hola Mundo desde Docker</h1>";

if ($conexion->connect_error) {
    die("<h2>Error al conectar con MySQL</h2>");
}

echo "<h2>Conexión exitosa a MySQL</h2>";

?>