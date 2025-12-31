<?php
// private/config.php
//Este archivo NO debe ser accesible públicamente

//Credenciales de administrador
define('ADMIN_USERNAME', 'Admin');
define('ADMIN_PASSWORD', 'admin1234');

//Configuración de sesión
session_start();

//Función para verificar si el usuario está autenticado
function isLoggedIn() {
    return isset($_SESSION['loggedin']) && $_SESSION['loggedin'] === true;
}

//Función para cerrar sesión
function logout() {
    session_unset();
    session_destroy();
    header('Location: ../public/index.html');
    exit;
}

?>