<?php
// conexion a InfinityFree
$servidor_bd   = "sql308.infinityfree.com";   
$usuario_bd    = "if0_40469595";              
$contrasena_bd = "nXTiElacbtpr2";          
$nombre_bd     = "if0_40469595_mi_sitio";     

$conexion = new mysqli($servidor_bd, $usuario_bd, $contrasena_bd, $nombre_bd);

if ($conexion->connect_errno) {
    die("Error de conexión (" . $conexion->connect_errno . "): " . $conexion->connect_error);
}

$conexion->set_charset("utf8mb4");
?>
