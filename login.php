<?php
// ===========================================
// SISTEMA DE LOGIN
// Archivo: login.php
// Base de datos: enkant_art
// ===========================================

// Iniciar sesión PHP
session_start();

// CONFIGURACIÓN DE LA CONEXIÓN
$servidor = "localhost";
$usuario_db = "root";
$password_db = "";
$nombre_db = "enkant_art";

// CONEXIÓN A LA BASE DE DATOS
$conexion = new mysqli($servidor, $usuario_db, $password_db, $nombre_db);
$conexion->set_charset("utf8mb4");

// Verificar conexión
if ($conexion->connect_error) {
    die("<script>
            alert('❌ Error de conexión a la base de datos.');
            window.history.back();
         </script>");
}

// PROCESAR LOGIN SI SE ENVIÓ EL FORMULARIO
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    // Capturar datos del formulario
    $usuario = trim($conexion->real_escape_string($_POST['us']));
    $password_plano = $_POST['ct'];
    
    // Validar campos vacíos
    if (empty($usuario) || empty($password_plano)) {
        echo "<script>
                alert('❌ Por favor, ingresa tu usuario y contraseña.');
                window.history.back();
              </script>";
        exit;
    }
    
    // BUSCAR USUARIO EN LA BASE DE DATOS
    $stmt = $conexion->prepare("SELECT id, usuario, password, correo FROM usuarios WHERE usuario = ? AND estado = 'activo'");
    $stmt->bind_param("s", $usuario);
    $stmt->execute();
    $resultado = $stmt->get_result();
    
    // Verificar si el usuario existe
    if ($resultado->num_rows == 1) {
        $datos_usuario = $resultado->fetch_assoc();
        
        // VERIFICAR LA CONTRASEÑA
        if (password_verify($password_plano, $datos_usuario['password'])) {
            
            // ✅ CONTRASEÑA CORRECTA - INICIAR SESIÓN
            $_SESSION['usuario_id'] = $datos_usuario['id'];
            $_SESSION['usuario'] = $datos_usuario['usuario'];
            $_SESSION['correo'] = $datos_usuario['correo'];
            $_SESSION['tiempo_login'] = time();
            
            // Actualizar último acceso
            $stmt_update = $conexion->prepare("UPDATE usuarios SET ultimo_acceso = NOW() WHERE id = ?");
            $stmt_update->bind_param("i", $datos_usuario['id']);
            $stmt_update->execute();
            $stmt_update->close();
            
            echo "<script>
                    alert('✅ ¡Bienvenido de nuevo, " . htmlspecialchars($datos_usuario['usuario']) . "!');
                    window.location = 'dashboard.php';
                  </script>";
            
        } else {
            // ❌ CONTRASEÑA INCORRECTA
            echo "<script>
                    alert('❌ Contraseña incorrecta. Por favor intenta nuevamente.');
                    window.history.back();
                  </script>";
        }
        
    } else {
        // ❌ USUARIO NO ENCONTRADO
        echo "<script>
                alert('❌ Usuario no encontrado. Verifica tus datos o regístrate.');
                window.history.back();
              </script>";
    }
    
    $stmt->close();
    
} else {
    // Redirigir si intentan acceder directamente
    header("Location: login.html");
    exit;
}

$conexion->close();
?>