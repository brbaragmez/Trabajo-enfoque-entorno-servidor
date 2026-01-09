<?php
require_once($_SERVER['DOCUMENT_ROOT'] . '/tienda_zapatillas/php/datos/DatosUsuarios.php');
require_once($_SERVER['DOCUMENT_ROOT'] . '/tienda_zapatillas/php/config/funciones.php');

class NegocioUsuarios {
    private $datos;
    
    public function __construct($conexion) {
        $this->datos = new DatosUsuarios($conexion);
    }
    
    public function validar_login($email, $contrasena) {
        $email = limpiar_entrada($email);
        
        if (empty($email) || empty($contrasena)) {
            return ['error' => 'Email y contraseña son requeridos'];
        }
        
        if (!validar_email($email)) {
            return ['error' => 'Email inválido'];
        }
        
        $usuario = $this->datos->obtener_por_email($email);
        
        if (!$usuario || !password_verify($contrasena, $usuario['contrasena'])) {
            return ['error' => 'Email o contraseña incorrectos'];
        }
        
        if ($usuario['estado'] != 'activo') {
            return ['error' => 'Usuario inactivo'];
        }
        
        return ['exito' => true, 'usuario' => $usuario];
    }
    
    public function validar_registro($nombre, $apellidos, $email, $telefono, $contrasena, $contrasena_conf) {
        $nombre = limpiar_entrada($nombre);
        $apellidos = limpiar_entrada($apellidos);
        $email = limpiar_entrada($email);
        $telefono = limpiar_entrada($telefono);
        
        $errores = [];
        
        if (empty($nombre)) {
            $errores[] = 'El nombre es requerido';
        }
        
        if (empty($apellidos)) {
            $errores[] = 'Los apellidos son requeridos';
        }
        
        if (empty($email)) {
            $errores[] = 'El email es requerido';
        } else if (!validar_email($email)) {
            $errores[] = 'Email inválido';
        } else if ($this->datos->obtener_por_email($email)) {
            $errores[] = 'Email ya registrado';
        }
        
        if (empty($contrasena)) {
            $errores[] = 'La contraseña es requerida';
        } else if (strlen($contrasena) < 6) {
            $errores[] = 'La contraseña debe tener al menos 6 caracteres';
        }
        
        if ($contrasena !== $contrasena_conf) {
            $errores[] = 'Las contraseñas no coinciden';
        }
        
        if (!empty($errores)) {
            return ['error' => implode('<br>', $errores)];
        }
        
        return ['exito' => true];
    }
    
    public function registrar_usuario($nombre, $apellidos, $email, $telefono, $contrasena) {
        $validacion = $this->validar_registro($nombre, $apellidos, $email, $telefono, $contrasena, $contrasena);
        
        if (isset($validacion['error'])) {
            return $validacion;
        }
        
        if ($this->datos->crear_usuario($nombre, $apellidos, $email, $telefono, $contrasena)) {
            return ['exito' => true, 'mensaje' => 'Usuario registrado correctamente'];
        }
        
        return ['error' => 'Error al registrar el usuario'];
    }
    
    public function obtener_usuario($id_usuario) {
        return $this->datos->obtener_por_id($id_usuario);
    }
    
    public function modificar_perfil($id_usuario, $nombre, $apellidos, $email, $telefono, $direccion, $ciudad, $codigo_postal, $pais) {
        $nombre = limpiar_entrada($nombre);
        $apellidos = limpiar_entrada($apellidos);
        $email = limpiar_entrada($email);
        
        if (empty($nombre) || empty($apellidos) || empty($email)) {
            return ['error' => 'Los datos requeridos están vacíos'];
        }
        
        if (!validar_email($email)) {
            return ['error' => 'Email inválido'];
        }
        
        if ($this->datos->modificar_usuario($id_usuario, $nombre, $apellidos, $email, $telefono, $direccion, $ciudad, $codigo_postal, $pais)) {
            return ['exito' => true, 'mensaje' => 'Perfil actualizado correctamente'];
        }
        
        return ['error' => 'Error al actualizar el perfil'];
    }
}
?>
