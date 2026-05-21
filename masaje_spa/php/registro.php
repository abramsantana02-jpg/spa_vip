<?php
header('Content-Type: application/json');

// Incluir configuración
require_once 'config.php';

// Recibir datos del formulario
$nombre = isset($_POST['nombre']) ? trim($_POST['nombre']) : '';
$correo = isset($_POST['correo']) ? trim($_POST['correo']) : '';
$telefono = isset($_POST['telefono']) ? trim($_POST['telefono']) : '';
$servicio = isset($_POST['servicio']) ? trim($_POST['servicio']) : '';
$fecha_cita = isset($_POST['fecha_cita']) ? trim($_POST['fecha_cita']) : '';
$hora_cita = isset($_POST['hora_cita']) ? trim($_POST['hora_cita']) : '';
$comentarios = isset($_POST['comentarios']) ? trim($_POST['comentarios']) : '';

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

if (empty($servicio)) {
    $errores[] = "Debe seleccionar un servicio";
}

if (empty($fecha_cita)) {
    $errores[] = "La fecha de cita es requerida";
}

if (empty($hora_cita)) {
    $errores[] = "La hora de cita es requerida";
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
$datos_registro = [
    'id' => uniqid(),
    'nombre' => htmlspecialchars($nombre),
    'correo' => htmlspecialchars($correo),
    'telefono' => htmlspecialchars($telefono),
    'servicio' => htmlspecialchars($servicio),
    'fecha_cita' => $fecha_cita,
    'hora_cita' => $hora_cita,
    'comentarios' => htmlspecialchars($comentarios),
    'fecha_registro' => date('Y-m-d H:i:s'),
    'ip' => $_SERVER['REMOTE_ADDR']
];

try {
    // Guardar en JSON
    guardarEnJSON('registros.json', $datos_registro);
    
    // Enviar correo de confirmación (opcional)
    $asunto = "Confirmación de tu cita en Relax Spa";
    $mensaje = "Hola " . $datos_registro['nombre'] . ",\n\n";
    $mensaje .= "Tu cita ha sido registrada exitosamente.\n\n";
    $mensaje .= "Detalles de tu cita:\n";
    $mensaje .= "Servicio: " . $datos_registro['servicio'] . "\n";
    $mensaje .= "Fecha: " . $datos_registro['fecha_cita'] . "\n";
    $mensaje .= "Hora: " . $datos_registro['hora_cita'] . "\n";
    $mensaje .= "Teléfono de contacto: +52 314 576 2908\n\n";
    $mensaje .= "Te esperamos en Relax Spa - Colonia Miramar, Número 15, Manzanillo, Colima.\n\n";
    $mensaje .= "Saludos,\nEquipo Relax Spa";
    
    $headers = "From: info@relaxspa.com\r\n";
    $headers .= "Content-Type: text/plain; charset=UTF-8\r\n";
    
    // mail($correo, $asunto, $mensaje, $headers);
    
    // Responder con éxito
    echo json_encode([
        'success' => true,
        'message' => 'Cita registrada exitosamente',
        'datos' => $datos_registro
    ]);
    
} catch (Exception $e) {
    echo json_encode([
        'success' => false,
        'message' => 'Error al procesar el registro: ' . $e->getMessage()
    ]);
}

?>
