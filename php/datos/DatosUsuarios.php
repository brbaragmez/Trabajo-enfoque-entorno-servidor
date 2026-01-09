<?php

require_once($_SERVER['DOCUMENT_ROOT'] . '/tienda_zapatillas/php/config/conexion.php');

class DatosUsuarios {
    private $conexion;
    
    public function __construct($conexion) {
        $this->conexion = $conexion;
    }
    
    public function obtener_por_email($email) {
        $email = mysqli_real_escape_string($this->conexion, $email);
        $query = "SELECT * FROM usuarios WHERE email = '$email'";
        $resultado = mysqli_query($this->conexion, $query);
        
        if ($resultado && mysqli_num_rows($resultado) > 0) {
            return mysqli_fetch_assoc($resultado);
        }
        return null;
    }
    
    public function obtener_por_id($id_usuario) {
        $id_usuario = (int)$id_usuario;
        $query = "SELECT * FROM usuarios WHERE id_usuario = $id_usuario";
        $resultado = mysqli_query($this->conexion, $query);
        
        if ($resultado && mysqli_num_rows($resultado) > 0) {
            return mysqli_fetch_assoc($resultado);
        }
        return null;
    }
    
    public function crear_usuario($nombre, $apellidos, $email, $telefono, $contrasena, $tipo_usuario = 'cliente', $direccion = '', $ciudad = '', $codigo_postal = '', $pais = '') {
        $nombre = mysqli_real_escape_string($this->conexion, $nombre);
        $apellidos = mysqli_real_escape_string($this->conexion, $apellidos);
        $email = mysqli_real_escape_string($this->conexion, $email);
        $telefono = mysqli_real_escape_string($this->conexion, $telefono);
        $contrasena = password_hash($contrasena, PASSWORD_DEFAULT);
        $direccion = mysqli_real_escape_string($this->conexion, $direccion);
        $ciudad = mysqli_real_escape_string($this->conexion, $ciudad);
        $codigo_postal = mysqli_real_escape_string($this->conexion, $codigo_postal);
        $pais = mysqli_real_escape_string($this->conexion, $pais);
        
        $query = "INSERT INTO usuarios (nombre, apellidos, email, telefono, contrasena, tipo_usuario, direccion, ciudad, codigo_postal, pais) 
                  VALUES ('$nombre', '$apellidos', '$email', '$telefono', '$contrasena', '$tipo_usuario', '$direccion', '$ciudad', '$codigo_postal', '$pais')";
        
        return mysqli_query($this->conexion, $query);
    }
    
    public function modificar_usuario($id_usuario, $nombre, $apellidos, $email, $telefono, $direccion, $ciudad, $codigo_postal, $pais) {
        $id_usuario = (int)$id_usuario;
        $nombre = mysqli_real_escape_string($this->conexion, $nombre);
        $apellidos = mysqli_real_escape_string($this->conexion, $apellidos);
        $email = mysqli_real_escape_string($this->conexion, $email);
        $telefono = mysqli_real_escape_string($this->conexion, $telefono);
        $direccion = mysqli_real_escape_string($this->conexion, $direccion);
        $ciudad = mysqli_real_escape_string($this->conexion, $ciudad);
        $codigo_postal = mysqli_real_escape_string($this->conexion, $codigo_postal);
        $pais = mysqli_real_escape_string($this->conexion, $pais);
        
        $query = "UPDATE usuarios SET nombre='$nombre', apellidos='$apellidos', email='$email', telefono='$telefono', 
                  direccion='$direccion', ciudad='$ciudad', codigo_postal='$codigo_postal', pais='$pais' 
                  WHERE id_usuario = $id_usuario";
        
        return mysqli_query($this->conexion, $query);
    }
    
    public function eliminar_usuario($id_usuario) {
        $id_usuario = (int)$id_usuario;
        $query = "DELETE FROM usuarios WHERE id_usuario = $id_usuario";
        return mysqli_query($this->conexion, $query);
    }
    
    public function obtener_todos() {
        $query = "SELECT id_usuario, nombre, apellidos, email, tipo_usuario, estado FROM usuarios";
        $resultado = mysqli_query($this->conexion, $query);
        
        if ($resultado) {
            return mysqli_fetch_all($resultado, MYSQLI_ASSOC);
        }
        return [];
    }
    
    public function cambiar_estado($id_usuario, $estado) {
        $id_usuario = (int)$id_usuario;
        $estado = mysqli_real_escape_string($this->conexion, $estado);
        $query = "UPDATE usuarios SET estado = '$estado' WHERE id_usuario = $id_usuario";
        return mysqli_query($this->conexion, $query);
    }
}
?>
