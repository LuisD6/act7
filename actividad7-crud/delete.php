<?php
/**
 * delete.php - DELETE operation controller
 */
session_start();
require_once 'db.php';

if (isset($_GET['id'])) {
    $id = intval($_GET['id']);

    if ($id > 0) {
        try {
            $stmt = $conn->prepare("DELETE FROM usuarios WHERE id = ?");
            $stmt->bind_param("i", $id);
            
            if ($stmt->execute()) {
                if ($stmt->affected_rows > 0) {
                    $_SESSION['flash_success'] = "Usuario eliminado exitosamente.";
                } else {
                    $_SESSION['flash_danger'] = "El usuario no existe o ya fue eliminado.";
                }
            } else {
                $_SESSION['flash_danger'] = "Error al intentar eliminar el usuario.";
            }
            $stmt->close();
        } catch (Exception $e) {
            $_SESSION['flash_danger'] = "Error de base de datos al eliminar: " . $e->getMessage();
        }
    } else {
        $_SESSION['flash_danger'] = "Identificador de usuario no válido.";
    }
} else {
    $_SESSION['flash_danger'] = "Petición de eliminación inválida.";
}

// Redirect to main view (PRG pattern)
header("Location: index.php");
exit;
