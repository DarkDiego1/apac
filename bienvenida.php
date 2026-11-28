<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require_once __DIR__ . '/phpmailer/src/Exception.php';
require_once __DIR__ . '/phpmailer/src/PHPMailer.php';
require_once __DIR__ . '/phpmailer/src/SMTP.php';

function enviarCorreoBienvenida($correoDestino, $nombreUsuario) {
    $mail = new PHPMailer(true);

    try {
        // Configuración del servidor SMTP (ejemplo con Gmail)
        $mail->isSMTP();
        $mail->Host       = 'smtp.gmail.com';
        $mail->SMTPAuth   = true;
        $mail->Username   = 'apac10200@gmail.com';        
        $mail->Password   = 'shaa qrsa cqnl reoi';       
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port       = 587;
        $mail->CharSet    = 'UTF-8';

        // Remitente y destinatario
        $mail->setFrom('apac10200@gmail.com', 'APAC');
        $mail->addAddress($correoDestino, $nombreUsuario);

        // Contenido del correo
        $mail->isHTML(true);
        $mail->Subject = '¡Bienvenido(a) a APAC!';
        $mail->Body    = "
            <div style='font-family: Arial, sans-serif; max-width: 500px; margin: auto; padding: 20px; border: 1px solid #e0e0e0; border-radius: 10px;'>
                <h2 style='color: #198754; text-align: center;'>¡Hola, " . htmlspecialchars($nombreUsuario) . "!</h2>
                <p style='color: #333; font-size: 16px;'>Te damos la más cordial bienvenida a <strong>APAC</strong> (Asociación Pro Personas con Parálisis Cerebral).</p>
                <p style='color: #555; font-size: 14px;'>Tu cuenta ha sido creada exitosamente. Ya puedes iniciar sesión en nuestra plataforma para gestionar tus citas y conocer nuestros servicios.</p>
                <hr style='border: none; border-top: 1px solid #eee; margin: 20px 0;'>
                <p style='color: #888; font-size: 12px; text-align: center;'>Este es un mensaje automático, por favor no respondas a este correo.</p>
            </div>
        ";
        $mail->AltBody = "Hola $nombreUsuario, ¡bienvenido(a) a APAC! Tu cuenta ha sido creada exitosamente.";

        $mail->send();
        return true;
    } catch (Exception $e) {
        // Si falla el correo, no detenemos el registro del usuario
        return false;
    }
}
?>