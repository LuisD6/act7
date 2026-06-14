# Actividad 7: CRUD de Usuarios — MySQL + PHP

Este repositorio contiene la implementación de una aplicación web para la gestión de usuarios que ejecuta las cuatro operaciones fundamentales **CRUD** (Create, Read, Update, Delete) sobre una base de datos relacional MySQL. Desarrollado como parte de la asignatura **Programación Web (8SA)**.

## 🚀 Demo en Vivo
La aplicación se encuentra desplegada y completamente operativa en:
👉 **[http://actividad6luis.rf.gd/actividad7-crud/index.php](http://actividad6luis.rf.gd/actividad7-crud/index.php)**

---

## 🛠️ Tecnologías Utilizadas

- **Frontend:** HTML5, CSS3 personalizado (Estilo Tech/Circuit con variables CSS responsivas).
- **Backend:** PHP 8.x (Vanilla, estructurado en capas).
- **Base de Datos:** MySQL / MariaDB (Motor InnoDB).
- **Servidor de Producción:** InfinityFree (Servidor Web Apache).

---

## 📂 Estructura del Proyecto

```text
/ (Raíz del proyecto)
│
├── index.html                  # Portal principal de entrada (Enlace a prácticas)
│
└── actividad7-crud/            # Carpeta principal de la aplicación CRUD
    ├── index.php               # Vista principal (READ) y formulario de registro (CREATE)
    ├── create.php              # Controlador para registrar usuarios (CREATE)
    ├── update.php              # Formulario y controlador para editar usuarios (UPDATE)
    ├── delete.php              # Controlador para eliminar usuarios (DELETE)
    ├── db.php                  # Configuración centralizada de conexión a MySQL (utf8mb4)
    │
    ├── assets/
    │   └── css/
    │       └── styles.css      # Sistema de diseño, paleta de colores y responsividad
    │
    └── sql/
        └── database.sql        # Script DDL para inicializar la base de datos y la tabla
```

---

## 🔒 Características de Seguridad y Arquitectura

1. **Sentencias Preparadas (Prepared Statements):** Todas las consultas SQL que reciben parámetros de usuario son ejecutadas mediante sentencias preparadas de la extensión MySQLi para prevenir ataques de **Inyección SQL**.
2. **Prevención de XSS (Cross-Site Scripting):** Toda la salida HTML dinámica es escapada mediante la función `htmlspecialchars()`.
3. **Flujo Post/Redirect/Get (PRG):** Evita el envío duplicado de formularios al recargar la página redirigiendo al usuario inmediatamente después de operaciones de escritura en la base de datos.
4. **Validaciones en Dos Capas:** Validación nativa en el cliente (HTML5) combinada con validación estricta y sanitización de tipos en el servidor (PHP).
5. **Confirmación en Cliente:** Confirmación interactiva mediante un diálogo Javascript antes de ejecutar la eliminación de cualquier registro.

---

## 💻 Configuración Local (XAMPP / Laragon)

1. **Clonar el repositorio** dentro de la carpeta pública de tu servidor (ej. `C:\xampp\htdocs\Actividad7CRUDMySQLPHP`).
2. **Crear la Base de Datos**:
   - Abre `phpMyAdmin` (`http://localhost/phpmyadmin`).
   - Ve a la pestaña **SQL** y ejecuta el script contenido en `actividad7-crud/sql/database.sql`.
3. **Configurar las credenciales**:
   - Modifica el archivo `actividad7-crud/db.php` con las credenciales de tu servidor de bases de datos local.
4. **Acceder a la aplicación**:
   - Entra en tu navegador a `http://localhost/Actividad7CRUDMySQLPHP/index.html`.
