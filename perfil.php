<?php
// Iniciar sesión
session_start(); // Inicia (o reanuda) una sesión PHP para acceder a $_SESSION.

// Verificar si el usuario ha iniciado sesión
if (!isset($_SESSION['usuario_id'])) { // Comprueba si la variable de sesión 'usuario_id' no está definida.
    // Si no hay sesión, redirigir al login
    header("Location: iniciarsesion.html"); // Envía una cabecera HTTP para redirigir al usuario a iniciarsesion.html.
    exit(); // Detiene la ejecución del script inmediatamente tras la redirección.
}

// Configuración de la conexión a la base de datos
$servidor = "localhost"; // Nombre del servidor de la base de datos (host).
$usuario_bd = "root"; // Usuario de la base de datos.
$contrasena_bd = ""; // Contraseña de la base de datos (vacía en este caso).
$base_datos = "enkantart"; // Nombre de la base de datos a usar.

// Crear conexión
$conexion = new mysqli($servidor, $usuario_bd, $contrasena_bd, $base_datos); // Crea una nueva conexión mysqli usando los parámetros anteriores.

// Verificar la conexión
if ($conexion->connect_error) { // Si la propiedad connect_error no está vacía, hubo un error al conectar.
    die("Error de conexión: " . $conexion->connect_error); // Muestra el mensaje de error y termina la ejecución.
}

// Configurar el charset a UTF-8
$conexion->set_charset("utf8mb4"); // Establece el juego de caracteres a utf8mb4 para soportar emoji y caracteres multibyte.

// Obtener los datos completos del usuario
$usuario_id = $_SESSION['usuario_id']; // Asigna el id del usuario desde la sesión a una variable local.
$sql = "SELECT * FROM usuarios WHERE id = $usuario_id"; // Prepara la consulta SQL para obtener todos los campos del usuario con ese id.
$resultado = $conexion->query($sql); // Ejecuta la consulta en la conexión mysqli.

// Nota: la consulta arriba no usa sentencias preparadas; si $usuario_id no es numérico podría presentar riesgo de inyección.
// Sin embargo, aquí se espera que provenga de la sesión (menor riesgo), pero lo más seguro sería validar/forzar tipo entero.

// Verificar si se obtuvo algún resultado
if ($resultado->num_rows > 0) { // Si el resultado tiene al menos una fila...
    $usuario = $resultado->fetch_assoc(); // ...obtiene la primera fila como un arreglo asociativo y la guarda en $usuario.
} else {
    // Si no se encuentra el usuario, cerrar sesión
    session_destroy(); // Destruye la sesión actual.
    header("Location: iniciarsesion.html"); // Redirige al formulario de inicio de sesión.
    exit(); // Termina la ejecución del script.
}

$conexion->close(); // Cierra la conexión con la base de datos.
?>
<!DOCTYPE html>
<html lang="es"> <!-- Define el idioma del documento como español -->
<head>
    <meta charset="UTF-8"> <!-- Juego de caracteres del documento -->
    <meta name="viewport" content="width=device-width, initial-scale=1.0"> <!-- Hace la página responsiva en móviles -->
    <title>Mi Perfil - EnkantArt</title> <!-- Título que aparece en la pestaña del navegador -->
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        } /* Resetea márgenes/paddings y usa box-sizing para manejo consistente de cajas */

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 50%, #f093fb 100%);
            min-height: 100vh;
            padding: 20px;
        } /* Estilos base del body: fuente, fondo degradado, altura mínima y padding */

        .container {
            max-width: 1200px;
            margin: 0 auto;
        } /* Centra el contenido y limita el ancho máximo */

        /* Header artístico */
        .header {
            background: rgba(255, 255, 255, 0.95);
            padding: 20px 30px;
            border-radius: 20px;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.2);
            margin-bottom: 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
        } /* Estilos del encabezado: fondo semitransparente, padding, sombra, y layout flex */

        .logo {
            font-size: 28px;
            font-weight: bold;
            background: linear-gradient(135deg, #667eea, #764ba2);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        } /* Estilo del logo: gradiente aplicado al texto mediante background-clip y text-fill-color transparente */

        .nav-buttons {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
        } /* Contenedor de botones de navegación: layout flex con separación */

        .btn {
            padding: 10px 20px;
            border: none;
            border-radius: 25px;
            cursor: pointer;
            font-size: 14px;
            font-weight: 600;
            text-decoration: none;
            display: inline-block;
            transition: all 0.3s ease;
        } /* Estilos base para botones: padding, borde redondeado, cursor y transición */

        .btn-primary {
            background: linear-gradient(135deg, #667eea, #764ba2);
            color: white;
        } /* Botón primario con degradado y texto blanco */

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(102, 126, 234, 0.4);
        } /* Efecto hover: elevación y sombra */

        .btn-secondary {
            background: #f093fb;
            color: white;
        } /* Botón secundario */

        .btn-secondary:hover {
            background: #e678f0;
            transform: translateY(-2px);
        } /* Hover para secundario */

        .btn-danger {
            background: #ff6b6b;
            color: white;
        } /* Botón de peligro (cerrar sesión) */

        .btn-danger:hover {
            background: #ee5a52;
            transform: translateY(-2px);
        } /* Hover para botón peligro */

        /* Perfil principal */
        .perfil-card {
            background: rgba(241, 99, 184, 0.95);
            border-radius: 30px;
            padding: 40px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
            position: relative;
            overflow: hidden;
        } /* Tarjeta principal del perfil con fondo, radio y sombra */

        .perfil-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 200px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border-radius: 30px 30px 0 0;
            z-index: 0;
        } /* Pseudoelemento decorativo en la parte superior de la tarjeta (gradiente) */

        .perfil-header {
            position: relative;
            z-index: 1;
            text-align: center;
            margin-bottom: 40px;
        } /* Encabezado del perfil por encima del pseudoelemento */

        .avatar {
            width: 150px;
            height: 150px;
            border-radius: 50%;
            background: linear-gradient(135deg, #f093fb, #f5576c);
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 20px;
            font-size: 60px;
            color: white;
            font-weight: bold;
            border: 5px solid white;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.3);
            text-transform: uppercase;
        } /* Estilo del avatar: círculo con gradiente, centrado y texto grande */

        .perfil-nombre {
            font-size: 32px;
            font-weight: bold;
            color: white;
            margin-bottom: 5px;
            text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.3);
        } /* Nombre del perfil con sombra y estilo destacado */

        .perfil-usuario {
            font-size: 18px;
            color: rgba(255, 255, 255, 0.9);
            font-weight: 500;
        } /* Nombre de usuario (handle) */

        /* Información del perfil */
        .info-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 25px;
            margin-top: 30px;
        } /* Grid responsivo para las tarjetas de información */

        .info-card {
            background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
            padding: 25px;
            border-radius: 20px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
            transition: all 0.3s ease;
        } /* Tarjeta individual de información con degradado y transición */

        .info-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.2);
        } /* Efecto hover en cada info-card */

        .info-label {
            font-size: 12px;
            text-transform: uppercase;
            letter-spacing: 1px;
            color: #667eea;
            font-weight: 700;
            margin-bottom: 8px;
            display: flex;
            align-items: center;
            gap: 8px;
        } /* Estilo para la etiqueta (label) dentro de cada info-card */

        .info-icon {
            font-size: 18px;
        } /* Tamaño del icono dentro del label */

        .info-value {
            font-size: 18px;
            color: #2d3748;
            font-weight: 600;
        } /* Valor mostrado (datos del usuario) */

        /* Sección de estadísticas artísticas */
        .stats-section {
            margin-top: 40px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            padding: 30px;
            border-radius: 20px;
            color: white;
        } /* Contenedor de estadísticas con degradado y color de texto blanco */

        .stats-title {
            font-size: 24px;
            font-weight: bold;
            margin-bottom: 20px;
            text-align: center;
        } /* Título de la sección de estadísticas */

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
            gap: 20px;
            text-align: center;
        } /* Grid para los items de estadísticas */

        .stat-item {
            background: rgba(255, 255, 255, 0.2);
            padding: 20px;
            border-radius: 15px;
            backdrop-filter: blur(10px);
        } /* Cada bloque estadístico con fondo translúcido y blur */

        .stat-number {
            font-size: 36px;
            font-weight: bold;
            margin-bottom: 5px;
        } /* Número grande en la estadística */

        .stat-label {
            font-size: 14px;
            opacity: 0.9;
        } /* Etiqueta bajo el número estadístico */

        /* Badge de miembro */
        .badge-container {
            display: flex;
            justify-content: center;
            gap: 15px;
            margin-top: 30px;
            flex-wrap: wrap;
        } /* Contenedor de badges centrado */

        .badge {
            background: linear-gradient(135deg, #f093fb, #f5576c);
            color: white;
            padding: 8px 20px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 1px;
        } /* Estilo de cada badge */

        /* Responsive */
        @media (max-width: 768px) {
            .perfil-card {
                padding: 20px;
            }

            .header {
                text-align: center;
            }

            .nav-buttons {
                justify-content: center;
                width: 100%;
                margin-top: 15px;
            }

            .info-grid {
                grid-template-columns: 1fr;
            }
        } /* Ajustes para pantallas pequeñas: más compactos y grid a una columna */
    </style>
</head>
<body>
    <div class="container">
        <!-- Header -->
        <div class="header">
            <div class="logo">🎨 EnkantArt</div> <!-- Logo textual con emoji -->
            <div class="nav-buttons">
                <a href="index.html" class="btn btn-primary">🏠 Inicio</a> <!-- Enlace al 'inicio'; ruta local en disco -->
                <a href="cerrar_sesion.php" class="btn btn-danger">🚪 Cerrar Sesión</a> <!-- Enlace para cerrar sesión (archivo PHP) -->
            </div>
        </div>

        <!-- Tarjeta de perfil -->
        <div class="perfil-card">
            <div class="perfil-header">
                <div class="avatar">
                    <?php 
                    // Primera letra del nombre
                    echo strtoupper(substr($usuario['nombre'], 0, 1)); 
                    ?> <!-- Muestra la primera letra del nombre en mayúscula dentro del avatar -->
                </div>
                <h1 class="perfil-nombre">
                    <?php echo htmlspecialchars($usuario['nombre'] . ' ' . $usuario['apellidos']); ?>
                </h1> <!-- Imprime nombre y apellidos escapando caracteres HTML para seguridad -->
                <p class="perfil-usuario">@<?php echo htmlspecialchars($usuario['usuario']); ?></p> <!-- Imprime el nombre de usuario con @ y escapado -->
            </div>

            <!-- Grid de información -->
            <div class="info-grid">
                <div class="info-card">
                    <div class="info-label">
                        <span class="info-icon">👤</span>
                        Nombre Completo
                    </div>
                    <div class="info-value">
                        <?php echo htmlspecialchars($usuario['nombre'] . ' ' . $usuario['apellidos']); ?>
                    </div> <!-- Repite el nombre completo escapado -->
                </div>

                <div class="info-card">
                    <div class="info-label">
                        <span class="info-icon">📧</span>
                        Correo Electrónico
                    </div>
                    <div class="info-value">
                        <?php echo htmlspecialchars($usuario['correo']); ?>
                    </div> <!-- Muestra el correo del usuario escapado -->
                </div>

                <div class="info-card">
                    <div class="info-label">
                        <span class="info-icon">🎂</span>
                        Fecha de Nacimiento
                    </div>
                    <div class="info-value">
                        <?php 
                        $fecha = new DateTime($usuario['fecha_nacimiento']);
                        echo $fecha->format('d/m/Y'); 
                        ?> <!-- Crea un objeto DateTime desde la fecha de nacimiento y lo formatea día/mes/año -->
                    </div>
                </div>

                <div class="info-card">
                    <div class="info-label">
                        <span class="info-icon">🎯</span>
                        Edad
                    </div>
                    <div class="info-value">
                        <?php echo htmlspecialchars($usuario['edad']); ?> años
                    </div> <!-- Muestra la edad escapada seguida de la palabra "años" -->
                </div>

                <div class="info-card">
                    <div class="info-label">
                        <span class="info-icon">📱</span>
                        Teléfono
                    </div>
                    <div class="info-value">
                        <?php echo htmlspecialchars($usuario['telefono']); ?>
                    </div> <!-- Muestra el teléfono del usuario escapado -->
                </div>

                <div class="info-card">
                    <div class="info-label">
                        <span class="info-icon">⚧️</span>
                        Género
                    </div>
                    <div class="info-value">
                        <?php echo ucfirst(htmlspecialchars($usuario['genero'])); ?>
                    </div> <!-- Muestra el género con la primera letra en mayúscula y escapando HTML -->
                </div>

                <div class="info-card">
                    <div class="info-label">
                        <span class="info-icon">📍</span>
                        Dirección
                    </div>
                    <div class="info-value">
                        <?php echo htmlspecialchars($usuario['direccion']); ?>
                    </div> <!-- Muestra la dirección escapada -->
                </div>

                <div class="info-card">
                    <div class="info-label">
                        <span class="info-icon">📅</span>
                        Miembro Desde
                    </div>
                    <div class="info-value">
                        <?php 
                        $fecha_registro = new DateTime($usuario['fecha_registro']);
                        echo $fecha_registro->format('d/m/Y'); 
                        ?> <!-- Formatea la fecha de registro a día/mes/año -->
                    </div>
                </div>
            </div>

            <!-- Sección de estadísticas -->
            <div class="stats-section">
                <h2 class="stats-title">✨ Tu Actividad Artística</h2> <!-- Título de la sección -->
                <div class="stats-grid">
                    <div class="stat-item">
                        <div class="stat-number">0</div>
                        <div class="stat-label">Obras</div>
                    </div> <!-- Placeholder para número de obras (actualmente 0) -->

                    <div class="stat-item">
                        <div class="stat-number">0</div>
                        <div class="stat-label">Seguidores</div>
                    </div> <!-- Placeholder para seguidores -->

                    <div class="stat-item">
                        <div class="stat-number">0</div>
                        <div class="stat-label">Me Gusta</div>
                    </div> <!-- Placeholder para 'Me Gusta' -->

                    <div class="stat-item">
                        <div class="stat-number">
                            <?php 
                            $registro = new DateTime($usuario['fecha_registro']);
                            $hoy = new DateTime();
                            $diff = $hoy->diff($registro);
                            echo $diff->days; 
                            ?> <!-- Calcula la diferencia en días entre hoy y la fecha de registro y muestra el total de días activos -->
                        </div>
                        <div class="stat-label">Días Activo</div>
                    </div>
                </div>
            </div>

            <!-- Badges -->
            <div class="badge-container">
                <span class="badge">🎨 Artista</span>
                <span class="badge">✨ Miembro Nuevo</span>
                <span class="badge">💎 Cuenta Verificada</span>
            </div> <!-- Badges visibles en la tarjeta (estáticos en este código) -->
        </div>
    </div>
</body>
</html>
