<?php
    $smtpUser     = "apac10200@gmail.com"; 
    $smtpPass     = "shaa qrsa cqnl reoi";   
    $destinatario = "";                     

    use PHPMailer\PHPMailer\PHPMailer;
    use PHPMailer\PHPMailer\Exception;

    require_once __DIR__ . "/phpmailer/src/Exception.php";
    require_once __DIR__ . "/phpmailer/src/PHPMailer.php";
    require_once __DIR__ . "/phpmailer/src/SMTP.php";

    function enviar($para, $asunto, $html, $plano = ""){
        global $smtpUser, $smtpPass, $destinatario;

        $destino = trim((string) $para);
        if($destino === "" && trim((string) $destinatario) !== ""){
            $destino = trim((string) $destinatario);
        }
        if($destino === ""){
            return false;
        }

        $mail = new PHPMailer(true);

        try{
            $mail->isSMTP();
            $mail->Host       = "smtp.gmail.com";
            $mail->SMTPAuth   = true;
            $mail->Username   = trim($smtpUser);
            $mail->Password   = trim($smtpPass);
            $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
            $mail->Port       = 587;
            $mail->Timeout    = 15;
            $mail->CharSet    = "UTF-8";

            $mail->setFrom(trim($smtpUser), "APAC");
            $mail->addAddress($destino);

            $copia = trim((string) $destinatario);
            if($copia !== "" && strcasecmp($copia, $destino) !== 0){
                $mail->addBCC($copia);
            }

            $mail->isHTML(true);
            $mail->Subject = $asunto;
            $mail->Body    = $html;
            $mail->AltBody = $plano !== "" ? $plano : strip_tags($html);

            $logo = __DIR__ . "/img/logo.png";
            if(file_exists($logo) && strpos($html, "cid:apac_logo") !== false){
                $mail->addEmbeddedImage($logo, "apac_logo", "logo.png");
            }

            $mail->send();
            return true;
        }catch(Exception $e){
            return false;
        }
    }

    function fecha_es($fecha){
        $ts = strtotime($fecha);
        if(!$ts){
            return $fecha;
        }
        $dias = ["Domingo", "Lunes", "Martes", "Miércoles", "Jueves", "Viernes", "Sábado"];
        $meses = ["", "enero", "febrero", "marzo", "abril", "mayo", "junio", "julio", "agosto", "septiembre", "octubre", "noviembre", "diciembre"];
        $d = $dias[(int) date("w", $ts)];
        $num = (int) date("j", $ts);
        $m = $meses[(int) date("n", $ts)];
        $y = date("Y", $ts);
        return $d . " " . $num . " de " . $m . " de " . $y;
    }

    function texto_cita($nom, $pac, $fecha, $hora, $cod, $ter = ""){
        $dir = "APAC, Fresnillo, Zacatecas";
        $f = fecha_es($fecha);

        $txt = "Hola " . $nom . ",\n\n"
            . "Tu cita en APAC quedó confirmada.\n\n"
            . "Paciente: " . $pac . "\n";

        if($ter !== ""){
            $txt .= "Terapia: " . $ter . "\n";
        }

        $txt .= "Fecha: " . $f . "\n"
            . "Hora: " . $hora . " hrs\n"
            . "Lugar: " . $dir . "\n"
            . "Código de verificación: " . $cod . "\n\n"
            . "Te sugerimos llegar 10 minutos antes y presentar este código en recepción.\n"
            . "También puedes consultar tu cita en la sección Mis citas del portal.\n";

        return $txt;
    }

    function html_cita($nom, $pac, $fecha, $hora, $cod, $ter = ""){
        $dir = "APAC · Fresnillo, Zacatecas";
        $f_larga = fecha_es($fecha);
        $f_corta = date("d/m/Y", strtotime($fecha));
        $e = function($v){ return htmlspecialchars($v, ENT_QUOTES, "UTF-8"); };

        $nom = $e($nom);
        $pac = $e($pac);
        $hora = $e($hora);
        $cod = $e($cod);
        $dir = $e($dir);
        $ter = $e($ter);
        $f_larga = $e($f_larga);
        $f_corta = $e($f_corta);

        $logo = file_exists(__DIR__ . "/img/logo.png")
            ? '<img src="cid:apac_logo" alt="APAC" width="185" style="display:block;margin:0 auto 14px auto;max-width:185px;height:auto;border:0;">'
            : '<div style="font-size:26px;font-weight:800;letter-spacing:3px;color:#1f4747;margin-bottom:10px;">APAC</div>';

        $fila = function($et, $val, $ultima = false){
            $borde = $ultima ? 'none' : '1px solid #e6f5ee';
            return '<tr>'
                . '<td style="padding:13px 0;border-bottom:' . $borde . ';font-size:13px;color:#5e8080;width:36%;vertical-align:top;">' . $et . '</td>'
                . '<td style="padding:13px 0;border-bottom:' . $borde . ';font-size:15px;color:#1f4747;font-weight:700;text-align:right;vertical-align:top;">' . $val . '</td>'
                . '</tr>';
        };

        $filas = $fila("Paciente", $pac);
        if($ter !== ""){
            $filas .= $fila("Terapia", '<span style="display:inline-block;background:#e6f5ee;color:#1e8e66;padding:4px 12px;border-radius:999px;font-size:13px;font-weight:700;">' . $ter . '</span>');
        }
        $filas .= $fila("Fecha", $f_larga);
        $filas .= $fila("Lugar", $dir, true);

        return '<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>Confirmación de cita APAC</title>
</head>
<body style="margin:0;padding:0;background-color:#f4faf7;font-family:\'Segoe UI\',Helvetica,Arial,sans-serif;color:#1f4747;">
<table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="background-color:#f4faf7;padding:34px 12px;">
<tr><td align="center">
<table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="max-width:580px;background-color:#ffffff;border-radius:16px;overflow:hidden;border:1px solid #cfe8dd;">

<tr>
<td style="background-color:#1f4747;padding:16px 32px;border-bottom:4px solid #26a97b;">
<table role="presentation" width="100%" cellpadding="0" cellspacing="0">
<tr>
<td style="font-size:12px;font-weight:700;letter-spacing:1.8px;text-transform:uppercase;color:#e6f5ee;">Confirmación de cita</td>
<td align="right" style="font-size:12px;color:#9bc4b8;">Fresnillo, Zac.</td>
</tr>
</table>
</td>
</tr>

<tr>
<td style="padding:34px 32px 18px 32px;text-align:center;background-color:#ffffff;">
' . $logo . '
<div style="display:inline-block;background-color:#e6f5ee;color:#1e8e66;border:1px solid #b9d9cb;border-radius:999px;padding:5px 14px;font-size:11px;font-weight:700;letter-spacing:1.4px;text-transform:uppercase;margin-bottom:14px;">Cita confirmada</div>
<div style="font-size:24px;font-weight:800;color:#1f4747;line-height:1.25;letter-spacing:-0.3px;">Tu cita quedó registrada</div>
<div style="font-size:15px;color:#4b6e6e;margin-top:10px;line-height:1.6;">Hola <strong style="color:#1f4747;">' . $nom . '</strong>, hemos reservado tu horario en APAC. Guarda este correo con los datos de tu visita.</div>
</td>
</tr>

<tr>
<td style="padding:8px 32px 16px 32px;">
<table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="background-color:#f4faf7;border:1px solid #cfe8dd;border-radius:12px;">
<tr>
<td width="50%" style="padding:18px 16px;text-align:center;border-right:1px solid #cfe8dd;">
<div style="font-size:11px;font-weight:700;letter-spacing:1.2px;text-transform:uppercase;color:#5e8080;">Fecha</div>
<div style="font-size:19px;font-weight:800;color:#1f4747;margin-top:4px;">' . $f_corta . '</div>
</td>
<td width="50%" style="padding:18px 16px;text-align:center;">
<div style="font-size:11px;font-weight:700;letter-spacing:1.2px;text-transform:uppercase;color:#5e8080;">Horario</div>
<div style="font-size:19px;font-weight:800;color:#26a97b;margin-top:4px;">' . $hora . ' hrs</div>
</td>
</tr>
</table>
</td>
</tr>

<tr>
<td style="padding:6px 32px 12px 32px;">
<table role="presentation" width="100%" cellpadding="0" cellspacing="0">' . $filas . '</table>
</td>
</tr>

<tr>
<td style="padding:14px 32px 18px 32px;">
<table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="background-color:#e6f5ee;border:2px dashed #26a97b;border-radius:12px;">
<tr>
<td style="padding:20px 18px;text-align:center;">
<div style="font-size:11px;font-weight:700;color:#4b6e6e;letter-spacing:1.5px;text-transform:uppercase;">Código de verificación</div>
<div style="font-size:30px;font-weight:800;color:#1f4747;letter-spacing:5px;margin:8px 0 6px 0;font-family:Consolas,\'Courier New\',monospace;">' . $cod . '</div>
<div style="font-size:13px;color:#4b6e6e;">Presenta este código en recepción al llegar a tu cita.</div>
</td>
</tr>
</table>
</td>
</tr>

<tr>
<td style="padding:4px 32px 28px 32px;">
<table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="background-color:#f9fdfb;border:1px solid #d7ece3;border-left:4px solid #26a97b;border-radius:8px;">
<tr>
<td style="padding:16px 18px;font-size:13.5px;color:#4b6e6e;line-height:1.65;">
<div style="font-size:13px;font-weight:700;color:#1f4747;margin-bottom:6px;">Recomendaciones para tu visita</div>
Te sugerimos llegar 10 minutos antes de tu horario. Si cuentas con notas o estudios médicos previos, tráelos contigo. Puedes revisar esta cita en cualquier momento en la sección <strong style="color:#1f4747;">Mis citas</strong> del portal.
</td>
</tr>
</table>
</td>
</tr>

<tr>
<td style="background-color:#1f4747;border-top:3px solid #26a97b;padding:20px 32px;text-align:center;font-size:12px;color:#cde6db;line-height:1.6;">
<strong style="color:#ffffff;">APAC · Asociación Pro Personas con Parálisis Cerebral</strong><br>
Fresnillo, Zacatecas<br>
<span style="color:#9bc4b8;">Este mensaje fue enviado de forma automática, por favor no respondas a este correo.</span>
</td>
</tr>

</table>
</td></tr>
</table>
</body>
</html>';
    }
?>
