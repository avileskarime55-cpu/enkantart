<?php
// ==============================
// INICIO DEL CÓDIGO PHP
// ==============================

// Iniciar sesión de PHP (permite usar variables de sesión)
session_start();

// Mostrar todos los errores para depurar (solo mientras desarrollas)
error_reporting(E_ALL);
ini_set('display_errors', 1);

// ==============================
// CONFIGURACIÓN DE CONEXIÓN A LA BASE DE DATOS
// ==============================
$servidor = "localhost";       // Nombre del servidor (en este caso, local)
$usuario_bd = "root";          // Usuario de la base de datos
$contrasena_bd = "";           // Contraseña del usuario (vacía por defecto en XAMPP)
$base_datos = "enkantart";     // Nombre de la base de datos

// Crear conexión con MySQL usando mysqli
$conexion = new mysqli($servidor, $usuario_bd, $contrasena_bd, $base_datos);

// Verificar si hubo error al conectar
if ($conexion->connect_error) {
    die("Error de conexión: " . $conexion->connect_error); // Termina el script si no se puede conectar
}

// Configurar el conjunto de caracteres a UTF-8 (soporta acentos y ñ)
$conexion->set_charset("utf8mb4");

// ==============================
// PROCESAR DATOS DEL FORMULARIO
// ==============================

// Verifica que la solicitud sea mediante método POST
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    // Comprueba que los campos 'usuario' y 'contrasena' existan en el formulario
    if (isset($_POST['usuario']) && isset($_POST['contrasena'])) {
        
        // Limpia y guarda los datos recibidos para evitar inyección SQL
        $usuario_ingresado = $conexion->real_escape_string(trim($_POST['usuario']));
        $contrasena_ingresada = $_POST['contrasena']; // Se guarda sin limpiar porque se verificará con password_verify
        
        // ==============================
        // CONSULTA SQL PARA BUSCAR USUARIO
        // ==============================
        // Busca coincidencia por nombre de usuario o correo
        $sql = "SELECT id, nombre, apellidos, usuario, correo, contrasena FROM usuarios 
                WHERE usuario = '$usuario_ingresado' OR correo = '$usuario_ingresado'";
        
        // Ejecuta la consulta
        $resultado = $conexion->query($sql);
        
        // ==============================
        // SI EXISTE EL USUARIO
        // ==============================
        if ($resultado->num_rows > 0) {
            // Obtiene los datos de la primera coincidencia
            $fila = $resultado->fetch_assoc();
            
            // Verifica si la contraseña ingresada coincide con la guardada (encriptada)
            if (password_verify($contrasena_ingresada, $fila['contrasena'])) {
                
                // Si es correcta, guarda los datos del usuario en variables de sesión
                $_SESSION['usuario_id'] = $fila['id'];
                $_SESSION['usuario_nombre'] = $fila['nombre'];
                $_SESSION['usuario_apellidos'] = $fila['apellidos'];
                $_SESSION['usuario_user'] = $fila['usuario'];
                $_SESSION['usuario_correo'] = $fila['correo'];
                
                // Muestra una página HTML con mensaje de éxito
                echo "<!DOCTYPE html>
                <html lang='es'>
                <head>
                    <meta charset='UTF-8'>
                    <meta name='viewport' content='width=device-width, initial-scale=1.0'>
                    <title>Acceso Exitoso</title>
                    <style>
                        body {
                            font-family: Arial, sans-serif;
                            background-color: #f28af6;
                            display: flex;
                            justify-content: center;
                            align-items: center;
                            height: 100vh;
                            margin: 0;
                        }
                        .mensaje {
                            background-color: #d4edda;
                            color: #155724;
                            padding: 40px;
                            border-radius: 10px;
                            border: 1px solid #c3e6cb;
                            text-align: center;
                            max-width: 400px;
                            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
                        }
                        .boton {
                            background-color: #28a745;
                            color: white;
                            padding: 12px 30px;
                            border: none;
                            border-radius: 5px;
                            cursor: pointer;
                            margin-top: 20px;
                            text-decoration: none;
                            display: inline-block;
                            font-size: 16px;
                        }
                        .boton:hover {
                            background-color: #218838;
                        }
                        .usuario-info {
                            background-color: rgba(255,255,255,0.5);
                            padding: 15px;
                            border-radius: 5px;
                            margin: 15px 0;
                        }
                    </style>
                </head>
                <body>
                    <div class='mensaje'>
                        <h2>✅ Bienvenido</h2>
                        <!-- Muestra datos del usuario que inició sesión -->
                        <div class='usuario-info'>
                            <p><strong>Usuario:</strong> " . htmlspecialchars($fila['usuario']) . "</p>
                            <p><strong>Nombre:</strong> " . htmlspecialchars($fila['nombre'] . ' ' . $fila['apellidos']) . "</p>
                        </div>
                        <p>Has iniciado sesión correctamente</p>
                        <!-- Botones para ir al inicio o cerrar sesión -->
                        <a href='index.html' class='boton'>Ir al Inicio</a>
                        <a href='cerrar_sesion.php' class='boton' style='background-color: #dc3545;'>Cerrar Sesión</a>
                    </div>
                </body>
                </html>";
                
            } else {
                // ==============================
                // CONTRASEÑA INCORRECTA
                // ==============================
                echo "<!DOCTYPE html>
                <html lang='es'>
                <head>
                    <meta charset='UTF-8'>
                    <meta name='viewport' content='width=device-width, initial-scale=1.0'>
                    <title>Error de Acceso</title>
                    <style>
                        body {
                            font-family: Arial, sans-serif;
                            background-color: #f28af6;
                            display: flex;
                            justify-content: center;
                            align-items: center;
                            height: 100vh;
                            margin: 0;
                        }
                        .mensaje {
                            background-color: #f8d7da;
                            color: #721c24;
                            padding: 40px;
                            border-radius: 10px;
                            border: 1px solid #f5c6cb;
                            text-align: center;
                            max-width: 400px;
                            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
                        }
                        .boton {
                            background-color: #0e5cc2;
                            color: white;
                            padding: 12px 30px;
                            border: none;
                            border-radius: 5px;
                            cursor: pointer;
                            margin-top: 20px;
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
                        <p>Contraseña incorrecta</p>
                        <a href='iniciarsesion.html' class='boton'>Regresar</a>
                    </div>
                </body>
                </html>";
            }
        } else {
            // ==============================
            // USUARIO NO ENCONTRADO EN LA BASE DE DATOS
            // ==============================
            echo "<!DOCTYPE html>
            <html lang='es'>
            <head>
                <meta charset='UTF-8'>
                <meta name='viewport' content='width=device-width, initial-scale=1.0'>
                <title>Error de Acceso</title>
                <style>
                    body {
                        font-family: Arial, sans-serif;
                        background-color: #f28af6;
                        display: flex;
                        justify-content: center;
                        align-items: center;
                        height: 100vh;
                        margin: 0;
                    }
                    .mensaje {
                        background-color: #f8d7da;
                        color: #721c24;
                        padding: 40px;
                        border-radius: 10px;
                        border: 1px solid #f5c6cb;
                        text-align: center;
                        max-width: 400px;
                        box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
                    }
                    .boton {
                        background-color: #0e5cc2;
                        color: white;
                        padding: 12px 30px;
                        border: none;
                        border-radius: 5px;
                        cursor: pointer;
                        margin-top: 20px;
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
                    <p>Usuario o correo no encontrado</p>
                    <p>¿Aún no tienes cuenta?</p>
                    <a href='iniciarsesion.html' class='boton'>Regresar</a>
                    <a href='registro2.html' class='boton' style='background-color: #28a745;'>Registrarme</a>
                </div>
            </body>
            </html>";
        }
        
    } else {
        // ==============================
        // FALTAN CAMPOS EN EL FORMULARIO
        // ==============================
        echo "<!DOCTYPE html>
        <html lang='es'>
        <head>
            <meta charset='UTF-8'>
            <title>Error</title>
            <style>
                body { 
                    font-family: Arial, sans-serif; 
                    padding: 20px; 
                    background-color: #f28af6; 
                }
                .error { 
                    background-color: #f8d7da; 
                    color: #721c24; 
                    padding: 20px; 
                    border-radius: 8px; 
                    max-width: 500px; 
                    margin: 50px auto; 
                    text-align: center;
                }
                .boton { 
                    background-color: #0e5cc2; 
                    color: white; 
                    padding: 10px 20px; 
                    text-decoration: none; 
                    display: inline-block; 
                    margin-top: 10px; 
                    border-radius: 4px; 
                }
            </style>
        </head>
        <body>
            <div class='error'>
                <h2>Faltan campos del formulario</h2>
                <p>Por favor, completa todos los campos.</p>
                <a href='iniciarsesion.html' class='boton'>Regresar</a>
            </div>
        </body>
        </html>";
    }
} else {
    // ==============================
    // SI NO SE ENVIARON DATOS POR POST (ACCESO DIRECTO)
    // ==============================
    header("Location: iniciarsesion.html"); // Redirige al formulario de inicio
    exit(); // Detiene el script
}

// ==============================
// CERRAR LA CONEXIÓN A LA BASE DE DATOS
// ==============================
$conexion->close();
?>
