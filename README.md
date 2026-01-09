# Tienda Online de Zapatillas Deportivas

Sistema de tienda online para venta de zapatillas deportivas desarrollado con **PHP**, **MySQL**, **JavaScript** y **CSS3**.

## Descripción del Proyecto

Aplicación web completa con arquitectura de 3 capas que implementa un e-commerce funcional con:
- Autenticación de usuarios (clientes y administradores)
- Catálogo de productos con búsqueda
- Carrito de compras
- Sistema de pedidos
- Panel de administración
- Gestión de productos, usuarios y pedidos

---

## Requisitos Previos

Antes de iniciar, asegúrate de tener instalado:

1. **XAMPP** (versión reciente)
   - Incluye Apache, PHP 7+ y MySQL 5.7+
   - Descarga: [apachefriends.org](https://www.apachefriends.org/)

2. **Git** (opcional, para clonar el repositorio)
   - Descarga: [git-scm.com](https://git-scm.com/)

---

## Guía de Instalación Rápida

### 1. Descargar el Proyecto

**Opción A: Con Git**
```bash
git clone <URL_DEL_REPOSITORIO>
cd tienda_zapatillas
```

**Opción B: Descargar ZIP**
- Descarga el ZIP desde GitHub
- Extrae en: `C:\xampp\htdocs\` (Windows) o `/Applications/XAMPP/htdocs/` (Mac)
- Renombra la carpeta a `tienda_zapatillas`

### 2. Iniciar XAMPP

1. Abre el **XAMPP Control Panel**
2. Inicia los servicios:
   - **Apache** (servidor web)
   - **MySQL** (base de datos)

```
Los servicios deben mostrar "Running" en verde
```

### 3. Crear la Base de Datos

Abre: `http://localhost/phpmyadmin`

1. En la pestaña "SQL", pega el siguiente código:
2. Haz clic en "Ejecutar"

```sql
CREATE DATABASE IF NOT EXISTS tienda_zapatillas;
USE tienda_zapatillas;

CREATE TABLE usuarios (
    id_usuario INT PRIMARY KEY AUTO_INCREMENT,
    nombre VARCHAR(100) NOT NULL,
    apellidos VARCHAR(100) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    telefono VARCHAR(15),
    contrasena VARCHAR(255) NOT NULL,
    tipo_usuario ENUM('cliente', 'admin') DEFAULT 'cliente',
    direccion VARCHAR(200),
    ciudad VARCHAR(50),
    codigo_postal VARCHAR(10),
    pais VARCHAR(50),
    estado ENUM('activo', 'inactivo') DEFAULT 'activo',
    fecha_registro DATETIME DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_email (email),
    INDEX idx_tipo (tipo_usuario)
);

CREATE TABLE productos (
    id_producto INT PRIMARY KEY AUTO_INCREMENT,
    nombre VARCHAR(150) NOT NULL,
    descripcion TEXT,
    marca VARCHAR(100),
    modelo VARCHAR(100),
    precio DECIMAL(10, 2) NOT NULL,
    talla VARCHAR(5),
    color VARCHAR(50),
    stock INT NOT NULL,
    imagen_url VARCHAR(255),
    estado ENUM('disponible', 'descontinuado') DEFAULT 'disponible',
    fecha_creacion DATETIME DEFAULT CURRENT_TIMESTAMP,
    fecha_actualizacion DATETIME ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_nombre (nombre),
    INDEX idx_estado (estado)
);

CREATE TABLE carrito (
    id_carrito INT PRIMARY KEY AUTO_INCREMENT,
    id_usuario INT NOT NULL,
    id_producto INT NOT NULL,
    cantidad INT NOT NULL,
    precio_unitario DECIMAL(10, 2) NOT NULL,
    fecha_agregado DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (id_usuario) REFERENCES usuarios(id_usuario) ON DELETE CASCADE,
    FOREIGN KEY (id_producto) REFERENCES productos(id_producto) ON DELETE CASCADE,
    UNIQUE KEY uk_carrito (id_usuario, id_producto),
    INDEX idx_usuario (id_usuario)
);

CREATE TABLE pedidos (
    id_pedido INT PRIMARY KEY AUTO_INCREMENT,
    id_usuario INT NOT NULL,
    fecha_pedido DATETIME DEFAULT CURRENT_TIMESTAMP,
    total DECIMAL(10, 2) NOT NULL,
    estado ENUM('pendiente', 'confirmado', 'enviado', 'entregado', 'cancelado') DEFAULT 'pendiente',
    FOREIGN KEY (id_usuario) REFERENCES usuarios(id_usuario) ON DELETE CASCADE,
    INDEX idx_usuario (id_usuario),
    INDEX idx_estado (estado)
);

CREATE TABLE detalle_pedidos (
    id_detalle INT PRIMARY KEY AUTO_INCREMENT,
    id_pedido INT NOT NULL,
    id_producto INT NOT NULL,
    cantidad INT NOT NULL,
    precio_unitario DECIMAL(10, 2) NOT NULL,
    subtotal DECIMAL(10, 2) NOT NULL,
    FOREIGN KEY (id_pedido) REFERENCES pedidos(id_pedido) ON DELETE CASCADE,
    FOREIGN KEY (id_producto) REFERENCES productos(id_producto) ON DELETE RESTRICT,
    INDEX idx_pedido (id_pedido)
);

INSERT INTO usuarios (nombre, apellidos, email, contrasena, tipo_usuario, estado) 
VALUES ('Admin', 'Sistema', 'admin@tienda.com', '$2y$10$HFwgx3AqM8k9F8xK7jX2gOQ8Y7zL6mN5pR4sT3uV2wX1yZ9Q8k7Jq', 'admin', 'activo');

INSERT INTO productos (nombre, descripcion, marca, modelo, precio, talla, color, stock, estado) 
VALUES 
('Nike Air Max 90', 'Zapatilla deportiva clásica', 'Nike', 'Air Max 90', 89.99, '42', 'Negro', 10, 'disponible'),
('Adidas Ultraboost 21', 'Zapatilla para running de alto rendimiento', 'Adidas', 'Ultraboost 21', 129.99, '43', 'Blanco', 8, 'disponible'),
('Puma RS-X', 'Zapatilla casual y cómoda', 'Puma', 'RS-X', 79.99, '41', 'Rojo', 15, 'disponible'),
('Reebok Classic Leather', 'Zapatilla clásica versátil', 'Reebok', 'Classic Leather', 69.99, '44', 'Blanco', 12, 'disponible');
```

### 4. Verificar la Conexión a la Base de Datos

Abre: `php/config/conexion.php`

```php
$servidor = "localhost";
$usuario = "root";
$contrasena = "";
$base_datos = "tienda_zapatillas";
```

**Ajusta las credenciales si es necesario.**

---

## Acceder a la Aplicación

Una vez iniciados Apache y MySQL, abre tu navegador y ve a:

```
http://localhost/tienda_zapatillas/index.php
```

---

## Credenciales de Acceso

### Admin (Panel de Administración)
- **Email:** `admin@tienda.com`
- **Contraseña:** `admin123`

---

## Flujo de la Aplicación

### Cliente
1. **Registro/Login** → index.php
2. **Explorar Tienda** → cliente/tienda.php
3. **Agregar al Carrito** → cliente/carrito.php
4. **Confirmar Compra** → cliente/pedidos.php
5. **Ver Historial** → cliente/perfil.php

### Administrador
1. **Login** → index.php (con email admin)
2. **Panel Admin** → admin/dashboard.php
3. **Gestionar Productos** → admin/productos.php
4. **Gestionar Usuarios** → admin/usuarios.php
5. **Ver Pedidos** → admin/pedidos.php

---

## Autor

Proyecto desarrollado como trabajo de enfoque en desarrollo web para la asignatura de servidor por Bárbara Gómez Peñalver.

---

