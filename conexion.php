<?php
// conexion.php
$servidor_bd = "localhost";
$usuario_bd = "root";     
$contrasena_bd = "";         
$nombre_bd = "mi_sitio";
$puerto_bd = 3307;

$conexion = new mysqli($servidor_bd, $usuario_bd, $contrasena_bd, $nombre_bd, $puerto_bd);

if ($conexion->connect_errno) {
    die("Error de conexión a la base de datos: " . $conexion->connect_error);
}

// Asegurar caracteres correcto
$conexion->set_charset("utf8mb4");
?>
