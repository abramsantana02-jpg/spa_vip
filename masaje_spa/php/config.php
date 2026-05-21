<?php
// Configuración de conexión a la base de datos
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "masajes_pro";

// Crear conexión
$conn = new mysqli($servername, $username, $password, $dbname);

// Verificar conexión
if ($conn->connect_error) {
    // Si la base de datos no existe, crear una versión simplificada que guarde en archivos
    // Para desarrollo, vamos a usar archivos JSON
}

// Función para guardar datos en archivo JSON
function guardarEnJSON($archivo, $datos) {
    $ruta = __DIR__ . '/../datos/' . $archivo;
    
    // Crear directorio si no existe
    if (!is_dir(__DIR__ . '/../datos')) {
        mkdir(__DIR__ . '/../datos', 0755, true);
    }
    
    // Leer datos existentes
    $datosExistentes = [];
    if (file_exists($ruta)) {
        $datosExistentes = json_decode(file_get_contents($ruta), true) ?? [];
    }
    
    // Agregar nuevo dato
    $datosExistentes[] = $datos;
    
    // Guardar
    file_put_contents($ruta, json_encode($datosExistentes, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
}

?>
