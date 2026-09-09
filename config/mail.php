<?php
// config/mail.php — credenciales SMTP para el envío de correos del Libro de Reclamaciones
if (!defined('MAIL_SMTP_HOST')) {
    define('MAIL_SMTP_HOST', 'ifast.com.pe');
    define('MAIL_SMTP_PORT', 465);
    define('MAIL_SMTP_SECURE', 'ssl'); // puerto 465 = SSL/SMTPS
    define('MAIL_SMTP_USER', 'sugerencias_reclamos@ifast.com.pe');
    define('MAIL_SMTP_PASS', 'lHW_AFp%uc{wUtV2');
    define('MAIL_FROM_EMAIL', 'sugerencias_reclamos@ifast.com.pe');
    define('MAIL_FROM_NAME', 'Libro de Reclamaciones - IFAST Shipping');
}
