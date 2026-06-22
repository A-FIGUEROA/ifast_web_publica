<?php
// postular.php - Página pública de postulación (no requiere login)
error_reporting(E_ALL);
ini_set('display_errors', 0);
ini_set('log_errors', 1);

$errores = [];
$exito   = false;

// postular.php vive en public_html/, el proyecto en public_html/ifast_web/
define('IFAST_ROOT', __DIR__ . '/ifast_web');
require_once IFAST_ROOT . '/config/database.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $correo    = trim($_POST['correo']    ?? '');
        $dni       = trim($_POST['dni']       ?? '');
        $nombres   = trim($_POST['nombres']   ?? '');
        $apellidos = trim($_POST['apellidos'] ?? '');
        $celular   = trim($_POST['celular']   ?? '');

        // Validaciones
        if (empty($correo) || !filter_var($correo, FILTER_VALIDATE_EMAIL)) {
            $errores[] = 'Ingresa un correo electrónico válido.';
        }
        if (empty($dni) || !ctype_digit($dni) || strlen($dni) !== 8) {
            $errores[] = 'El DNI debe tener 8 dígitos numéricos.';
        }
        if (empty($nombres)) {
            $errores[] = 'Los nombres son obligatorios.';
        }
        if (empty($apellidos)) {
            $errores[] = 'Los apellidos son obligatorios.';
        }
        if (empty($celular) || !ctype_digit($celular)) {
            $errores[] = 'Ingresa un número de celular válido.';
        }

        // Validar archivo CV
        $cv_archivo     = '';
        $cv_nombre_orig = '';
        $cv_tipo        = '';

        if (!isset($_FILES['cv']) || $_FILES['cv']['error'] === UPLOAD_ERR_NO_FILE) {
            $errores[] = 'Debes adjuntar tu CV.';
        } elseif ($_FILES['cv']['error'] !== UPLOAD_ERR_OK) {
            $codigos = [
                UPLOAD_ERR_INI_SIZE   => 'El archivo supera el límite permitido por el servidor.',
                UPLOAD_ERR_FORM_SIZE  => 'El archivo supera el límite del formulario.',
                UPLOAD_ERR_PARTIAL    => 'El archivo se subió de forma incompleta.',
                UPLOAD_ERR_NO_TMP_DIR => 'Error interno del servidor (tmp).',
                UPLOAD_ERR_CANT_WRITE => 'Error al escribir el archivo en el servidor.',
            ];
            $errores[] = $codigos[$_FILES['cv']['error']] ?? 'Error al subir el archivo. Intenta nuevamente.';
        } else {
            $extension        = strtolower(pathinfo($_FILES['cv']['name'], PATHINFO_EXTENSION));
            $tipos_permitidos = ['pdf', 'doc', 'docx'];
            if (!in_array($extension, $tipos_permitidos)) {
                $errores[] = 'El CV debe estar en formato PDF, DOC o DOCX.';
            } elseif ($_FILES['cv']['size'] > 10 * 1024 * 1024) {
                $errores[] = 'El CV no debe superar los 10 MB.';
            } else {
                $cv_nombre_orig = $_FILES['cv']['name'];
                $cv_tipo        = $extension;
                $cv_archivo     = uniqid('cv_') . '_' . time() . '.' . $extension;
            }
        }

        if (empty($errores)) {
            // Crear directorio si no existe
            $uploads_dir = IFAST_ROOT . '/uploads/postulantes/';
            if (!is_dir($uploads_dir)) {
                if (!mkdir($uploads_dir, 0755, true)) {
                    throw new RuntimeException('No se pudo crear el directorio de uploads.');
                }
            }

            $database = new Database();
            $conn     = $database->getConnection();

            // Verificar DNI duplicado
            $stmt = $conn->prepare("SELECT id FROM postulantes WHERE dni = :dni LIMIT 1");
            $stmt->bindParam(':dni', $dni);
            $stmt->execute();
            if ($stmt->fetch()) {
                $errores[] = 'Ya existe una postulación registrada con ese DNI.';
            } else {
                $destino = $uploads_dir . $cv_archivo;
                if (move_uploaded_file($_FILES['cv']['tmp_name'], $destino)) {
                    $stmt = $conn->prepare("
                        INSERT INTO postulantes
                            (correo, dni, nombres, apellidos, celular, cv_archivo, cv_nombre_orig, cv_tipo)
                        VALUES
                            (:correo, :dni, :nombres, :apellidos, :celular, :cv_archivo, :cv_nombre_orig, :cv_tipo)
                    ");
                    $stmt->bindParam(':correo',         $correo);
                    $stmt->bindParam(':dni',            $dni);
                    $stmt->bindParam(':nombres',        $nombres);
                    $stmt->bindParam(':apellidos',      $apellidos);
                    $stmt->bindParam(':celular',        $celular);
                    $stmt->bindParam(':cv_archivo',     $cv_archivo);
                    $stmt->bindParam(':cv_nombre_orig', $cv_nombre_orig);
                    $stmt->bindParam(':cv_tipo',        $cv_tipo);
                    $stmt->execute();
                    $exito = true;
                } else {
                    $errores[] = 'No se pudo guardar el archivo en el servidor. Verifica los permisos del directorio uploads/postulantes/.';
                }
            }
        }

    } catch (PDOException $e) {
        error_log('[postular.php] PDOException: ' . $e->getMessage());
        $errores[] = 'Error de base de datos. Por favor intenta nuevamente en unos minutos.';
    } catch (Throwable $e) {
        error_log('[postular.php] Error inesperado: ' . $e->getMessage() . ' en ' . $e->getFile() . ':' . $e->getLine());
        $errores[] = 'Ocurrió un error inesperado. Por favor intenta nuevamente.';
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Postula con Nosotros - IFAST</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #00296B 0%, #00509D 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 30px 15px;
        }

        .card {
            background: white;
            border-radius: 20px;
            padding: 40px;
            width: 100%;
            max-width: 560px;
            box-shadow: 0 20px 60px rgba(0,0,0,0.3);
        }

        .logo-area {
            text-align: center;
            margin-bottom: 30px;
        }

        .logo-area h1 {
            font-size: 2rem;
            color: #00296B;
            font-weight: 800;
            letter-spacing: -1px;
        }

        .logo-area p {
            color: #666;
            margin-top: 6px;
            font-size: 1rem;
        }

        .divider {
            height: 3px;
            background: linear-gradient(90deg, #00296B, #FDC500);
            border-radius: 2px;
            margin-bottom: 30px;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-group label {
            display: block;
            font-weight: 600;
            color: #2c3e50;
            margin-bottom: 7px;
            font-size: 0.9rem;
        }

        .form-group label span {
            color: #e74c3c;
        }

        .form-control {
            width: 100%;
            padding: 12px 15px;
            border: 2px solid #e0e6ed;
            border-radius: 10px;
            font-size: 0.95rem;
            transition: border-color 0.3s;
            font-family: inherit;
        }

        .form-control:focus {
            outline: none;
            border-color: #00509D;
            box-shadow: 0 0 0 3px rgba(0,80,157,0.1);
        }

        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 15px;
        }

        .file-zone {
            border: 2px dashed #c0cfe0;
            border-radius: 10px;
            padding: 25px;
            text-align: center;
            cursor: pointer;
            transition: all 0.3s;
            background: #f8fbff;
            position: relative;
        }

        .file-zone:hover, .file-zone.drag-over {
            border-color: #00509D;
            background: #eef5ff;
        }

        .file-zone input[type="file"] {
            position: absolute;
            inset: 0;
            opacity: 0;
            cursor: pointer;
        }

        .file-zone .icon { font-size: 2rem; margin-bottom: 8px; }

        .file-zone p {
            color: #666;
            font-size: 0.9rem;
            margin: 0;
        }

        .file-zone .file-name {
            margin-top: 8px;
            font-weight: 600;
            color: #00509D;
            font-size: 0.85rem;
            word-break: break-all;
        }

        .btn-submit {
            width: 100%;
            padding: 15px;
            background: linear-gradient(135deg, #00296B, #00509D);
            color: white;
            border: none;
            border-radius: 10px;
            font-size: 1.05rem;
            font-weight: 700;
            cursor: pointer;
            transition: all 0.3s;
            margin-top: 10px;
        }

        .btn-submit:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(0,41,107,0.4);
        }

        .btn-submit:disabled {
            opacity: 0.6;
            cursor: not-allowed;
            transform: none;
        }

        .alert-error {
            background: #fdf2f2;
            border-left: 4px solid #e74c3c;
            color: #c0392b;
            padding: 14px 16px;
            border-radius: 8px;
            margin-bottom: 20px;
            font-size: 0.9rem;
        }

        .alert-error ul { padding-left: 18px; }
        .alert-error li { margin-top: 4px; }

        /* MODAL ÉXITO */
        .modal-overlay {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(0,0,0,0.6);
            z-index: 999;
            align-items: center;
            justify-content: center;
        }

        .modal-overlay.active { display: flex; }

        .modal-box {
            background: white;
            border-radius: 20px;
            padding: 50px 40px;
            text-align: center;
            max-width: 440px;
            width: 90%;
            animation: popIn 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        }

        @keyframes popIn {
            from { transform: scale(0.7); opacity: 0; }
            to   { transform: scale(1);   opacity: 1; }
        }

        .modal-box .check-circle {
            width: 80px;
            height: 80px;
            background: linear-gradient(135deg, #00296B, #00509D);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 20px;
            font-size: 2.2rem;
        }

        .modal-box h2 {
            color: #00296B;
            font-size: 1.6rem;
            margin-bottom: 12px;
        }

        .modal-box p {
            color: #666;
            font-size: 1rem;
            line-height: 1.6;
        }

        .modal-box .btn-ok {
            margin-top: 25px;
            padding: 12px 35px;
            background: linear-gradient(135deg, #00296B, #00509D);
            color: white;
            border: none;
            border-radius: 10px;
            font-size: 1rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s;
        }

        .modal-box .btn-ok:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0,41,107,0.3);
        }

        .spinner {
            display: inline-block;
            width: 18px;
            height: 18px;
            border: 3px solid rgba(255,255,255,0.3);
            border-radius: 50%;
            border-top-color: white;
            animation: spin 0.6s linear infinite;
            vertical-align: middle;
            margin-right: 6px;
        }

        @keyframes spin { to { transform: rotate(360deg); } }

        @media (max-width: 480px) {
            .form-row { grid-template-columns: 1fr; }
            .card { padding: 25px 20px; }
        }
    </style>
</head>
<body>

<div class="card">
    <div class="logo-area">
        <h1>IFAST</h1>
        <p>¿Quieres trabajar con nosotros? Postula aquí.</p>
    </div>
    <div class="divider"></div>

    <?php if (!empty($errores)): ?>
    <div class="alert-error">
        <ul>
            <?php foreach ($errores as $e): ?>
                <li><?php echo htmlspecialchars($e); ?></li>
            <?php endforeach; ?>
        </ul>
    </div>
    <?php endif; ?>

    <form method="POST" enctype="multipart/form-data" id="formPostular">
        <div class="form-row">
            <div class="form-group">
                <label>Nombres <span>*</span></label>
                <input type="text" name="nombres" class="form-control"
                       placeholder="Juan Carlos"
                       value="<?php echo htmlspecialchars($_POST['nombres'] ?? ''); ?>" required>
            </div>
            <div class="form-group">
                <label>Apellidos <span>*</span></label>
                <input type="text" name="apellidos" class="form-control"
                       placeholder="Pérez García"
                       value="<?php echo htmlspecialchars($_POST['apellidos'] ?? ''); ?>" required>
            </div>
        </div>

        <div class="form-row">
            <div class="form-group">
                <label>DNI <span>*</span></label>
                <input type="text" name="dni" class="form-control"
                       placeholder="12345678" maxlength="8"
                       value="<?php echo htmlspecialchars($_POST['dni'] ?? ''); ?>" required>
            </div>
            <div class="form-group">
                <label>Celular <span>*</span></label>
                <input type="text" name="celular" class="form-control"
                       placeholder="987654321" maxlength="15"
                       value="<?php echo htmlspecialchars($_POST['celular'] ?? ''); ?>" required>
            </div>
        </div>

        <div class="form-group">
            <label>Correo electrónico <span>*</span></label>
            <input type="email" name="correo" class="form-control"
                   placeholder="tucorreo@ejemplo.com"
                   value="<?php echo htmlspecialchars($_POST['correo'] ?? ''); ?>" required>
        </div>

        <div class="form-group">
            <label>CV <span>*</span> <small style="color:#888;font-weight:400;">(PDF, DOC o DOCX — máx. 10 MB)</small></label>
            <div class="file-zone" id="fileZone">
                <input type="file" name="cv" id="cvInput" accept=".pdf,.doc,.docx" required>
                <div class="icon">📄</div>
                <p>Haz clic o arrastra tu CV aquí</p>
                <div class="file-name" id="fileName"></div>
            </div>
        </div>

        <button type="submit" class="btn-submit" id="btnEnviar">
            Enviar Postulación
        </button>
    </form>
</div>

<!-- MODAL ÉXITO -->
<div class="modal-overlay <?php echo $exito ? 'active' : ''; ?>" id="modalExito">
    <div class="modal-box">
        <div class="check-circle">✓</div>
        <h2>¡Registro exitoso!</h2>
        <p>Gracias por tu interés en formar parte de nuestro equipo.<br>
           En las próximas horas nos estaremos comunicando contigo.</p>
        <button class="btn-ok" onclick="cerrarModal()">Aceptar</button>
    </div>
</div>

<script>
    // Preview nombre de archivo
    document.getElementById('cvInput').addEventListener('change', function() {
        const name = this.files[0] ? this.files[0].name : '';
        document.getElementById('fileName').textContent = name;
    });

    // Drag & drop visual
    const zone = document.getElementById('fileZone');
    zone.addEventListener('dragover', e => { e.preventDefault(); zone.classList.add('drag-over'); });
    zone.addEventListener('dragleave', () => zone.classList.remove('drag-over'));
    zone.addEventListener('drop', e => {
        e.preventDefault();
        zone.classList.remove('drag-over');
        const file = e.dataTransfer.files[0];
        if (file) {
            document.getElementById('cvInput').files = e.dataTransfer.files;
            document.getElementById('fileName').textContent = file.name;
        }
    });

    // Spinner al enviar
    document.getElementById('formPostular').addEventListener('submit', function() {
        const btn = document.getElementById('btnEnviar');
        btn.disabled = true;
        btn.innerHTML = '<span class="spinner"></span> Enviando...';
    });

    function cerrarModal() {
        document.getElementById('modalExito').classList.remove('active');
        document.getElementById('formPostular').reset();
        document.getElementById('fileName').textContent = '';
    }
</script>
</body>
</html>



