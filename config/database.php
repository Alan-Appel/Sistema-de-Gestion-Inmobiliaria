<?php
// Define la URL base de la aplicación para crear rutas absolutas y robustas.
define('BASE_URL', '/examenfinal/examenfinal/');

$host = 'localhost';
$db_name = 'examenfinal_inmobiliaria';
$username = 'root'; // Usuario por defecto de XAMPP
$password = '';     // Contraseña por defecto de XAMPP (vacía)
$charset = 'utf8mb4';

try {
    // Crear una instancia de PDO (la forma moderna y segura de conectar)
    $dsn = "mysql:host=$host;dbname=$db_name;charset=$charset";
    $pdo = new PDO($dsn, $username, $password);

    // Configurar PDO para que lance excepciones en caso de error
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

} catch (PDOException $e) {
    // Si la conexión falla, detenemos todo y mostramos un error.
    die("¡Error de conexión! No se pudo conectar a la base de datos: " . $e->getMessage());
}
?>