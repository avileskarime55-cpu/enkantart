<?php
// =======================================================
// PROCESAR REGISTRO DE USUARIOS - procesar_registro.php
// =======================================================

// Muestra todos los errores de PHP para facilitar la depuración.
// IMPORTANTE: esto debe quitarse en producción por seguridad.
error_reporting(E_ALL);
ini_set('display_errors', 1);

// -------------------------------------------------------
// CONFIGURACIÓN DE LA CONEXIÓN A LA BASE DE DATOS
// -------------------------------------------------------
$servidor = "localhost";   // Nombre del servidor (por lo general, localhost en XAMPP)
$usuario_bd = "root";      // Usuario predeterminado de MySQL
$contrasena_bd = "";       // Contraseña del usuario root (vacía por defecto en XAMPP)
$base_datos = "enkantart"; // Nombre de la base de datos donde se guardarán los registros

// Crea la conexión con la base de datos usando MySQLi (orientado a objetos)
$conexion = new mysqli($servidor, $usuario_bd, $contrasena_bd, $base_datos);

// Verifica si ocurrió un error al conectar con la base de datos
if ($conexion->connect_error) {
    // Si hay error, se detiene el script y muestra el mensaje
    die("Error de conexión: " . $conexion->connect_error);
}

// Define el conjunto de caracteres a UTF-8 para aceptar acentos y caracteres especiales
$conexion->set_charset("utf8mb4");

// -------------------------------------------------------
// VERIFICAR SI SE ENVIARON DATOS DESDE EL FORMULARIO
// -------------------------------------------------------
if ($_SERVER["REQUEST_METHOD"] == "POST") { // Comprueba si la solicitud fue de tipo POST
    
    // Verifica que todos los campos del formulario estén definidos
    if (isset($_POST['nombre']) && isset($_POST['apellidos']) && isset($_POST['fecha_nacimiento']) && 
        isset($_POST['edad']) && isset($_POST['telefono']) && isset($_POST['genero']) && 
        isset($_POST['direccion']) && isset($_POST['usuario']) && isset($_POST['correo']) && 
        isset($_POST['contrasena'])) {

        // -------------------------------------------------------
        // LIMPIAR Y GUARDAR LOS DATOS DEL FORMULARIO
        // -------------------------------------------------------

        // Se obtiene el valor del campo, se eliminan espacios vacíos (trim) 
        // y se escapan caracteres especiales para evitar inyección SQL (real_escape_string)
        $nombre = $conexion->real_escape_string(trim($_POST['nombre']));
        $apellidos = $conexion->real_escape_string(trim($_POST['apellidos']));
        $fecha_nacimiento = $conexion->real_escape_string($_POST['fecha_nacimiento']);
        $edad = intval($_POST['edad']); // Convierte la edad a número entero
        $telefono = $conexion->real_escape_string(trim($_POST['telefono']));
        $genero = $conexion->real_escape_string($_POST['genero']);
        $direccion = $conexion->real_escape_string(trim($_POST['direccion']));
        $usuario = $conexion->real_escape_string(trim($_POST['usuario']));
        $correo = $conexion->real_escape_string(trim($_POST['correo']));
        $contrasena = $_POST['contrasena']; // Se toma la contraseña tal cual (sin limpiar aún)

        // -------------------------------------------------------
        // ENCRIPTAR LA CONTRASEÑA
        // -------------------------------------------------------
        // Se utiliza password_hash para convertir la contraseña en un formato seguro.
        // Esto evita que se guarde la contraseña real en la base de datos.
        $contrasena_hash = password_hash($contrasena, PASSWORD_DEFAULT);

        // -------------------------------------------------------
        // VERIFICAR SI YA EXISTE EL USUARIO O CORREO
        // -------------------------------------------------------
        // Se busca en la base de datos si ya hay un usuario o correo igual
        $verificar = "SELECT id FROM usuarios WHERE usuario = '$usuario' OR correo = '$correo'";
        $resultado_verificar = $conexion->query($verificar);

        // Si se encuentra algún resultado, significa que el usuario o correo ya existen
        if ($resultado_verificar->num_rows > 0) {
            // Muestra una página de error indicando que ya están registrados
            echo "<!DOCTYPE html>
            <html lang='es'>
            <head>
                <meta charset='UTF-8'>
                <meta name='viewport' content='width=device-width, initial-scale=1.0'>
                <title>Error en Registro</title>
                <style>
                    body {
                        font-family: Arial, sans-serif;
                        background-color: #df6060;
                        display: flex;
                        justify-content: center;
                        align-items: center;
                        height: 100vh;
                        margin: 0;
                    }
                    .mensaje {
                        background-color: #f8d7da;
                        color: #721c24;
                        padding: 30px;
                        border-radius: 8px;
                        border: 1px solid #f5c6cb;
                        text-align: center;
                        max-width: 400px;
                    }
                    .boton {
                        background-color: #0e5cc2;
                        color: white;
                        padding: 10px 20px;
                        border: none;
                        border-radius: 4px;
                        cursor: pointer;
                        margin-top: 15px;
                        text-decoration: none;
                        display: inline-block;
                    }
                    .boton:hover {
                        background-color: #e11919;
                    }
                </style>
            </head>
            <body>
                <div class='mensaje'>
                    <h2>⚠️ Error</h2>
                    <p>El usuario o correo electrónico ya están registrados.</p>
                    <a href='registro2.html' class='boton'>Regresar</a>
                </div>
            </body>
            </html>";

        } else {
            // -------------------------------------------------------
            // INSERTAR LOS DATOS EN LA BASE DE DATOS
            // -------------------------------------------------------
            // Crea una instrucción SQL para guardar los datos del usuario nuevo
            $sql = "INSERT INTO usuarios (nombre, apellidos, fecha_nacimiento, edad, telefono, genero, direccion, usuario, correo, contrasena) 
                    VALUES ('$nombre', '$apellidos', '$fecha_nacimiento', $edad, '$telefono', '$genero', '$direccion', '$usuario', '$correo', '$contrasena_hash')";
            
            // Ejecuta la consulta SQL
            if ($conexion->query($sql) === TRUE) {
                // Si la inserción fue exitosa, muestra mensaje de éxito con el usuario registrado
                echo "<!DOCTYPE html>
                <html lang='es'>
                <head>
                    <meta charset='UTF-8'>
                    <meta name='viewport' content='width=device-width, initial-scale=1.0'>
                    <title>Registro Exitoso</title>
                    <style>
                        body {
                            font-family: Arial, sans-serif;
                            background-color: #df6060;
                            display: flex;
                            justify-content: center;
                            align-items: center;
                            height: 100vh;
                            margin: 0;
                        }
                        .mensaje {
                            background-color: #d4edda;
                            color: #155724;
                            padding: 30px;
                            border-radius: 8px;
                            border: 1px solid #c3e6cb;
                            text-align: center;
                            max-width: 400px;
                        }
                        .boton {
                            background-color: #0e5cc2;
                            color: white;
                            padding: 10px 20px;
                            border: none;
                            border-radius: 4px;
                            cursor: pointer;
                            margin-top: 15px;
                            text-decoration: none;
                            display: inline-block;
                        }
                        .boton:hover {
                            background-color: #28a745;
                        }
                    </style>
                </head>
                <body>
                    <div class='mensaje'>
                        <h2>✅ Registro Exitoso</h2>
                        <p>Tu cuenta ha sido creada correctamente.</p>
                        <p><strong>Usuario:</strong> $usuario</p>
                        <a href='iniciarsesion.html' class='boton'>Iniciar Sesión</a>
                    </div>
                </body>
                </html>";
            } else {
                // Si hubo error al insertar los datos, muestra mensaje con el error generado por MySQL
                echo "<!DOCTYPE html>
                <html lang='es'>
                <head>
                    <meta charset='UTF-8'>
                    <meta name='viewport' content='width=device-width, initial-scale=1.0'>
                    <title>Error</title>
                    <style>
                        body {
                            font-family: Arial, sans-serif;
                            background-color: #df6060;
                            display: flex;
                            justify-content: center;
                            align-items: center;
                            height: 100vh;
                            margin: 0;
                        }
                        .mensaje {
                            background-color: #f8d7da;
                            color: #721c24;
                            padding: 30px;
                            border-radius: 8px;
                            border: 1px solid #f5c6cb;
                            text-align: center;
                            max-width: 400px;
                        }
                        .boton {
                            background-color: #0e5cc2;
                            color: white;
                            padding: 10px 20px;
                            border: none;
                            border-radius: 4px;
                            cursor: pointer;
                            margin-top: 15px;
                            text-decoration: none;
                            display: inline-block;
                        }
                    </style>
                </head>
                <body>
                    <div class='mensaje'>
                        <h2>⚠️ Error</h2>
                        <p>Error al registrar: " . $conexion->error . "</p>
                        <a href='registro2.html' class='boton'>Regresar</a>
                    </div>
                </body>
                </html>";
            }
        }
    } else {
        // -------------------------------------------------------
        // MENSAJE SI FALTAN CAMPOS EN EL FORMULARIO
        // -------------------------------------------------------
        echo "<!DOCTYPE html>
        <html lang='es'>
        <head>
            <meta charset='UTF-8'>
            <title>Error</title>
            <style>
                body { font-family: Arial, sans-serif; padding: 20px; background-color: #df6060; }
                .error { background-color: #f8d7da; color: #721c24; padding: 20px; border-radius: 8px; max-width: 500px; margin: 0 auto; }
                .boton { background-color: #0e5cc2; color: white; padding: 10px 20px; text-decoration: none; display: inline-block; margin-top: 10px; border-radius: 4px; }
            </style>
        </head>
        <body>
            <div class='error'>
                <h2>Faltan campos del formulario</h2>
                <p>Por favor, completa todos los campos.</p>
                <a href='registro2.html' class='boton'>Regresar</a>
            </div>
        </body>
        </html>";
    }

} else {
    // -------------------------------------------------------
    // SI NO SE ENVIÓ EL FORMULARIO POR MÉTODO POST
    // -------------------------------------------------------
    // Redirige automáticamente a la página de registro
    header("Location: registro2.html");
    exit();
}

// Cierra la conexión con la base de datos para liberar recursos
$conexion->close();
?>
