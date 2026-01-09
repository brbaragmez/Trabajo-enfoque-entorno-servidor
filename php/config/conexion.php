<?php
// Configuración de la base de datos
define('DB_SERVIDOR', 'localhost:3306');
define('DB_USUARIO', 'root');
define('DB_CONTRASENA', '');
define('DB_NOMBRE', 'tienda_zapatillas');

$conexion = mysqli_connect(DB_SERVIDOR, DB_USUARIO, DB_CONTRASENA, DB_NOMBRE);

if (!$conexion) {
    die("Conexión fallida: " . mysqli_connect_error());
}

mysqli_set_charset($conexion, "utf8");

$GLOBALS['conexion'] = $conexion;
?>
