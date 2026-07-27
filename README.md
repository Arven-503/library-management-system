# Sistema de Gestión Bibliotecaria

Aplicación web desarrollada en PHP utilizando Programación Orientada a Objetos (POO) y 
MySQL para la administración de una biblioteca.

El sistema permite gestionar libros, usuarios y préstamos mediante operaciones CRUD, 
utilizando PDO para la conexión con la base de datos y aplicando conceptos como 
encapsulamiento, clases, métodos, getters/setters y relaciones entre tablas.

---

# Tecnologías utilizadas

- PHP 8+
- MySQL
- PDO
- HTML5
- CSS
- XAMPP
- Programación Orientada a Objetos (POO)

---

# Requisitos del sistema

Antes de ejecutar el proyecto se necesita:

- XAMPP instalado.
- Apache activo.
- MySQL activo.
- PHP 8 o superior.
- Navegador web.

---

# Instalación

## 1. Descargar el proyecto

Clonar el repositorio o descargarlo como ZIP.

Colocar la carpeta del proyecto dentor de:

C:\xampp\htdocs

Ejemplo:

C:\xampp\htdocs\library-management-system

---

## 2. Configurar la base de datos

1. Iniciar **Apache** y **MySQL** desde XAMPP.

2. Abrir phpMyAdmin:

http://localhost/phpmyadmin

3. Importar el archivo:

biblioteca.sql

El script creará automáticamente la base de datos:

biblioteca

con las siguientes tablas:

- `libros`
- `usuarios`
- `prestamos`

---

## 3. Configurar conexión a MySQL

Archivo:

classes/Database.php

Configuración utilizada por defecto:

Host: localhost
Base de datos: biblioteca
Usuario: root
Contraseña: 

Si la configuración de MySQL es diferente, modificar estos valores en el archivo.

---

## 4. Ejecutar el proyecto

Abrir el navegador y acceder a:

http://localhost/library-management-system/

---

# Estructura del proyecto

library-management-system

│
├── index.php
├── biblioteca.sql
├── README.md
│
└── classes
    ├── Database.php
    ├── Biblioteca.php
    ├── Libro.php
    ├── Usuario.php
    └── Prestamo.php

---

# Funcionalidades implementadas

## Gestión de libros

Permite:

- Crear nuevos libros.
- Mostrar catálogo de libros.
- Editar información de libros.
- Eliminar libros.
- Controlar cantidad disponible.

Datos gestionados:

- Título.
- Autor.
- ISBN.
- Cantidad disponible.

---

## Gestión de usuarios

Permite:

- Registrar usuarios.
- Mostrar usuarios registrados.
- Editar información.
- Eliminar usuarios.

Datos gestionados:

- Nombre.
- Correo electrónico.
- Teléfono.

---

## Gestión de préstamos

Permite:

- Registrar préstamos de libros.
- Asociar usuarios con libros.
- Mostrar préstamos activos.
- Registrar devoluciones.

Cuando se realiza un préstamo:

- Se crea un registro en la tabla `prestamos`.
- Se reduce la cantidad disponible del libro.

Cuando se realiza una devolución:

- Se actualiza el estado del préstamo.
- Se registra la fecha de devolución.
- Se aumenta nuevametne la cantidad disponible del libro.

---

# Arquitectura del proyecto

El sistema está organizado aplicando Programación Orientada a Objetos.

## Clase Database

Responsable de:

- Crear la conexión con MySQL.
- Administrar la conexión mediante PDO.
- Manejar errores de conexión.

---

## Clase Libro

Representa la entidad libro.

Incluye:

- Atributos privados.
- Constructor.
- Getters.
- Setters.

---

## Clase Usuario

Representa la entidad usuario.

Incluye:

- Atributos privados.
- Constructor.
- Getters.
- Setters.

---

## Clase Prestamo

Representa la entidad préstamo.

Incluye:

- Libro asociado.
- Usuario asociado.
- Fecha de préstamo.
- Fecha de devolución.
- Estado del préstamo.

---

## Clase Biblioteca

Contiene la lógica principal del sistema.

Responsable de:

- Operaciones CRUD.
- Consultas SQL.
- Gestión de libros.
- Gestión de usuarios.
- Gestión de préstamos.
- Actualización de inventario.

---

# Base de datos

La base de datos utiliza tres tablas principales:

## Tabla libros

Almacena:

- ID del libro.
- Título.
- Autor.
- ISBN.
- Cantidad disponible.

---

## Tabla usuarios

Almacena:

- ID del usuario.
- Nombre.
- Email.
- Teléfono.

---

## Tabla prestamos

Relaciona libros y usuarios.

Almacena:

- Libro prestado.
- Usuario que realiza el préstamo.
- Fecha del préstamo.
- Fecha de devolución.
- Estado.

Relaciones:

usuarios
    |
    |
prestamos
    |
    |
libros

---

# Capturas del sistema

Agregar capturass mostrando:

- Página principal.
- Registro de libros.
- Registro de usuarios.
- Lista de préstamos activos.
- Proceso de devolución.

---

# Autor

Proyecto desarrolado como práctica de:

- PHP.
- Programación Orientada a Objetos.
- MySQL.
- CRUD.
- Conexión PDO.