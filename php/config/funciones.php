<?php
// funciones para reutilizar en el proyecto

function verificar_autenticacion() {
    if (!isset($_SESSION['id_usuario'])) {
        header('Location: /tienda_zapatillas/index.php');
        exit();
    }
}

function verificar_admin() {
    if (!isset($_SESSION['tipo_usuario']) || $_SESSION['tipo_usuario'] !== 'admin') {
        header('Location: /tienda_zapatillas/index.php');
        exit();
    }
}

function cerrar_sesion() {
    session_destroy();
    header('Location: /tienda_zapatillas/index.php');
    exit();
}
?>
