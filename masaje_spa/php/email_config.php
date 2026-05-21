<?php
/**
 * CONFIGURACIÓN DE CORREOS PARA MASAJES PRO
 * 
 * Este archivo contiene ejemplos de cómo configurar el envío de correos
 * Descomenta y personaliza según tus necesidades
 */

// ============================================================================
// OPCIÓN 1: Usar la función mail() de PHP (RECOMENDADO PARA SERVIDOR COMPARTIDO)
// ============================================================================

/*
// En php/registro.php - Descomentar esta sección para enviar correos

$destinatario = $correo;
$asunto = "Confirmación de tu cita en Masajes Pro";

$mensaje = "Hola " . htmlspecialchars($nombre) . ",\n\n";
$mensaje .= "Tu cita ha sido registrada exitosamente.\n\n";
$mensaje .= "═══════════════════════════════════════════\n";
$mensaje .= "DETALLES DE TU CITA\n";
$mensaje .= "═══════════════════════════════════════════\n\n";
$mensaje .= "Servicio: " . htmlspecialchars($servicio) . "\n";
$mensaje .= "Fecha: " . $fecha_cita . "\n";
$mensaje .= "Hora: " . $hora_cita . "\n";
$mensaje .= "Comentarios: " . htmlspecialchars($comentarios) . "\n\n";
$mensaje .= "═══════════════════════════════════════════\n";
$mensaje .= "INFORMACIÓN DE CONTACTO\n";
$mensaje .= "═══════════════════════════════════════════\n\n";
$mensaje .= "📞 Teléfono: +52 314 576 2908\n";
$mensaje .= "📍 Ubicación: Colonia Miramar, Número 15\n";
$mensaje .= "           Manzanillo, Colima\n\n";
$mensaje .= "Te esperamos en Masajes Pro.\n\n";
$mensaje .= "Saludos,\n";
$mensaje .= "Tu Terapeuta de Masajes\n";

$headers = "From: info@masajespro.com\r\n";
$headers .= "Reply-To: info@masajespro.com\r\n";
$headers .= "Content-Type: text/plain; charset=UTF-8\r\n";

mail($destinatario, $asunto, $mensaje, $headers);
*/

// ============================================================================
// OPCIÓN 2: Usar PHPMailer (RECOMENDADO PARA CONTROL TOTAL)
// ============================================================================

/*
// Instalar primero con: composer require phpmailer/phpmailer
// Luego descomentar esta sección

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'vendor/autoload.php';

function enviarCorreoRegistro($nombre, $correo, $servicio, $fecha, $hora) {
    $mail = new PHPMailer(true);
    
    try {
        // Configuración del servidor SMTP
        $mail->isSMTP();
        $mail->Host       = 'smtp.gmail.com';  // Usar tu servidor SMTP
        $mail->SMTPAuth   = true;
        $mail->Username   = 'tu-email@gmail.com';  // Tu correo
        $mail->Password   = 'tu-contraseña-app';   // Contraseña de aplicación
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port       = 587;

        // Remitente y destinatario
        $mail->setFrom('info@relaxspa.com', 'Relax Spa');
        $mail->addAddress($correo, $nombre);

        // Contenido
        $mail->isHTML(true);
        $mail->Subject = 'Confirmación de tu cita en Relax Spa';
        $mail->Body = "
            <html>
            <body style='font-family: Arial, sans-serif;'>
                <h2 style='color: #9b59b6;'>¡Hola " . htmlspecialchars($nombre) . "!</h2>
                <p>Tu cita ha sido registrada exitosamente en Relax Spa.</p>
                
                <h3 style='border-bottom: 2px solid #9b59b6;'>Detalles de tu cita:</h3>
                <p>
                    <strong>Servicio:</strong> " . htmlspecialchars($servicio) . "<br>
                    <strong>Fecha:</strong> " . $fecha . "<br>
                    <strong>Hora:</strong> " . $hora . "
                </p>
                
                <h3 style='border-bottom: 2px solid #9b59b6;'>Información de contacto:</h3>
                <p>
                    📞 Teléfono: <strong>+52 314 576 2908</strong><br>
                    📍 Ubicación: Colonia Miramar, Número 15<br>
                    📍 Manzanillo, Colima
                </p>
                
                <p>Te esperamos en Relax Spa.</p>
                <p>
                    Saludos,<br>
                    <strong>Equipo Relax Spa</strong>
                </p>
            </body>
            </html>
        ";
        $mail->AltBody = 'Ver este correo en un cliente de correo compatibles con HTML';

        $mail->send();
        return true;
        
    } catch (Exception $e) {
        error_log("Error al enviar correo: " . $mail->ErrorInfo);
        return false;
    }
}

// Usar: enviarCorreoRegistro($nombre, $correo, $servicio, $fecha_cita, $hora_cita);
*/

// ============================================================================
// OPCIÓN 3: Usar SendGrid (RECOMENDADO PARA PRODUCCIÓN)
// ============================================================================

/*
// Instalar primero: composer require sendgrid/sendgrid
// Luego descomentar esta sección

use SendGrid\Mail\Mail;

function enviarConSendGrid($destinatario, $asunto, $contenidoHTML) {
    $email = new Mail();
    $email->setFrom("noreply@relaxspa.com", "Relax Spa");
    $email->setSubject($asunto);
    $email->addTo($destinatario);
    $email->addContent("text/html", $contenidoHTML);

    $sendgrid = new \SendGrid(getenv('SENDGRID_API_KEY'));
    
    try {
        $response = $sendgrid->send($email);
        return $response->statusCode() === 202;
    } catch (Exception $e) {
        error_log('Error al enviar con SendGrid: ' . $e->getMessage());
        return false;
    }
}
*/

// ============================================================================
// OPCIÓN 4: Usar Mailgun (ALTERNATIVA A SENDGRID)
// ============================================================================

/*
// Instalar primero: composer require mailgun/mailgun-php
// Luego descomentar esta sección

use Mailgun\Mailgun;

function enviarConMailgun($destinatario, $asunto, $contenido) {
    $mgClient = Mailgun::create('your-api-key-here');
    
    $result = $mgClient->messages()->send('relaxspa.com', array(
        'from'    => 'noreply@relaxspa.com',
        'to'      => $destinatario,
        'subject' => $asunto,
        'html'    => $contenido
    ));
    
    return true;
}
*/

// ============================================================================
// CONFIGURACIÓN RECOMENDADA POR ENTORNO
// ============================================================================

/*
DESARROLLO LOCAL:
- Usar la función mail() de PHP
- O configurar un servicio fake como Mailtrap
- Los correos se guardarán en los archivos JSON

PRODUCCIÓN (SERVIDOR COMPARTIDO):
- PHPMailer con SMTP de tu proveedor
- O SendGrid/Mailgun para máxima confiabilidad

PRODUCCIÓN (DEDICADO):
- Configurar correo directo en el servidor
- O usar SendGrid/Mailgun
*/

// ============================================================================
// CREDENCIALES SEGURAS (Usar variables de entorno)
// ============================================================================

/*
Nunca guardes contraseñas en el código.
Usa variables de entorno en un archivo .env

Ejemplo archivo .env:
```
SMTP_HOST=smtp.gmail.com
SMTP_USER=tu-email@gmail.com
SMTP_PASS=tu-contraseña-app
SENDGRID_API_KEY=SG.xxxxxxxxxxxxx
MAILGUN_API_KEY=key-xxxxxxxxxxxxx
```

Luego cárgalo con:
```php
require 'vendor/autoload.php';
$dotenv = Dotenv\Dotenv::createImmutable(__DIR__);
$dotenv->load();

$smtp_host = $_ENV['SMTP_HOST'];
```
*/

?>

<!-- 

EJEMPLO DE CORREO HTML PERSONALIZADO

Puedes copiar este HTML y adaptarlo para tus correos

-->

<!DOCTYPE html>
<html>
<head>
    <style>
        body { font-family: Arial, sans-serif; background-color: #f4f4f4; }
        .container { max-width: 600px; margin: 0 auto; background-color: white; }
        .header { background: linear-gradient(135deg, #9b59b6 0%, #8e44ad 100%); color: white; padding: 20px; text-align: center; }
        .content { padding: 20px; }
        .footer { background-color: #f4f4f4; padding: 20px; text-align: center; color: #666; }
        .btn { background-color: #e74c3c; color: white; padding: 10px 20px; text-decoration: none; border-radius: 5px; display: inline-block; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>Relax Spa</h1>
            <p>Tu Bienestar es Nuestra Prioridad</p>
        </div>
        
        <div class="content">
            <h2>¡Hola!</h2>
            <p>Tu cita ha sido registrada exitosamente.</p>
            
            <h3>Detalles de tu cita:</h3>
            <ul>
                <li><strong>Servicio:</strong> [SERVICIO]</li>
                <li><strong>Fecha:</strong> [FECHA]</li>
                <li><strong>Hora:</strong> [HORA]</li>
            </ul>
            
            <h3>Información de contacto:</h3>
            <p>
                📞 <strong>+52 314 576 2908</strong><br>
                📍 Colonia Miramar, Número 15, Manzanillo, Colima
            </p>
            
            <p><a href="http://localhost/masaje_spa/" class="btn">Ver más detalles</a></p>
        </div>
        
        <div class="footer">
            <p>&copy; 2026 Relax Spa. Todos los derechos reservados.</p>
            <p>Esta es una comunicación automática, no responder a este correo.</p>
        </div>
    </div>
</body>
</html>
