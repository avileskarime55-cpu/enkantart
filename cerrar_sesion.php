<?php
// Iniciar sesión: permite acceder o manipular las variables de sesión activas
session_start();

// Destruir todas las variables de sesión (vacía el arreglo $_SESSION)
$_SESSION = array();

// Destruir la sesión por completo
session_destroy();

// No hay redirección aquí, solo termina la sesión y continúa con el HTML
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8"> <!-- Define el tipo de codificación de caracteres -->
    <meta name="viewport" content="width=device-width, initial-scale=1.0"> <!-- Permite que la página se adapte a distintos dispositivos -->
    <title>Sesión Cerrada</title> <!-- Título que se muestra en la pestaña del navegador -->
    <style>
        /* Estilos generales del cuerpo de la página */
        body {
            font-family: Arial, sans-serif; /* Fuente del texto */
            background-color: #f28af6; /* Color de fondo */
            display: flex; /* Usa flexbox para centrar contenido */
            justify-content: center; /* Centra horizontalmente */
            align-items: center; /* Centra verticalmente */
            height: 100vh; /* Ocupa toda la altura de la ventana */
            margin: 0; /* Elimina márgenes por defecto */
        }

        /* Contenedor principal del mensaje */
        .mensaje {
            background-color: #d1ecf1; /* Fondo celeste claro */
            color: #0c5460; /* Color del texto */
            padding: 40px; /* Espaciado interno */
            border-radius: 10px; /* Bordes redondeados */
            border: 1px solid #bee5eb; /* Borde suave */
            text-align: center; /* Centra el texto */
            max-width: 400px; /* Ancho máximo */
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1); /* Sombra sutil */
        }

        /* Botón de acción */
        .boton {
            background-color: #0e5cc2; /* Azul base */
            color: white; /* Texto blanco */
            padding: 12px 30px; /* Tamaño del botón */
            border: none; /* Sin borde */
            border-radius: 5px; /* Bordes redondeados */
            cursor: pointer; /* Cambia el cursor al pasar */
            margin-top: 20px; /* Espaciado superior */
            text-decoration: none; /* Quita el subrayado de enlaces */
            display: inline-block; /* Permite que se comporte como botón */
            font-size: 16px; /* Tamaño de texto */
        }

        /* Efecto al pasar el mouse sobre el botón */
        .boton:hover {
            background-color: #28a745; /* Cambia a verde al pasar el cursor */
        }
    </style>
</head>
<body>
    <div class="mensaje">
        <!-- Mensaje principal de confirmación -->
        <h2>👋 Sesión Cerrada</h2>
        <p>Has cerrado sesión correctamente</p>

        <!-- Enlace con apariencia de botón para regresar al login -->
        <a href="iniciarsesion.html" class="boton">Volver a Iniciar Sesión</a>
    </div>
</body>
</html>
