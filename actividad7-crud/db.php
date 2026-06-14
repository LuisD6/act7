<?php
/**
 * db.php - Módulo de conexión a la Base de Datos
 * Define constantes y expone la conexión mysqli.
 */

define('DB_HOST', 'sql300.infinityfree.com');
define('DB_USER', 'if0_42178631');
define('DB_PASS', 'rvE0vDu1GKq1X'); // Reemplaza esto con tu contraseña de vPanel de la pantalla anterior
define('DB_NAME', 'if0_42178631_crud');

// Desactivar el reporte crudo de errores en producción si se desea,
// pero configuraremos mysqli para lanzar excepciones que podamos capturar.
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

try {
    $conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
    $conn->set_charset("utf8mb4");
} catch (mysqli_sql_exception $e) {
    // Error controlado sin exponer credenciales
    error_log("Database Connection Error: " . $e->getMessage());
    die("<div style='font-family: sans-serif; padding: 20px; background: #fee2e2; color: #ef4444; border: 1px solid #fca5a5; border-radius: 8px; max-width: 600px; margin: 50px auto;'>
            <h3>Error de Conexión</h3>
            <p>No se pudo establecer la conexión con la base de datos de forma segura. Por favor, intente más tarde o verifique su configuración.</p>
         </div>");
}
