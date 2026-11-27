<?php
    use PHPMailer\PHPMailer\PHPMailer;
    use PHPMailer\PHPMailer\Exception;

    require "phpmailer/src/Exception.php";
    require "phpmailer/src/PHPMailer.php";
    require "phpmailer/src/SMTP.php";

    function enviar($para, $asunto, $html, $plano = ""){
        $correo = "blakdiego102@gmail.com";
        $clave = "oggq chbk quwu ycpi";

        $mail = new PHPMailer(true);

        try{
            $mail->isSMTP();
            $mail->Host = "smtp.gmail.com";
            $mail->SMTPAuth = true;
            $mail->Username = $correo;
            $mail->Password = $clave;
            $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
            $mail->Port = 587;
            $mail->CharSet = "UTF-8";

            $mail->setFrom($correo, "APAC");
            $mail->addAddress($para);
            $mail->isHTML(true);
            $mail->Subject = $asunto;
            $mail->Body = $html;
            $mail->AltBody = $plano;

            $mail->send();
            return true;
        }catch(Exception $e){
            return false;
        }
    }

    function texto_cita($nom, $pac, $fecha, $hora, $cod){
        $dir = "Fresnillo, Zacatecas";
        $f = date("d/m/Y", strtotime($fecha));

        return "Hola " . $nom . ",\n\n"
            . "Tu cita en APAC quedó confirmada.\n\n"
            . "Paciente: " . $pac . "\n"
            . "Fecha: " . $f . "\n"
            . "Hora: " . $hora . "\n"
            . "Lugar: " . $dir . "\n"
            . "Código de verificación: " . $cod . "\n\n"
            . "Presenta este código al llegar. También puedes consultarla en la sección Mis citas del sitio.\n";
    }

    function html_cita($nom, $pac, $fecha, $hora, $cod){
        $dir = "Fresnillo, Zacatecas";
        $f = date("d/m/Y", strtotime($fecha));
        $e = function($v){ return htmlspecialchars($v, ENT_QUOTES, "UTF-8"); };

        $nom = $e($nom);
        $pac = $e($pac);
        $hora = $e($hora);
        $cod = $e($cod);
        $dir = $e($dir);

        $fila = function($et, $val){
            return '<tr>'
                . '<td style="padding:12px 0;border-bottom:1px solid #e5eef0;font-size:13px;color:#6b7c85;width:38%;">' . $et . '</td>'
                . '<td style="padding:12px 0;border-bottom:1px solid #e5eef0;font-size:15px;color:#1f2d36;font-weight:600;">' . $val . '</td>'
                . '</tr>';
        };

        return '<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>Cita confirmada</title>
</head>
<body style="margin:0;padding:0;background:#eef4f6;font-family:Segoe UI,Helvetica,Arial,sans-serif;">
<table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="background:#eef4f6;padding:32px 12px;">
<tr><td align="center">
<table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="max-width:560px;background:#ffffff;border-radius:16px;overflow:hidden;box-shadow:0 4px 18px rgba(15,60,70,0.10);">

<tr><td style="background:#0f766e;padding:28px 32px;text-align:center;">
<div style="font-size:26px;font-weight:700;letter-spacing:3px;color:#ffffff;">APAC</div>
<div style="font-size:12px;color:#b7e4de;margin-top:4px;letter-spacing:1px;">CONFIRMACIÓN DE CITA</div>
</td></tr>

<tr><td style="padding:32px 32px 8px;text-align:center;">
<div style="width:56px;height:56px;line-height:56px;margin:0 auto 16px;border-radius:50%;background:#d9f2ee;color:#0f766e;font-size:30px;font-weight:700;">&#10003;</div>
<div style="font-size:22px;font-weight:700;color:#1f2d36;">Tu cita quedó confirmada</div>
<div style="font-size:15px;color:#51636d;margin-top:8px;line-height:1.5;">Hola ' . $nom . ', estos son los datos de tu cita.</div>
</td></tr>

<tr><td style="padding:16px 32px 8px;">
<table role="presentation" width="100%" cellpadding="0" cellspacing="0">'
. $fila("Paciente", $pac)
. $fila("Fecha", $f)
. $fila("Hora", $hora)
. $fila("Lugar", $dir) .
'</table>
</td></tr>

<tr><td style="padding:20px 32px 8px;">
<table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="background:#f2fbf9;border:2px dashed #0f766e;border-radius:12px;">
<tr><td style="padding:18px;text-align:center;">
<div style="font-size:12px;color:#51636d;letter-spacing:1px;text-transform:uppercase;">Código de verificación</div>
<div style="font-size:30px;font-weight:700;color:#0f766e;letter-spacing:6px;margin-top:6px;font-family:Consolas,Courier New,monospace;">' . $cod . '</div>
</td></tr>
</table>
</td></tr>

<tr><td style="padding:20px 32px 32px;text-align:center;font-size:14px;color:#51636d;line-height:1.6;">
Presenta este código al llegar.<br>
También puedes consultar tu cita en la sección <strong style="color:#1f2d36;">Mis citas</strong> del sitio.
</td></tr>

<tr><td style="background:#f6f9fa;padding:18px 32px;text-align:center;font-size:12px;color:#8a99a1;line-height:1.5;">
APAC · Fresnillo, Zacatecas<br>
Este mensaje se envió de forma automática, por favor no respondas a este correo.
</td></tr>

</table>
</td></tr>
</table>
</body>
</html>';
    }
?>