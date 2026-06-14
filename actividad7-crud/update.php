<?php
/**
 * update.php - UPDATE operation (Form + Controller)
 */
session_start();
require_once 'db.php';

$id = null;
$usuario = null;

// 1. Process POST request (Form submission)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = isset($_POST['id']) ? intval($_POST['id']) : 0;
    $nombre = isset($_POST['nombre']) ? trim($_POST['nombre']) : '';
    $email = isset($_POST['email']) ? trim($_POST['email']) : '';
    $edad = isset($_POST['edad']) && $_POST['edad'] !== '' ? intval($_POST['edad']) : null;

    $errors = [];

    // Validation
    if ($id <= 0) {
        $errors[] = "Identificador de usuario inválido.";
    }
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

    // Check email uniqueness but exclude current user
    if (empty($errors)) {
        try {
            $stmt = $conn->prepare("SELECT id FROM usuarios WHERE email = ? AND id != ?");
            $stmt->bind_param("si", $email, $id);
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

    // Execute update if no errors
    if (empty($errors)) {
        try {
            $stmt = $conn->prepare("UPDATE usuarios SET nombre = ?, email = ?, edad = ? WHERE id = ?");
            $stmt->bind_param("ssii", $nombre, $email, $edad, $id);
            if ($stmt->execute()) {
                $_SESSION['flash_success'] = "Usuario actualizado exitosamente.";
                header("Location: index.php");
                exit;
            } else {
                $_SESSION['flash_danger'] = "Error al actualizar el usuario.";
            }
            $stmt->close();
        } catch (Exception $e) {
            $_SESSION['flash_danger'] = "Error de base de datos: " . $e->getMessage();
        }
    } else {
        $_SESSION['flash_danger'] = implode("<br>", $errors);
    }
    
    // Redirect back to this page to show error or re-try
    header("Location: update.php?id=" . $id);
    exit;
}

// 2. Process GET request (Load user details)
if (isset($_GET['id'])) {
    $id = intval($_GET['id']);
    try {
        $stmt = $conn->prepare("SELECT id, nombre, email, edad FROM usuarios WHERE id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $result = $stmt->get_result();
        if ($result->num_rows === 1) {
            $usuario = $result->fetch_assoc();
        } else {
            $_SESSION['flash_danger'] = "Usuario no encontrado.";
            header("Location: index.php");
            exit;
        }
        $stmt->close();
    } catch (Exception $e) {
        $_SESSION['flash_danger'] = "Error al cargar el usuario: " . $e->getMessage();
        header("Location: index.php");
        exit;
    }
} else {
    $_SESSION['flash_danger'] = "Petición inválida.";
    header("Location: index.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Editar Usuario - CRUD de Usuarios</title>
  <link rel="stylesheet" href="assets/css/styles.css">
</head>
<body>
  <header>
    <div class="logo-container">
      <div class="logo-icon">U</div>
      <h1>Gestión de Usuarios</h1>
    </div>
    <p>Actualizar datos de la cuenta</p>
  </header>

  <main>
    <div style="max-width: 600px; margin: 0 auto;">
      
      <!-- Flash Messages -->
      <?php if (isset($_SESSION['flash_success'])): ?>
        <div class="alert alert-success">
          <span>✔️</span>
          <div><?php echo $_SESSION['flash_success']; unset($_SESSION['flash_success']); ?></div>
        </div>
      <?php endif; ?>

      <?php if (isset($_SESSION['flash_danger'])): ?>
        <div class="alert alert-danger">
          <span>⚠️</span>
          <div><?php echo $_SESSION['flash_danger']; unset($_SESSION['flash_danger']); ?></div>
        </div>
      <?php endif; ?>

      <div class="card">
        <div class="card-title">
          <span>✏️</span> Editar Usuario #<?php echo htmlspecialchars($usuario['id']); ?>
        </div>

        <form action="update.php" method="POST">
          <input type="hidden" name="id" value="<?php echo htmlspecialchars($usuario['id']); ?>">
          
          <div class="form-group">
            <label for="nombre">Nombre Completo</label>
            <input type="text" id="nombre" name="nombre" class="form-control" 
                   value="<?php echo htmlspecialchars($usuario['nombre']); ?>" required max="100">
          </div>

          <div class="form-group">
            <label for="email">Correo Electrónico</label>
            <input type="email" id="email" name="email" class="form-control" 
                   value="<?php echo htmlspecialchars($usuario['email']); ?>" required max="150">
          </div>

          <div class="form-group">
            <label for="edad">Edad (Opcional)</label>
            <input type="number" id="edad" name="edad" class="form-control" min="0" max="150"
                   value="<?php echo htmlspecialchars($usuario['edad'] !== null ? $usuario['edad'] : ''); ?>">
          </div>

          <div class="btn-group">
            <button type="submit" class="btn btn-success">Guardar Cambios</button>
            <a href="index.php" class="btn btn-secondary">Cancelar</a>
          </div>
        </form>
      </div>

    </div>
  </main>

  <footer>
    <p>&copy; <?php echo date('Y'); ?> - Actividad 7 CRUD MySQL + PHP - Programación Web</p>
  </footer>
</body>
</html>
