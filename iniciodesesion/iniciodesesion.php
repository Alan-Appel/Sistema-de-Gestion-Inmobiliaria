<?php
// 1. Incluimos la configuración y iniciamos sesión
require_once __DIR__ . '/../config/database.php';
session_start();

// Variable para el mensaje de error
$error_message = '';

// 2. Procesamos el formulario si se envió (método POST)
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);

    // 3. Verificamos los datos (en un caso real, esto vendría de una base de datos)
    $usuario_correcto = 'admin@example.com';
    $password_correcto = '1234';

    if ($email === $usuario_correcto && $password === $password_correcto) {
        // Si son correctos, marcamos al usuario como logueado
        $_SESSION['usuario_logueado'] = true;
        $_SESSION['usuario_email'] = $email; // Opcional: guardar más datos del usuario

        // Redirigimos al panel principal
        header('Location: ' . BASE_URL . 'index.php');
        exit;
    } else {
        // Si son incorrectos, preparamos un mensaje de error
        $error_message = "El correo electrónico o la contraseña son incorrectos.";
    }
}

// Si el usuario ya está logueado, lo redirigimos al panel para que no vea el login de nuevo
if (isset($_SESSION['usuario_logueado']) && $_SESSION['usuario_logueado'] === true) {
    header('Location: ' . BASE_URL . 'index.php');
    exit;
}

// A partir de aquí, se muestra el HTML del formulario de inicio de sesión.
// Esto se ejecutará si la petición es GET o si el login POST falló.
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Iniciar Sesión</title>
    <style>
        /* Estilos básicos para el formulario */
        body { font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif; background-color: #ecf0f1; display: flex; justify-content: center; align-items: center; height: 100vh; margin: 0; }
        .login-container { background-color: white; padding: 2rem 3rem; border-radius: 8px; box-shadow: 0 4px 12px rgba(0,0,0,0.08); width: 100%; max-width: 400px; text-align: center; }
        h1 { color: #2c3e50; margin-bottom: 1.5rem; }
        .form-group { margin-bottom: 1.5rem; text-align: left; }
        label { display: block; margin-bottom: 0.5rem; color: #34495e; font-weight: 500; }
        input[type="email"], input[type="password"] { width: 100%; padding: 0.75rem; border: 1px solid #bdc3c7; border-radius: 4px; box-sizing: border-box; transition: border-color 0.15s ease-in-out, box-shadow 0.15s ease-in-out; }
        input:focus { border-color: #3498db; outline: 0; box-shadow: 0 0 0 0.2rem rgba(52, 152, 219, .25); }
        button { width: 100%; padding: 0.75rem; background-color: #3498db; color: white; border: none; border-radius: 4px; font-size: 1rem; cursor: pointer; transition: background-color 0.2s; }
        button:hover { background-color: #2980b9; }
        .error-message { color: #c0392b; background-color: #f5d7da; border: 1px solid #e74c3c; padding: 0.75rem; border-radius: 4px; margin-bottom: 1.5rem; }
    </style>
</head>
<body>
    <div class="login-container">
        <h1>Acceso al Panel</h1>
        
        <?php if (!empty($error_message)): ?>
            <div class="error-message"><?php echo htmlspecialchars($error_message); ?></div>
        <?php endif; ?>

        <form action="iniciodesesion.php" method="POST">
            <div class="form-group">
                <label for="email">Correo Electrónico</label>
                <input type="email" id="email" name="email" required value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>">
            </div>
            <div class="form-group">
                <label for="password">Contraseña</label>
                <input type="password" id="password" name="password" required>
            </div>
            <button type="submit">Iniciar Sesión</button>
        </form>
    </div>
</body>
</html>
