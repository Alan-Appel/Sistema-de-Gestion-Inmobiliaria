<?php
// Este archivo es obsoleto. El nuevo panel de control es 'index.php'.
// Se mantiene este archivo únicamente para redirigir a los usuarios
// que puedan tener la URL antigua guardada.

require_once 'config/database.php';
session_start();

// Redirigimos siempre al nuevo panel de control.
header('Location: ' . BASE_URL . 'index.php');
exit;
?>
