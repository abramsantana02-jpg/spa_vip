<?php
header('Content-Type: application/json');

// Incluir configuración
require_once 'config.php';

// Recibir datos del formulario
$nombre = isset($_POST['nombre']) ? trim($_POST['nombre']) : '';
$correo = isset($_POST['correo']) ? trim($_POST['correo']) : '';
$telefono = isset($_POST['telefono']) ? trim($_POST['telefono']) : '';
$asunto = isset($_POST['asunto']) ? trim($_POST['asunto']) : '';
$mensaje = isset($_POST['mensaje']) ? trim($_POST['mensaje']) : '';

// Validar datos requeridos
$errores = [];

if (empty($nombre)) {
    $errores[] = "El nombre es requerido";
}

if (empty($correo)) {
    $errores[] = "El correo electrónico es requerido";
} elseif (!filter_var($correo, FILTER_VALIDATE_EMAIL)) {
    $errores[] = "El correo electrónico no es válido";
}

if (empty($telefono)) {
    $errores[] = "El teléfono es requerido";
}

if (empty($asunto)) {
    $errores[] = "El asunto es requerido";
}

if (empty($mensaje)) {
    $errores[] = "El mensaje es requerido";
}

// Si hay errores, responder con error
if (!empty($errores)) {
    echo json_encode([
        'success' => false,
        'message' => implode(', ', $errores)
    ]);
    exit;
}

// Preparar datos para guardar
$datos_contacto = [
    'id' => uniqid(),
    'nombre' => htmlspecialchars($nombre),
    'correo' => htmlspecialchars($correo),
    'telefono' => htmlspecialchars($telefono),
    'asunto' => htmlspecialchars($asunto),
    'mensaje' => htmlspecialchars($mensaje),
    'fecha_envio' => date('Y-m-d H:i:s'),
    'ip' => $_SERVER['REMOTE_ADDR']
];

try {
    // Guardar en JSON
    guardarEnJSON('contactos.json', $datos_contacto);
    
    // Enviar correo de confirmación al usuario (opcional)
    $asunto_usuario = "Hemos recibido tu mensaje - Relax Spa";
    $mensaje_usuario = "Hola " . $datos_contacto['nombre'] . ",\n\n";
    $mensaje_usuario .= "Gracias por contactarnos. Hemos recibido tu mensaje y nos pondremos en contacto pronto.\n\n";
    $mensaje_usuario .= "Tu información de contacto:\n";
    $mensaje_usuario .= "Teléfono: " . $datos_contacto['telefono'] . "\n";
    $mensaje_usuario .= "Correo: " . $datos_contacto['correo'] . "\n\n";
    $mensaje_usuario .= "Si tienes dudas, puedes llamarnos al +52 314 576 2908\n\n";
    $mensaje_usuario .= "Saludos,\nEquipo Relax Spa";
    
    $headers = "From: info@relaxspa.com\r\n";
    $headers .= "Content-Type: text/plain; charset=UTF-8\r\n";
    
    // mail($correo, $asunto_usuario, $mensaje_usuario, $headers);
    
    // Enviar correo al administrador (opcional)
    $asunto_admin = "Nuevo mensaje de contacto desde Relax Spa";
    $mensaje_admin = "Nuevo mensaje de contacto recibido:\n\n";
    $mensaje_admin .= "Nombre: " . $datos_contacto['nombre'] . "\n";
    $mensaje_admin .= "Correo: " . $datos_contacto['correo'] . "\n";
    $mensaje_admin .= "Teléfono: " . $datos_contacto['telefono'] . "\n";
    $mensaje_admin .= "Asunto: " . $datos_contacto['asunto'] . "\n";
    $mensaje_admin .= "Mensaje: " . $datos_contacto['mensaje'] . "\n";
    $mensaje_admin .= "Fecha: " . $datos_contacto['fecha_envio'] . "\n";
    $mensaje_admin .= "IP: " . $datos_contacto['ip'] . "\n";
    
    // mail('admin@relaxspa.com', $asunto_admin, $mensaje_admin, $headers);
    
    // Responder con éxito
    echo json_encode([
        'success' => true,
        'message' => 'Tu mensaje ha sido enviado exitosamente. Nos pondremos en contacto pronto.'
    ]);
    
} catch (Exception $e) {
    echo json_encode([
        'success' => false,
        'message' => 'Error al procesar tu mensaje: ' . $e->getMessage()
    ]);
}

?>
