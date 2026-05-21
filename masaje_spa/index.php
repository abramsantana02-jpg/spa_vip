<?php
/**
 * ARCHIVO DE REDIRECCIÓN - MASAJES PRO
 * 
 * Este archivo sirve como punto de entrada principal del proyecto
 * Redirige a la página index.html o puede servir como base para un router
 */

// Obtener la URL solicitada
$request = $_SERVER['REQUEST_URI'];
$base = dirname($_SERVER['SCRIPT_NAME']);

// Limpiar la URL
$request = str_replace($base, '', $request);
$request = '/' . ltrim($request, '/');

// Si es la raíz, redirigir a index.html
if ($request === '/' || $request === '') {
    header('Location: index.html');
    exit;
}

// Si es una solicitud a un archivo específico, permitir que el servidor lo maneje
// Si no existe, mostrar error 404
if (!file_exists(__DIR__ . $request) && !is_dir(__DIR__ . $request)) {
    header("HTTP/1.0 404 Not Found");
    echo "404 - Página no encontrada";
    exit;
}

// Si es un directorio, buscar index.html dentro
if (is_dir(__DIR__ . $request)) {
    $index = __DIR__ . $request . '/index.html';
    if (file_exists($index)) {
        header("Location: " . $request . '/index.html');
    } else {
        header("HTTP/1.0 403 Forbidden");
        echo "403 - Acceso prohibido";
    }
    exit;
}

// Si es un archivo, permitir que se cargue normalmente
?>
