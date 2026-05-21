<?php
header('Content-Type: application/json');

// Obtener contactos desde el archivo JSON
$ruta = __DIR__ . '/../datos/contactos.json';

if (file_exists($ruta)) {
    $datos = json_decode(file_get_contents($ruta), true);
    echo json_encode([
        'success' => true,
        'datos' => $datos ?? []
    ]);
} else {
    echo json_encode([
        'success' => true,
        'datos' => []
    ]);
}
?>
