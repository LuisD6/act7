# SPEC.md — Especificación de Arquitectura y Diseño de Software

> **Documento maestro de desarrollo guiado por especificaciones (Spec-Driven Development).**
> Este archivo es el **plano arquitectónico** del proyecto. Describe *qué* se debe construir y *cómo* debe estructurarse, **no** el código final.
> El equipo de **Construcción y Codificación (Antigravity IDE — Gemini)** debe usar este documento como fuente única de verdad para generar el código.

---

## 0. Metadatos del documento

| Campo | Valor |
|---|---|
| **Proyecto** | CRUD de Usuarios — MySQL + PHP |
| **Asignatura** | Programación Web — 8SA |
| **Actividad** | Actividad 7. CRUD MySQL + PHP (30%) |
| **Alcance de este documento** | **Únicamente Arquitectura y Diseño de Software** |
| **Fuera de alcance** | Implementación del código, redacción del reporte, despliegue operativo |
| **Responsable de codificación** | Antigravity IDE (Gemini) |
| **Versión** | 1.0 |
| **Fecha** | 2026-06-14 |

---

## 1. Introducción y objetivo arquitectónico

### 1.1 Objetivo
Diseñar la arquitectura de una **aplicación web** que gestione una base de datos relacional y permita ejecutar las cuatro operaciones **CRUD** (Create, Read, Update, Delete) sobre una tabla, utilizando **PHP** como lenguaje de backend y **MySQL** como motor de base de datos.

### 1.2 Entidad seleccionada
La aplicación operará sobre la entidad **`usuarios`**. Esta es la única tabla sobre la que se realiza el CRUD completo.

### 1.3 Principios de diseño
- **Separación de responsabilidades (SoC):** la presentación, la lógica y los datos viven en capas distintas.
- **DRY (Don't Repeat Yourself):** la conexión a la base de datos y los componentes visuales repetidos se centralizan en archivos reutilizables.
- **Seguridad por diseño:** toda interacción con la base de datos usa *prepared statements*; toda salida HTML se escapa.
- **Simplicidad:** PHP "vanilla" (sin frameworks) para mantener el proyecto legible y compatible con hosting compartido gratuito.

---

## 2. Visión general de la arquitectura

### 2.1 Patrón arquitectónico
**Arquitectura cliente-servidor de 3 capas (3-Tier Architecture):**

| Capa | Tecnología | Responsabilidad |
|---|---|---|
| **1. Presentación (Frontend)** | HTML5 + CSS3 | Mostrar formularios, tablas y mensajes al usuario. |
| **2. Lógica / Aplicación (Backend)** | PHP 8.x | Recibir peticiones HTTP, validar datos, ejecutar la lógica CRUD. |
| **3. Datos (Persistencia)** | MySQL / MariaDB | Almacenar y recuperar los registros de forma persistente. |

### 2.2 Diagrama de arquitectura

```mermaid
flowchart LR
    subgraph CLIENTE["🖥️ FRONTEND (HTML + CSS)"]
        UI[Formularios y Tabla de Usuarios]
    end

    subgraph SERVIDOR["⚙️ BACKEND (PHP)"]
        IDX[index.php — READ]
        CRT[create.php — CREATE]
        UPD[update.php — UPDATE]
        DEL[delete.php — DELETE]
        DB[(db.php — Conexión)]
    end

    subgraph DATOS["🗄️ DATABASE (MySQL)"]
        T[(Tabla: usuarios)]
    end

    UI -- "HTTP GET / POST" --> IDX
    UI -- "HTTP POST" --> CRT
    UI -- "HTTP GET / POST" --> UPD
    UI -- "HTTP GET" --> DEL

    IDX -->|SELECT| DB
    CRT -->|INSERT| DB
    UPD -->|UPDATE| DB
    DEL -->|DELETE| DB
    DB <--> T

    IDX -- "HTML renderizado" --> UI
```

### 2.3 Mapa de operaciones CRUD ↔ HTTP ↔ SQL

| Operación | Archivo PHP | Método HTTP | Sentencia SQL | Acción |
|---|---|---|---|---|
| **Read** (Leer/Listar) | `index.php` | `GET` | `SELECT * FROM usuarios` | Listar todos los usuarios en una tabla. |
| **Create** (Crear) | `create.php` | `POST` | `INSERT INTO usuarios (...)` | Insertar un nuevo usuario. |
| **Update** (Actualizar) | `update.php` | `GET` (cargar) + `POST` (guardar) | `UPDATE usuarios SET ... WHERE id = ?` | Editar un usuario existente. |
| **Delete** (Eliminar) | `delete.php` | `GET` (con `?id=`) | `DELETE FROM usuarios WHERE id = ?` | Eliminar un usuario por su ID. |

---

## 3. Stack tecnológico

| Componente | Tecnología | Versión sugerida |
|---|---|---|
| Marcado | HTML | 5 |
| Estilos | CSS | 3 (con variables CSS) |
| Backend | PHP | 8.0+ |
| Driver de BD | **MySQLi** o **PDO** (ver §6.3) | — |
| Base de datos | MySQL / MariaDB | 5.7+ / 10.x |
| Servidor local de desarrollo | XAMPP / Laragon (Apache + MySQL) | — |
| Hosting de producción | **InfinityFree** (ver §10) | — |

---

## 4. Capa de Presentación (Frontend)

### 4.1 Vistas / pantallas
La interfaz se compone de las siguientes vistas funcionales:

1. **Vista principal / Listado (`index.php`)**
   - Encabezado con título de la aplicación.
   - Formulario "Agregar / Guardar Usuario" (Nombre, Email, Edad).
   - Tabla "Lista de Usuarios" con columnas: `ID`, `Nombre`, `Email`, `Edad`, `Creado en`, `Acciones`.
   - Cada fila incluye los botones de acción **Editar** (✏️) y **Borrar** (🗑️).
   - Zona de mensajes (éxito / error).

2. **Vista de Edición (`update.php`)**
   - Formulario precargado con los datos del usuario seleccionado.
   - Botones "Guardar cambios" y "Cancelar" (regresa al listado).

### 4.2 Sistema de diseño (Design System)

> **Requisito de la actividad:** la interfaz debe estar personalizada con diseño, colores de fondo e imágenes propias. El siguiente sistema de diseño está inspirado en la estética "tech / circuito" (azul oscuro con acentos cian) de la imagen de referencia. Es la guía visual obligatoria para la generación de la UI.

#### 4.2.1 Paleta de colores (tokens CSS)
Definir como variables CSS en `:root` dentro de `assets/css/styles.css`:

| Token | Valor HEX | Uso |
|---|---|---|
| `--color-bg` | `#0a1929` | Fondo principal (azul marino oscuro). |
| `--color-surface` | `#11253d` | Fondo de tarjetas/paneles. |
| `--color-primary` | `#00d4ff` | Acento principal (cian), botones primarios. |
| `--color-primary-hover` | `#33ddff` | Estado hover del acento. |
| `--color-success` | `#22c55e` | Botón/mensaje de éxito (Guardar). |
| `--color-danger` | `#ef4444` | Botón/mensaje de eliminar/error. |
| `--color-text` | `#e6f1ff` | Texto principal claro. |
| `--color-text-muted` | `#8aa3c0` | Texto secundario. |
| `--color-border` | `#1e3a5f` | Bordes y separadores. |

#### 4.2.2 Tipografía
- Fuente principal: `'Segoe UI', system-ui, sans-serif` (o una fuente de Google Fonts como `Inter` / `Poppins`).
- Títulos: peso 700; cuerpo: peso 400; etiquetas de formulario: peso 600.

#### 4.2.3 Componentes visuales requeridos
- **Card / Panel:** esquinas redondeadas (`border-radius: 12px`), fondo `--color-surface`, sombra suave.
- **Inputs:** fondo oscuro, borde `--color-border`, borde `--color-primary` al enfocar.
- **Botones:** primario (cian), éxito (verde), peligro (rojo); con transición de color en hover.
- **Tabla:** filas con líneas separadoras, encabezado destacado, efecto hover por fila.
- **Badges/íconos de acción:** íconos de lápiz (editar) y bote de basura (borrar).
- **Mensajes flash:** banda superior verde (éxito) o roja (error).

#### 4.2.4 Diseño responsivo
- Layout fluido con `max-width` central (~1100px) y márgenes automáticos.
- En pantallas < 768px: los formularios y la tabla se apilan en una sola columna; la tabla permite scroll horizontal.

### 4.3 Reglas de la capa de presentación
- El HTML **no** contiene credenciales ni consultas SQL.
- Todo valor dinámico impreso en HTML debe pasar por una función de escape (`htmlspecialchars`) para prevenir XSS.
- Los formularios usan `method="POST"` para crear/actualizar y enlaces `GET` para acciones de navegación/borrado.

---

## 5. Capa de Lógica / Aplicación (Backend PHP)

### 5.1 Inventario de archivos y responsabilidades

| Archivo | Responsabilidad única | Entrada | Salida |
|---|---|---|---|
| `db.php` | Establecer y exponer la conexión a MySQL. Incluido por todos los demás. | — | Objeto de conexión. |
| `index.php` | **READ.** Consultar y renderizar la lista de usuarios + formulario de alta. | `GET` | HTML (listado). |
| `create.php` | **CREATE.** Validar e insertar un nuevo usuario; luego redirigir a `index.php`. | `POST` | Redirección. |
| `update.php` | **UPDATE.** `GET`: cargar datos en el formulario. `POST`: guardar cambios y redirigir. | `GET` + `POST` | HTML (form) / Redirección. |
| `delete.php` | **DELETE.** Eliminar el usuario indicado por `?id=` y redirigir. | `GET` (`?id=`) | Redirección. |

### 5.2 Contrato del módulo de conexión (`db.php`)
- Define constantes de configuración: `DB_HOST`, `DB_USER`, `DB_PASS`, `DB_NAME`.
- Crea **una** conexión reutilizable.
- Si la conexión falla, detiene la ejecución con un mensaje controlado (sin exponer credenciales ni rutas internas).
- Fija el conjunto de caracteres a **`utf8mb4`**.

### 5.3 Patrón de flujo Post/Redirect/Get (PRG)
Después de cualquier operación de escritura (`create`, `update`, `delete`), el backend **debe redirigir** (`Location: index.php`) en lugar de imprimir HTML. Esto evita reenvíos duplicados del formulario al recargar.

### 5.4 Manejo de errores
- Errores de validación → regresar al formulario con un mensaje legible.
- Errores de base de datos → registrar el detalle internamente y mostrar un mensaje genérico al usuario.
- Nunca mostrar mensajes crudos de MySQL al usuario final en producción.

---

## 6. Capa de Datos (MySQL)

### 6.1 Modelo entidad–relación

```mermaid
erDiagram
    USUARIOS {
        INT id PK "AUTO_INCREMENT"
        VARCHAR nombre "NOT NULL"
        VARCHAR email "NOT NULL, UNIQUE"
        INT edad "NULL"
        TIMESTAMP creado_at "DEFAULT CURRENT_TIMESTAMP"
    }
```

> En esta actividad existe una sola entidad (`usuarios`), por lo que el modelo no contiene relaciones entre tablas. La estructura queda preparada para escalar a más entidades en el futuro.

### 6.2 Diccionario de datos — Tabla `usuarios`

| Columna | Tipo | Nulo | Llave | Valor por defecto | Descripción |
|---|---|---|---|---|---|
| `id` | `INT UNSIGNED` | NO | **PK**, AUTO_INCREMENT | — | Identificador único del usuario. |
| `nombre` | `VARCHAR(100)` | NO | — | — | Nombre completo del usuario. |
| `email` | `VARCHAR(150)` | NO | **UNIQUE** | — | Correo electrónico (único). |
| `edad` | `INT` | SÍ | — | `NULL` | Edad del usuario en años. |
| `creado_at` | `TIMESTAMP` | NO | — | `CURRENT_TIMESTAMP` | Fecha/hora de creación del registro. |

### 6.3 Diseño del DDL (esquema de referencia)
El siguiente script SQL define la estructura objetivo de la base de datos. Sirve como **especificación del esquema**; la codificación final lo materializará en un archivo `sql/database.sql`.

```sql
CREATE DATABASE IF NOT EXISTS crud_usuarios
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE crud_usuarios;

CREATE TABLE IF NOT EXISTS usuarios (
  id        INT UNSIGNED NOT NULL AUTO_INCREMENT,
  nombre    VARCHAR(100) NOT NULL,
  email     VARCHAR(150) NOT NULL,
  edad      INT NULL,
  creado_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  UNIQUE KEY uq_usuarios_email (email)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
```

### 6.4 Decisión: driver de acceso a datos
**Recomendación: MySQLi con sentencias preparadas** (más simple y suficiente para una sola tabla). Como alternativa válida se acepta **PDO**. La codificación debe usar **uno solo** de forma consistente en todo el proyecto.

---

## 7. Contratos de interfaz (Endpoints)

> Define los parámetros que cada archivo PHP espera recibir. Es el "contrato" entre el frontend y el backend que Gemini debe respetar.

### 7.1 `create.php` (POST)
| Parámetro | Tipo | Requerido | Validación |
|---|---|---|---|
| `nombre` | string | Sí | No vacío, máx. 100 caracteres. |
| `email` | string | Sí | Formato de email válido, único. |
| `edad` | int | No | Entero ≥ 0 si se proporciona. |

**Respuesta:** `302 Redirect` → `index.php` (con indicador de éxito/error).

### 7.2 `update.php`
- **GET** `?id=<int>` → carga el formulario con los datos actuales.
- **POST** → campos: `id` (hidden, requerido), `nombre`, `email`, `edad` (mismas validaciones que §7.1).
- **Respuesta:** `302 Redirect` → `index.php`.

### 7.3 `delete.php` (GET)
| Parámetro | Tipo | Requerido | Validación |
|---|---|---|---|
| `id` | int | Sí | Entero positivo existente. |

**Respuesta:** `302 Redirect` → `index.php`. Se recomienda confirmación previa en el frontend (diálogo JS) antes de ejecutar el borrado.

### 7.4 Reglas de validación transversales
- Validación **doble**: en cliente (atributos HTML `required`, `type="email"`, `min`) y en servidor (obligatoria, no confiar solo en el cliente).
- Sanitización de todas las entradas antes de procesarlas.
- Conversión de `id` a entero antes de usarlo en cualquier consulta.

---

## 8. Estructura de carpetas del proyecto

> La actividad exige **organizar las prácticas en carpetas** y crear una **página principal de acceso** a cada una. La siguiente estructura cumple ambos requisitos.

```
/  (raíz del hosting)
│
├── index.html                  ← PÁGINA PRINCIPAL (portal de acceso a las prácticas)
│
└── actividad7-crud/            ← Carpeta de esta actividad
    │
    ├── index.php               ← READ  (listado + formulario de alta)
    ├── create.php              ← CREATE
    ├── update.php              ← UPDATE
    ├── delete.php              ← DELETE
    ├── db.php                  ← Conexión a MySQL (config centralizada)
    │
    ├── assets/
    │   ├── css/
    │   │   └── styles.css      ← Sistema de diseño (§4.2)
    │   └── img/                ← Imágenes/logotipos de personalización
    │
    └── sql/
        └── database.sql        ← Script DDL (§6.3) para crear BD y tabla
```

### 8.1 Página principal (`index.html`)
Portal de entrada (HTML + CSS estático) con tarjetas/enlaces hacia cada práctica del curso. Debe enlazar a `actividad7-crud/index.php`. Comparte la identidad visual del §4.2.

---

## 9. Requisitos no funcionales

| Atributo | Requisito de diseño |
|---|---|
| **Seguridad** | Prepared statements obligatorios; escape de salida (`htmlspecialchars`); validación en servidor; sin credenciales en el frontend. |
| **Usabilidad** | Mensajes de confirmación y de error claros; confirmación antes de borrar. |
| **Mantenibilidad** | Conexión y estilos centralizados; nombres descriptivos; código comentado. |
| **Compatibilidad** | Funcional en hosting PHP compartido (sin extensiones exóticas). |
| **Codificación** | UTF-8 (`utf8mb4`) extremo a extremo para soportar acentos y caracteres especiales. |
| **Responsividad** | Adaptable a escritorio y móvil (§4.2.4). |

---

## 10. Consideraciones de despliegue (decisión de diseño)

> ⚠️ **Decisión arquitectónica importante.** El enunciado ofrece dos opciones de hosting:
> - **InfinityFree** → ✅ Soporta **PHP + MySQL** (servidor Apache + base de datos MySQL real).
> - **Netlify** → ❌ Solo sirve **sitios estáticos** (HTML/CSS/JS). **No ejecuta PHP ni provee MySQL.**
>
> **Por lo tanto, el hosting objetivo de este proyecto es [InfinityFree](https://www.infinityfree.net).** Netlify únicamente podría alojar la página `index.html` estática, pero **no** el CRUD; por eso se descarta para el backend.

### 10.1 Implicaciones de diseño para InfinityFree
- Las credenciales en `db.php` (`DB_HOST`, `DB_USER`, `DB_PASS`, `DB_NAME`) serán las que entregue el panel de InfinityFree; se diseñan como constantes fácilmente reemplazables.
- El esquema (`sql/database.sql`) se importará mediante **phpMyAdmin** del panel de hosting.
- La estructura de carpetas del §8 se sube tal cual a la carpeta pública (`htdocs`).

---

## 11. Convenciones de nomenclatura y código

| Elemento | Convención | Ejemplo |
|---|---|---|
| Archivos PHP | minúsculas, una palabra/acción | `create.php` |
| Variables PHP | `snake_case` | `$nombre_usuario` |
| Constantes | `UPPER_SNAKE_CASE` | `DB_HOST` |
| Tabla y columnas SQL | `snake_case`, en español | `usuarios`, `creado_at` |
| Clases CSS | `kebab-case` | `.btn-primary`, `.user-table` |
| Idioma del contenido | Español | Etiquetas, mensajes, comentarios. |

---

## 12. Criterios de aceptación (checklist para la codificación)

La implementación generada por Antigravity/Gemini se considera conforme a esta especificación si cumple:

- [ ] Conexión centralizada en `db.php` con `utf8mb4`.
- [ ] **C**reate: alta de usuario funcional con validación servidor.
- [ ] **R**ead: listado de todos los usuarios en tabla estilizada.
- [ ] **U**pdate: edición con formulario precargado.
- [ ] **D**elete: borrado por `id` con confirmación previa.
- [ ] Todas las consultas usan *prepared statements*.
- [ ] Toda salida dinámica está escapada (sin XSS).
- [ ] Patrón Post/Redirect/Get tras cada escritura.
- [ ] UI conforme al sistema de diseño del §4.2 (colores, tarjetas, responsivo).
- [ ] Estructura de carpetas conforme al §8, con `index.html` portal.
- [ ] Script `sql/database.sql` conforme al DDL del §6.3.
- [ ] Mensajes de éxito/error visibles para el usuario.

---

## 13. Trazabilidad con el reporte de la actividad

Aunque la redacción del reporte está fuera del alcance de este documento, esta especificación alimenta directamente las secciones solicitadas:

| Sección del reporte | Insumo en este SPEC |
|---|---|
| Descripción de la aplicación | §1, §2, §3 |
| Proceso de diseño y desarrollo | §2–§8, §11 |
| (Implementación) | Generada por Antigravity a partir de §5–§8 |
| Pruebas y evidencia | §12 (criterios de aceptación) |

---

> **Fin de la especificación de Arquitectura y Diseño.**
> Siguiente fase (responsable: **Antigravity IDE — Gemini**): generar el código fuente respetando cada sección de este `SPEC.md`.
