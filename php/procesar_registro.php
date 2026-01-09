<?php
session_start();
require_once($_SERVER['DOCUMENT_ROOT'] . '/tienda_zapatillas/php/config/conexion.php');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    die('No autorizado');
}

$nombre = $_POST['nombre'] ?? '';
$apellidos = $_POST['apellidos'] ?? '';
$email = $_POST['email'] ?? '';
$contrasena = $_POST['contrasena'] ?? '';
$contrasena_conf = $_POST['contrasena_conf'] ?? '';

if (empty($nombre) || empty($apellidos) || empty($email) || empty($contrasena)) {
    $_SESSION['error'] = 'Todos los campos son requeridos';
    header('Location: /tienda_zapatillas/index.php');
    exit();
}

if (strlen($contrasena) < 6) {
    $_SESSION['error'] = 'La contraseña debe tener al menos 6 caracteres';
    header('Location: /tienda_zapatillas/index.php');
    exit();
}

if ($contrasena !== $contrasena_conf) {
    $_SESSION['error'] = 'Las contraseñas no coinciden';
    header('Location: /tienda_zapatillas/index.php');
    exit();
}

$query = "SELECT id_usuario FROM usuarios WHERE email = ?";
$stmt = $conexion->prepare($query);
$stmt->bind_param('s', $email);
$stmt->execute();
if ($stmt->get_result()->num_rows > 0) {
    $_SESSION['error'] = 'El email ya está registrado';
    header('Location: /tienda_zapatillas/index.php');
    exit();
}

$contrasena_hash = password_hash($contrasena, PASSWORD_DEFAULT);
$query = "INSERT INTO usuarios (nombre, apellidos, email, contrasena, tipo_usuario) VALUES (?, ?, ?, ?, 'cliente')";
$stmt = $conexion->prepare($query);
$stmt->bind_param('ssss', $nombre, $apellidos, $email, $contrasena_hash);

if ($stmt->execute()) {
    $_SESSION['exito'] = 'Registro completado. Inicia sesión.';
    header('Location: /tienda_zapatillas/index.php');
} else {
    $_SESSION['error'] = 'Error al registrar. Intenta de nuevo.';
    header('Location: /tienda_zapatillas/index.php');
}
exit();
?>
