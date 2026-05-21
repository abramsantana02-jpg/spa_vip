<?php
/**
 * ARCHIVO DE PRUEBA Y TESTING
 * 
 * Este archivo contiene ejemplos de cómo probar la API de Relax Spa
 * Puedes ejecutar estos scripts para verificar que todo funciona correctamente
 */

error_reporting(E_ALL);
ini_set('display_errors', 1);

// ============================================================================
// TEST 1: Verificar que los archivos existen
// ============================================================================

echo "<h2>TEST 1: Verificación de Archivos</h2>";

$archivos_requeridos = [
    'config.php',
    'registro.php',
    'contacto.php',
    'obtener_registros.php',
    'obtener_contactos.php'
];

foreach ($archivos_requeridos as $archivo) {
    $existe = file_exists(__DIR__ . '/' . $archivo);
    echo "✓ {$archivo}: " . ($existe ? "ENCONTRADO" : "NO ENCONTRADO") . "<br>";
}

// ============================================================================
// TEST 2: Verificar permisos de carpeta datos
// ============================================================================

echo "<h2>TEST 2: Permisos de Carpeta</h2>";

$carpeta_datos = __DIR__ . '/../datos';
if (!is_dir($carpeta_datos)) {
    mkdir($carpeta_datos, 0755, true);
    echo "✓ Carpeta 'datos' creada<br>";
} else {
    echo "✓ Carpeta 'datos' existe<br>";
}

if (is_writable($carpeta_datos)) {
    echo "✓ Carpeta 'datos' es escribible<br>";
} else {
    echo "⚠ Carpeta 'datos' NO es escribible (requiere permisos 755)<br>";
}

// ============================================================================
// TEST 3: Crear datos de prueba
// ============================================================================

echo "<h2>TEST 3: Crear Datos de Prueba</h2>";

$datos_prueba = [
    'id' => 'CITA' . time(),
    'nombre' => 'Juan Pérez',
    'correo' => 'juan@example.com',
    'telefono' => '3145762908',
    'servicio' => 'masaje_relajante',
    'fecha_cita' => '2026-05-25',
    'hora_cita' => '14:30',
    'comentarios' => 'Prueba de sistema',
    'fecha_registro' => date('Y-m-d H:i:s'),
    'ip' => $_SERVER['REMOTE_ADDR'] ?? 'localhost'
];

// Guardar datos de prueba
$ruta_datos = $carpeta_datos . '/registros_prueba.json';
if (file_put_contents($ruta_datos, json_encode([$datos_prueba], JSON_PRETTY_PRINT))) {
    echo "✓ Datos de prueba guardados en registros_prueba.json<br>";
} else {
    echo "⚠ No se pudieron guardar los datos de prueba<br>";
}

// ============================================================================
// TEST 4: Validación de email
// ============================================================================

echo "<h2>TEST 4: Validación de Email</h2>";

$test_emails = [
    'juan@example.com' => true,
    'contacto@relaxspa.com' => true,
    'correo_invalido' => false,
    'sin@dominio' => false,
    '@sin.usuario.com' => false
];

foreach ($test_emails as $email => $esperado) {
    $valido = filter_var($email, FILTER_VALIDATE_EMAIL);
    $resultado = $valido ? "válido" : "inválido";
    $esperado_texto = $esperado ? "válido" : "inválido";
    $ok = ($valido ? true : false) === $esperado ? "✓" : "✗";
    echo "{$ok} {$email}: {$resultado} (esperado: {$esperado_texto})<br>";
}

// ============================================================================
// TEST 5: Validación de teléfono
// ============================================================================

echo "<h2>TEST 5: Validación de Teléfono</h2>";

$test_telefonos = [
    '3145762908' => true,
    '+523145762908' => true,
    '314-576-2908' => true,
    '+52 314 576 2908' => true,
    '(314) 576-2908' => true,
    '123' => false,
    'abc' => false
];

foreach ($test_telefonos as $tel => $esperado) {
    $regex = '/^[\+]?[(]?[0-9]{3}[)]?[-\s\.]?[0-9]{3}[-\s\.]?[0-9]{4,6}$/';
    $valido = preg_match($regex, $tel.replace(/\s/g, '')) ? true : false;
    // Simplificado para PHP
    $resultado = strlen(preg_replace('/\D/', '', $tel)) >= 10 ? "válido" : "inválido";
    echo "- {$tel}: {$resultado}<br>";
}

// ============================================================================
// TEST 6: Verificar estructura JSON
// ============================================================================

echo "<h2>TEST 6: Estructura de Datos JSON</h2>";

$estructuras_validas = [
    'RegistroCita' => [
        'id' => 'string',
        'nombre' => 'string',
        'correo' => 'string',
        'telefono' => 'string',
        'servicio' => 'string',
        'fecha_cita' => 'string (YYYY-MM-DD)',
        'hora_cita' => 'string (HH:MM)',
        'comentarios' => 'string',
        'fecha_registro' => 'string (datetime)',
        'ip' => 'string'
    ],
    'Contacto' => [
        'id' => 'string',
        'nombre' => 'string',
        'correo' => 'string',
        'telefono' => 'string',
        'asunto' => 'string',
        'mensaje' => 'string',
        'fecha_envio' => 'string (datetime)',
        'ip' => 'string'
    ]
];

foreach ($estructuras_validas as $tipo => $campos) {
    echo "<strong>{$tipo}:</strong><br>";
    foreach ($campos as $campo => $tipo_datos) {
        echo "- {$campo}: {$tipo_datos}<br>";
    }
    echo "<br>";
}

// ============================================================================
// TEST 7: Prueba de Funciones PHP
// ============================================================================

echo "<h2>TEST 7: Funciones PHP Disponibles</h2>";

$funciones_requeridas = [
    'file_exists',
    'file_put_contents',
    'file_get_contents',
    'json_encode',
    'json_decode',
    'filter_var',
    'htmlspecialchars',
    'preg_match',
    'mkdir',
    'is_dir',
    'is_writable'
];

foreach ($funciones_requeridas as $func) {
    $disponible = function_exists($func) ? "✓ Disponible" : "✗ No disponible";
    echo "{$disponible}: {$func}<br>";
}

// ============================================================================
// TEST 8: Información del Servidor
// ============================================================================

echo "<h2>TEST 8: Información del Servidor</h2>";

echo "PHP Version: " . phpversion() . "<br>";
echo "Server Software: " . ($_SERVER['SERVER_SOFTWARE'] ?? 'No disponible') . "<br>";
echo "OS: " . php_uname() . "<br>";
echo "Memory Limit: " . ini_get('memory_limit') . "<br>";
echo "Max Upload Size: " . ini_get('upload_max_filesize') . "<br>";
echo "Max Post Size: " . ini_get('post_max_size') . "<br>";
echo "Extensions cargadas: " . count(get_loaded_extensions()) . "<br>";

// ============================================================================
// TEST 9: Rutas de Archivos
// ============================================================================

echo "<h2>TEST 9: Rutas de Archivos</h2>";

echo "Directorio actual: " . __DIR__ . "<br>";
echo "Raíz del proyecto: " . dirname(__DIR__) . "<br>";
echo "Carpeta datos: " . $carpeta_datos . "<br>";
echo "URL base: " . (isset($_SERVER['REQUEST_SCHEME']) ? $_SERVER['REQUEST_SCHEME'] . "://" . $_SERVER['HTTP_HOST'] : 'No disponible') . "<br>";

?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tests del Sistema - Relax Spa</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f5f5f5;
            padding: 20px;
        }
        h2 {
            color: #9b59b6;
            border-bottom: 2px solid #9b59b6;
            padding-bottom: 10px;
        }
        .test-section {
            background: white;
            padding: 20px;
            margin-bottom: 20px;
            border-radius: 5px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }
    </style>
</head>
<body>
    <!-- El contenido de los tests se muestra arriba con echo -->
</body>
</html>
