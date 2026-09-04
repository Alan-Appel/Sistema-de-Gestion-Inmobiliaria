<?php
// Inicia la sesión para poder acceder a ella
// Incluimos la configuración para tener acceso a BASE_URL
require_once 'config/database.php';

session_start();

// Destruye toda la información de la sesión
session_destroy();

// Redirige al usuario a la página de inicio de sesión
header('Location: ' . BASE_URL . 'iniciodesesion/iniciodesesion.php');
exit;
?>