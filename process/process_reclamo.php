<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST');
header('Access-Control-Allow-Headers: Content-Type');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Método no permitido']);
    exit;
}

require_once '../config/database.php';
require_once '../config/mail.php';
require_once '../libs/PHPMailer/Exception.php';
require_once '../libs/PHPMailer/PHPMailer.php';
require_once '../libs/PHPMailer/SMTP.php';

// Datos fijos del establecimiento (Libro de Reclamaciones — Ley 29571 / D.S. 101-2022-PCM)
define('LR_PROVEEDOR', 'INTERNATIONAL COURIER SERVICE S.A.C.');
define('LR_RUC', '20611227982');
define('LR_DIRECCION', 'Mza. A Lote. 10 Urb. Los Productores, Santa Anita - Lima - Lima');
define('LR_EMAIL_INTERNO', 'sugerencias_reclamos@ifast.com.pe');

try {
    // Honeypot anti-bot: campo oculto que un humano nunca completa
    if (!empty(trim($_POST['website'] ?? ''))) {
        echo json_encode(['success' => true, 'message' => 'Registrado correctamente.']);
        exit;
    }

    $tipo = ($_POST['tipo'] ?? '') === 'queja' ? 'queja' : 'reclamo';

    $nombres   = trim($_POST['nombres'] ?? '');
    $tipoDoc   = trim($_POST['tipo_documento'] ?? '');
    $numDoc    = trim($_POST['numero_documento'] ?? '');
    $domicilio = trim($_POST['domicilio'] ?? '');
    $email     = trim($_POST['email'] ?? '');
    $telefono  = trim($_POST['telefono'] ?? '');

    $esMenor          = !empty($_POST['es_menor_edad']);
    $apoderadoNombres = trim($_POST['apoderado_nombres'] ?? '');
    $apoderadoDoc     = trim($_POST['apoderado_documento'] ?? '');

    $referenciaPedido = trim($_POST['referencia_pedido'] ?? '');
    $montoRaw         = trim($_POST['monto_reclamado'] ?? '');
    $monto            = $montoRaw !== '' && is_numeric($montoRaw) ? (float)$montoRaw : null;

    $detalle          = strip_tags(trim($_POST['detalle'] ?? ''));
    $pedidoConsumidor = strip_tags(trim($_POST['pedido_consumidor'] ?? ''));

    $declaracion = !empty($_POST['declaracion']);

    $errors = [];

    if (mb_strlen($nombres) < 3 || mb_strlen($nombres) > 150) {
        $errors[] = 'Ingresa tus nombres y apellidos completos.';
    }
    if (!in_array($tipoDoc, ['DNI', 'CE', 'Pasaporte', 'RUC'], true)) {
        $errors[] = 'Selecciona un tipo de documento válido.';
    }
    if ($numDoc === '' || mb_strlen($numDoc) > 20) {
        $errors[] = 'Ingresa un número de documento válido.';
    }
    if (mb_strlen($domicilio) < 5 || mb_strlen($domicilio) > 255) {
        $errors[] = 'Ingresa tu domicilio.';
    }
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Ingresa un correo electrónico válido.';
    }
    if (mb_strlen($telefono) < 6 || mb_strlen($telefono) > 20) {
        $errors[] = 'Ingresa un teléfono de contacto válido.';
    }
    if ($esMenor && mb_strlen($apoderadoNombres) < 3) {
        $errors[] = 'Ingresa los datos del padre, madre o apoderado.';
    }
    if (mb_strlen($detalle) < 10 || mb_strlen($detalle) > 2000) {
        $errors[] = 'El detalle del reclamo debe tener entre 10 y 2000 caracteres.';
    }
    if (mb_strlen($pedidoConsumidor) < 5 || mb_strlen($pedidoConsumidor) > 1000) {
        $errors[] = 'Indica el pedido concreto: qué solución esperas.';
    }
    if (!$declaracion) {
        $errors[] = 'Debes aceptar la declaración de veracidad para continuar.';
    }

    if (!empty($errors)) {
        echo json_encode(['success' => false, 'message' => implode(' ', $errors)]);
        exit;
    }

    if (!isset($conn) || !$conn instanceof mysqli) {
        throw new Exception('Error de conexión a la base de datos');
    }

    $fechaLimite = sumarDiasHabiles(15)->format('Y-m-d');
    $ip = $_SERVER['REMOTE_ADDR'] ?? null;

    $esMenorInt            = $esMenor ? 1 : 0;
    $apoderadoNombresParam = $esMenor ? $apoderadoNombres : null;
    $apoderadoDocParam     = $esMenor ? $apoderadoDoc : null;
    $referenciaParam       = $referenciaPedido !== '' ? $referenciaPedido : null;

    $sql = "INSERT INTO libro_reclamaciones
            (codigo, tipo, consumidor_nombres, consumidor_tipo_documento, consumidor_numero_documento,
             consumidor_domicilio, consumidor_email, consumidor_telefono, es_menor_edad,
             apoderado_nombres, apoderado_documento, referencia_pedido, monto_reclamado,
             detalle, pedido_consumidor, estado, fecha_limite_respuesta, ip_origen)
            VALUES ('', ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'pendiente', ?, ?)";

    $stmt = $conn->prepare($sql);
    if (!$stmt) {
        throw new Exception('Error preparando la consulta: ' . $conn->error);
    }

    $stmt->bind_param(
        'sssssssisssdssss',
        $tipo,
        $nombres,
        $tipoDoc,
        $numDoc,
        $domicilio,
        $email,
        $telefono,
        $esMenorInt,
        $apoderadoNombresParam,
        $apoderadoDocParam,
        $referenciaParam,
        $monto,
        $detalle,
        $pedidoConsumidor,
        $fechaLimite,
        $ip
    );

    if (!$stmt->execute()) {
        throw new Exception('Error al guardar el reclamo: ' . $stmt->error);
    }

    $id = $conn->insert_id;
    $stmt->close();

    // Código correlativo definitivo, formado con el id autoincremental (único y no reutilizable)
    $codigo = 'IFAST-' . date('Y') . '-' . str_pad((string)$id, 6, '0', STR_PAD_LEFT);

    $upd = $conn->prepare("UPDATE libro_reclamaciones SET codigo = ? WHERE id = ?");
    $upd->bind_param('si', $codigo, $id);
    $upd->execute();
    $upd->close();

    $fechaRegistro = date('d/m/Y - H:i');
    $tipoLabel = $tipo === 'queja' ? 'Queja' : 'Reclamo';

    enviarCorreoConsumidor($email, $nombres, $codigo, $tipoLabel, $fechaRegistro, $fechaLimite, $detalle, $pedidoConsumidor);
    enviarCorreoInterno($codigo, $tipoLabel, $nombres, $email, $telefono, $referenciaParam, $monto, $detalle, $pedidoConsumidor);

    $response = [
        'success' => true,
        'message' => 'Tu ' . mb_strtolower($tipoLabel) . ' ha sido registrado correctamente.',
        'data' => [
            'codigo'          => $codigo,
            'tipo'            => $tipoLabel,
            'fecha_registro'  => $fechaRegistro,
            'fecha_limite'    => date('d/m/Y', strtotime($fechaLimite)),
            'nombres'         => $nombres,
            'email'           => $email,
            'referencia'      => $referenciaParam,
        ],
    ];
} catch (Exception $e) {
    error_log('Error in process_reclamo.php: ' . $e->getMessage());
    http_response_code(500);
    $response = [
        'success' => false,
        'message' => 'Error interno del servidor. Por favor intenta más tarde o escríbenos a ' . LR_EMAIL_INTERNO . '.',
    ];
}

if (isset($conn)) {
    $conn->close();
}

echo json_encode($response);
exit;

/**
 * Suma días hábiles (lunes a viernes) a la fecha actual. No descuenta feriados.
 */
function sumarDiasHabiles(int $dias): DateTime {
    $fecha = new DateTime('now');
    $agregados = 0;
    while ($agregados < $dias) {
        $fecha->modify('+1 day');
        if ((int)$fecha->format('N') < 6) { // 1 (lunes) a 5 (viernes)
            $agregados++;
        }
    }
    return $fecha;
}

/**
 * Envía al consumidor la constancia de su reclamo (obligación del D.S. 101-2022-PCM).
 */
function enviarCorreoConsumidor(
    string $email,
    string $nombres,
    string $codigo,
    string $tipoLabel,
    string $fechaRegistro,
    string $fechaLimite,
    string $detalle,
    string $pedidoConsumidor
): void {
    $asunto = 'Constancia de tu ' . mb_strtolower($tipoLabel) . ' ' . $codigo . ' - IFAST Shipping';

    $cuerpo = "Hola {$nombres},\n\n"
        . "Hemos registrado tu {$tipoLabel} en el Libro de Reclamaciones de " . LR_PROVEEDOR . ".\n\n"
        . "Código de registro: {$codigo}\n"
        . "Fecha de registro: {$fechaRegistro}\n"
        . "Plazo máximo de respuesta: " . date('d/m/Y', strtotime($fechaLimite)) . "\n\n"
        . "Detalle registrado:\n{$detalle}\n\n"
        . "Pedido del consumidor:\n{$pedidoConsumidor}\n\n"
        . "Te responderemos al correo o teléfono que registraste dentro del plazo legal establecido.\n\n"
        . "Datos del establecimiento:\n"
        . LR_PROVEEDOR . " - RUC " . LR_RUC . "\n"
        . LR_DIRECCION . "\n";

    enviarCorreo($email, $asunto, $cuerpo);
}

/**
 * Notifica internamente al área de reclamos que hay un nuevo registro que atender.
 */
function enviarCorreoInterno(
    string $codigo,
    string $tipoLabel,
    string $nombres,
    string $email,
    string $telefono,
    ?string $referencia,
    ?float $monto,
    string $detalle,
    string $pedidoConsumidor
): void {
    $asunto = "Nuevo {$tipoLabel} registrado: {$codigo}";

    $cuerpo = "Se registró un nuevo {$tipoLabel} en el Libro de Reclamaciones.\n\n"
        . "Código: {$codigo}\n"
        . "Consumidor: {$nombres}\n"
        . "Correo: {$email}\n"
        . "Teléfono: {$telefono}\n"
        . "Referencia (guía/orden): " . ($referencia ?: '-') . "\n"
        . "Monto reclamado: " . ($monto !== null ? 'S/ ' . number_format($monto, 2) : '-') . "\n\n"
        . "Detalle:\n{$detalle}\n\n"
        . "Pedido del consumidor:\n{$pedidoConsumidor}\n\n"
        . "Plazo máximo de respuesta: 15 días hábiles desde la fecha de registro.\n";

    enviarCorreo(LR_EMAIL_INTERNO, $asunto, $cuerpo);
}

function enviarCorreo(string $para, string $asunto, string $cuerpo): void {
    $mail = new \PHPMailer\PHPMailer\PHPMailer(true);

    try {
        $mail->isSMTP();
        $mail->Host       = MAIL_SMTP_HOST;
        $mail->SMTPAuth   = true;
        $mail->Username   = MAIL_SMTP_USER;
        $mail->Password   = MAIL_SMTP_PASS;
        $mail->SMTPSecure = MAIL_SMTP_SECURE;
        $mail->Port       = MAIL_SMTP_PORT;
        $mail->CharSet    = 'UTF-8';

        $mail->setFrom(MAIL_FROM_EMAIL, MAIL_FROM_NAME);
        $mail->addAddress($para);
        $mail->addReplyTo(MAIL_FROM_EMAIL, MAIL_FROM_NAME);

        $mail->isHTML(false);
        $mail->Subject = $asunto;
        $mail->Body    = $cuerpo;

        $mail->send();
    } catch (\PHPMailer\PHPMailer\Exception $e) {
        // Si falla el envío, el registro ya quedó guardado en BD (lo esencial legalmente).
        error_log('Error enviando correo a ' . $para . ': ' . $mail->ErrorInfo);
    }
}
