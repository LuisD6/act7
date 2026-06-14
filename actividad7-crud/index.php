<?php
/**
 * index.php - Main view (READ + CREATE Form)
 */
session_start();
require_once 'db.php';

// Fetch users
$usuarios = [];
try {
    $result = $conn->query("SELECT id, nombre, email, edad, creado_at FROM usuarios ORDER BY creado_at DESC");
    if ($result) {
        while ($row = $result->fetch_assoc()) {
            $usuarios[] = $row;
        }
        $result->free();
    }
} catch (Exception $e) {
    $_SESSION['flash_danger'] = "Error al obtener usuarios: " . $e->getMessage();
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>CRUD Usuarios - MySQL + PHP</title>
  <link rel="stylesheet" href="assets/css/styles.css">
  <script>
    function confirmarBorrado(event, id) {
      if (!confirm("¿Está seguro de que desea eliminar al usuario #" + id + "? Esta acción no se puede deshacer.")) {
        event.preventDefault();
      }
    }
  </script>
</head>
<body>
  <header>
    <div class="logo-container">
      <div class="logo-icon">U</div>
      <h1>Gestión de Usuarios</h1>
    </div>
    <p>Actividad 7: CRUD MySQL + PHP - Panel de Control Administrativo</p>
  </header>

  <main>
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

    <div class="crud-container">
      
      <!-- Panel: Agregar Usuario -->
      <section class="card">
        <div class="card-title">
          <span>➕</span> Agregar Nuevo Usuario
        </div>
        <form action="create.php" method="POST">
          <div class="form-group">
            <label for="nombre">Nombre Completo</label>
            <input type="text" id="nombre" name="nombre" class="form-control" 
                   placeholder="Juan Pérez" required max="100">
          </div>

          <div class="form-group">
            <label for="email">Correo Electrónico</label>
            <input type="email" id="email" name="email" class="form-control" 
                   placeholder="juan.perez@example.com" required max="150">
          </div>

          <div class="form-group">
            <label for="edad">Edad (Opcional)</label>
            <input type="number" id="edad" name="edad" class="form-control" 
                   placeholder="25" min="0" max="150">
          </div>

          <button type="submit" class="btn btn-primary">Registrar Usuario</button>
        </form>
      </section>

      <!-- Panel: Lista de Usuarios -->
      <section class="card">
        <div class="card-title">
          <span>👥</span> Usuarios Registrados
        </div>
        
        <?php if (empty($usuarios)): ?>
          <div class="empty-state">
            <div class="empty-state-icon">📂</div>
            <p>No hay usuarios registrados aún.</p>
            <p style="font-size: 0.85rem; margin-top: 0.5rem;">Utilice el formulario de la izquierda para registrar el primero.</p>
          </div>
        <?php else: ?>
          <div class="table-responsive">
            <table>
              <thead>
                <tr>
                  <th>ID</th>
                  <th>Nombre</th>
                  <th>Correo</th>
                  <th>Edad</th>
                  <th>Creado el</th>
                  <th style="text-align: center;">Acciones</th>
                </tr>
              </thead>
              <tbody>
                <?php foreach ($usuarios as $u): ?>
                  <tr>
                    <td><strong><?php echo htmlspecialchars($u['id']); ?></strong></td>
                    <td><?php echo htmlspecialchars($u['nombre']); ?></td>
                    <td><?php echo htmlspecialchars($u['email']); ?></td>
                    <td><?php echo $u['edad'] !== null ? htmlspecialchars($u['edad']) : '<span style="color: var(--color-text-muted);">N/A</span>'; ?></td>
                    <td style="font-size: 0.85rem; color: var(--color-text-muted);">
                      <?php echo htmlspecialchars(date('d/m/Y H:i', strtotime($u['creado_at']))); ?>
                    </td>
                    <td style="text-align: center;">
                      <a href="update.php?id=<?php echo $u['id']; ?>" class="btn-icon edit" title="Editar Usuario">✏️</a>
                      <a href="delete.php?id=<?php echo $u['id']; ?>" 
                         onclick="confirmarBorrado(event, <?php echo $u['id']; ?>)" 
                         class="btn-icon delete" title="Eliminar Usuario">🗑️</a>
                    </td>
                  </tr>
                <?php endforeach; ?>
              </tbody>
            </table>
          </div>
        <?php endif; ?>
      </section>

    </div>
  </main>

  <footer>
    <p>&copy; <?php echo date('Y'); ?> - Actividad 7 CRUD MySQL + PHP - Programación Web | <a href="../index.html" style="color: var(--color-primary); text-decoration: none;">Volver al Portal</a></p>
  </footer>
</body>
</html>
