<?php
session_start();
require_once($_SERVER['DOCUMENT_ROOT'] . '/tienda_zapatillas/php/config/funciones.php');
require_once($_SERVER['DOCUMENT_ROOT'] . '/tienda_zapatillas/php/config/conexion.php');

verificar_admin();

$query = "SELECT id_usuario, nombre, apellidos, email, tipo_usuario, estado FROM usuarios ORDER BY id_usuario DESC";
$resultado = $conexion->query($query);
$usuarios = $resultado->fetch_all(MYSQLI_ASSOC);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestionar Usuarios</title>
    <link rel="stylesheet" href="/tienda_zapatillas/css/estilos.css">
</head>
<body>
    <nav class="navbar admin-navbar">
        <div class="container">
            <div class="navbar-brand">
                <h1>Panel Administrador</h1>
            </div>
            <ul class="navbar-menu">
                <li><a href="/tienda_zapatillas/admin/dashboard.php">Dashboard</a></li>
                <li><a href="/tienda_zapatillas/admin/productos.php">Productos</a></li>
                <li><a href="/tienda_zapatillas/admin/usuarios.php" class="active">Usuarios</a></li>
                <li><a href="/tienda_zapatillas/admin/pedidos.php">Pedidos</a></li>
                <li><a href="/tienda_zapatillas/logout.php">Cerrar Sesión</a></li>
            </ul>
        </div>
    </nav>

    <div class="container">
        <h2>Gestionar Usuarios</h2>

        <table class="tabla-admin" style="width: 100%; border-collapse: collapse;">
            <thead>
                <tr style="border-bottom: 2px solid #ddd;">
                    <th style="padding: 10px; text-align: left;">Nombre</th>
                    <th style="padding: 10px;">Email</th>
                    <th style="padding: 10px;">Tipo</th>
                    <th style="padding: 10px;">Estado</th>
                    <th style="padding: 10px;">Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($usuarios as $usuario): ?>
                <tr style="border-bottom: 1px solid #eee;">
                    <td style="padding: 10px;"><?php echo $usuario['nombre'] . ' ' . $usuario['apellidos']; ?></td>
                    <td style="padding: 10px;"><?php echo $usuario['email']; ?></td>
                    <td style="padding: 10px;"><?php echo ucfirst($usuario['tipo_usuario']); ?></td>
                    <td style="padding: 10px;">
                        <form method="POST" action="/tienda_zapatillas/php/procesar_admin.php" style="display: inline;">
                            <input type="hidden" name="accion" value="cambiar_estado_usuario">
                            <input type="hidden" name="id_usuario" value="<?php echo $usuario['id_usuario']; ?>">
                            <select name="estado" onchange="this.form.submit()">
                                <option value="activo" <?php if ($usuario['estado'] === 'activo') echo 'selected'; ?>>Activo</option>
                                <option value="inactivo" <?php if ($usuario['estado'] === 'inactivo') echo 'selected'; ?>>Inactivo</option>
                            </select>
                        </form>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</body>
</html>
