<?php
// 1. Preparamos la consulta SQL para obtener todos los vendedores.
// La variable $pdo viene del archivo 'config/database.php' que incluimos en index.php
$stmt = $pdo->query("SELECT id, nombre, contacto_email, contacto_telefono FROM vendedores ORDER BY nombre ASC");

// 2. Ejecutamos la consulta y obtenemos todos los resultados.
$vendedores = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<main class="main-content">
    <header class="main-header">
        <h1>Gestión de Vendedores</h1>
        <!-- Este enlace te servirá en el futuro para crear el formulario de añadir vendedor -->
        <a href="<?php echo BASE_URL; ?>index.php?opcion=vendedores&accion=crear" class="button-primary" style="text-decoration: none; color: white; background-color: #27AE60; padding: 10px 15px; border-radius: 5px;">Añadir Nuevo Vendedor</a>
    </header>

    <div class="content-table" style="overflow-x: auto;">
        <table style="width: 100%; border-collapse: collapse;">
            <thead>
                <tr style="background-color: #f2f2f2;">
                    <th style="padding: 12px; border: 1px solid #ddd; text-align: left;">ID</th>
                    <th style="padding: 12px; border: 1px solid #ddd; text-align: left;">Nombre</th>
                    <th style="padding: 12px; border: 1px solid #ddd; text-align: left;">Email</th>
                    <th style="padding: 12px; border: 1px solid #ddd; text-align: left;">Teléfono</th>
                    <th style="padding: 12px; border: 1px solid #ddd; text-align: left;">Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($vendedores)): ?>
                    <tr>
                        <td colspan="5" style="padding: 12px; border: 1px solid #ddd; text-align: center;">No hay vendedores registrados.</td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($vendedores as $vendedor): ?>
                        <tr>
                            <td style="padding: 12px; border: 1px solid #ddd;"><?php echo htmlspecialchars($vendedor['id']); ?></td>
                            <td style="padding: 12px; border: 1px solid #ddd;"><?php echo htmlspecialchars($vendedor['nombre']); ?></td>
                            <td style="padding: 12px; border: 1px solid #ddd;"><?php echo htmlspecialchars($vendedor['contacto_email']); ?></td>
                            <td style="padding: 12px; border: 1px solid #ddd;"><?php echo htmlspecialchars($vendedor['contacto_telefono']); ?></td>
                            <td style="padding: 12px; border: 1px solid #ddd;"><a href="#" title="Editar"><i class="fas fa-pencil-alt"></i></a> <a href="#" title="Eliminar" style="color: red;"><i class="fas fa-trash-alt"></i></a></td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</main>