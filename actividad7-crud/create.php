<?php
/**
 * create.php - CREATE operation controller
 */
session_start();
require_once 'db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre = isset($_POST['nombre']) ? trim($_POST['nombre']) : '';
    $email = isset($_POST['email']) ? trim($_POST['email']) : '';
    $edad = isset($_POST['edad']) && $_POST['edad'] !== '' ? intval($_POST['edad']) : null;

    $errors = [];

    // Validation
    if (empty($nombre)) {
        $errors[] = "El nombre es obligatorio.";
    } elseif (mb_strlen($nombre) > 100) {
        $errors[] = "El nombre no puede exceder los 100 caracteres.";
    }

    if (empty($email)) {
        $errors[] = "El correo electrónico es obligatorio.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "El correo electrónico no tiene un formato válido.";
    } elseif (mb_strlen($email) > 150) {
        $errors[] = "El correo electrónico no puede exceder los 150 caracteres.";
    }

    if ($edad !== null && ($edad < 0 || $edad > 150)) {
        $errors[] = "La edad debe ser un número entero válido entre 0 y 150.";
    }

    // Check if email already exists
    if (empty($errors)) {
        try {
            $stmt = $conn->prepare("SELECT id FROM usuarios WHERE email = ?");
            $stmt->bind_param("s", $email);
            $stmt->execute();
            $stmt->store_result();
            if ($stmt->num_rows > 0) {
                $errors[] = "El correo electrónico ya está registrado por otro usuario.";
            }
            $stmt->close();
        } catch (Exception $e) {
            $errors[] = "Error al verificar la disponibilidad del correo electrónico.";
        }
    }

    // Process Insertion
    if (empty($errors)) {
        try {
            $stmt = $conn->prepare("INSERT INTO usuarios (nombre, email, edad) VALUES (?, ?, ?)");
            $stmt->bind_param("ssi", $nombre, $email, $edad);
            if ($stmt->execute()) {
                $_SESSION['flash_success'] = "Usuario creado exitosamente.";
            } else {
                $_SESSION['flash_danger'] = "Error al guardar el usuario en la base de datos.";
            }
            $stmt->close();
        } catch (Exception $e) {
            $_SESSION['flash_danger'] = "Error al insertar en la base de datos: " . $e->getMessage();
        }
    } else {
        $_SESSION['flash_danger'] = implode("<br>", $errors);
    }
}

// Redirect back to index.php (Post/Redirect/Get pattern)
header("Location: index.php");
exit;
