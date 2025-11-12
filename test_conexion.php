<?php
// Nombre del servidor donde está MySQL (en XAMPP es 'localhost')
$servidor = "localhost";

// Usuario de la base de datos (por defecto en XAMPP es 'root')
$usuario_bd = "root";

// Contraseña del usuario (vacía por defecto en XAMPP)
$contrasena_bd = "";

// Nombre de la base de datos a la que se conectará
$base_datos = "enkantart";

// -------------------------------------------
// CREAR CONEXIÓN A LA BASE DE DATOS
// -------------------------------------------

// Se crea un nuevo objeto mysqli con los datos anteriores
$conexion = new mysqli($servidor, $usuario_bd, $contrasena_bd, $base_datos);

// -------------------------------------------
// VERIFICAR SI LA CONEXIÓN FUE EXITOSA
// -------------------------------------------

// Si hay un error en la conexión, se detiene el script y se muestra el mensaje de error
if ($conexion->connect_error) {
    die("❌ Error de conexión: " . $conexion->connect_error);
} else {
    // Si no hay errores, se muestra un mensaje de conexión exitosa
    echo "✅ Conexión exitosa a la base de datos enkantart!";
}

// -------------------------------------------
// CERRAR LA CONEXIÓN
// -------------------------------------------

// Se cierra la conexión con la base de datos para liberar recursos
$conexion->close();
?>
