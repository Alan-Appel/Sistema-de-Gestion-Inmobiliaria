
<?php
// --- CÓDIGO DE INICIALIZACIÓN Y SEGURIDAD ---
// Esto debe ir ANTES de cualquier código HTML.

// 1. Incluimos la configuración PRIMERO para tener BASE_URL y $pdo disponibles.
require_once 'config/database.php';

// 2. Iniciamos la sesión para poder revisar el "ticket" del usuario.
session_start();

// 3. Verificamos si el usuario ha iniciado sesión.
// Si no, lo expulsamos a la página de login.
if (!isset($_SESSION['usuario_logueado']) || $_SESSION['usuario_logueado'] !== true) {
    header('Location: ' . BASE_URL . 'iniciodesesion/iniciodesesion.php'); // Redirección segura con URL base
    exit;
}

$opcion = $_GET ['opcion'] ?? '';


// Usamos 'require' para partes esenciales de la plantilla. Si faltan, la página no debe cargar.
require ("includes/header.php");
require ("includes/sidebar.php");

// El switch determina qué contenido cargar. Usamos 'include' aquí.
switch ($opcion) {
    case 'compradores';
        include ('compradores/compradores.php');
        break;
    case 'propiedades';
        include ('propiedades/propiedades.php');
        break;
    case 'vendedores';
        include ('vendedores/vendedores.php');
        break;
    case 'historialDeTransacciones';
        include ('historialDeTransacciones/historialDeTransacciones.php');
        break;
    default:
        include("inicio/inicio.php");
        break;

}

require ("includes/footer.php");
