<?php
session_start();
require_once($_SERVER['DOCUMENT_ROOT'] . '/tienda_zapatillas/php/config/conexion.php');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    die('No autorizado');
}

$email = $_POST['email'] ?? '';
$contrasena = $_POST['contrasena'] ?? '';

if (empty($email) || empty($contrasena)) {
    $_SESSION['error'] = 'Email y contraseña requeridos';
    header('Location: /tienda_zapatillas/index.php');
    exit();
}

$query = "SELECT * FROM usuarios WHERE email = ?";
$stmt = $conexion->prepare($query);
$stmt->bind_param('s', $email);
$stmt->execute();
$resultado = $stmt->get_result();
$usuario = $resultado->fetch_assoc();

if (!$usuario) {
    $_SESSION['error'] = 'Email o contraseña incorrectos';
    header('Location: /tienda_zapatillas/index.php');
    exit();
}

if (!password_verify($contrasena, $usuario['contrasena'])) {
    $_SESSION['error'] = 'Email o contraseña incorrectos';
    header('Location: /tienda_zapatillas/index.php');
    exit();
}

$_SESSION['id_usuario'] = $usuario['id_usuario'];
$_SESSION['nombre'] = $usuario['nombre'];
$_SESSION['tipo_usuario'] = $usuario['tipo_usuario'];

if ($usuario['tipo_usuario'] === 'admin') {
    header('Location: /tienda_zapatillas/admin/dashboard.php');
} else {
    header('Location: /tienda_zapatillas/cliente/tienda.php');
}
exit();
?>
