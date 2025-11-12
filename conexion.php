<?php
// Datos de conexión a la base de datos
$servidor = "localhost";   // Servidor local
$usuario = "root";          // Usuario de MySQL
$clave = "";                // Contraseña del usuario MySQL
$basedatos = "enkant_art";  // Nombre de la base de datos

// Crear conexión
$conn = new mysqli($servidor, $usuario, $clave, $basedatos);

// Verificar si la conexión fue exitosa
if ($conn->connect_error) {
    die("Conexión fallida: " . $conn->connect_error);
}
?>
