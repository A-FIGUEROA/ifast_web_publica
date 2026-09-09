<?php
require_once __DIR__ . '/config/app.php';
?>

<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Términos y Condiciones - IFAST Shipping</title>
  <meta name="description" content="Términos y Condiciones del Servicio de INTERNATIONAL COURIER SERVICE S.A.C. (IFAST Shipping).">
  <link rel="stylesheet" href="css/styles.min.css" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" />
  <link rel="icon" href="img/favicon.ico" type="image/x-icon">
</head>
<body>

<?php include 'includes/global_bg.php'; ?>
<?php include 'includes/header.php'; ?>
<?php include 'includes/faq_content.php'; ?>

<style>
  .tc-page{ font-family:'Segoe UI',Tahoma,Geneva,Verdana,sans-serif; }
  .tc-page *{box-sizing:border-box;}

  .tc-hero{ max-width:1180px; margin:0 auto; padding:9rem 1.5rem 1.6rem; position:relative; z-index:1; }
  .tc-eyebrow{ font-size:.72rem; letter-spacing:.14em; text-transform:uppercase; color:var(--secondary-color); font-weight:700; margin:0 0 .6rem; }
  .tc-hero h1{ margin:0 0 .6rem; font-size:clamp(1.6rem,3vw,2.15rem); font-weight:800; color:var(--light-color); text-wrap:balance; }
  .tc-hero .empresa{ margin:0 0 .3rem; color:#dfe4ea; font-size:1rem; font-weight:600; }
  .tc-hero .fecha{ margin:0; color:#8fa0b3; font-size:.85rem; }

  .tc-layout{ max-width:1180px; margin:1.6rem auto 4rem; padding:0 1.5rem; display:grid; grid-template-columns:260px 1fr; gap:1.6rem; align-items:start; position:relative; z-index:1; }

  .tc-toc{ position:sticky; top:100px; background:#ffffff; border:1px solid #e2e5ea; border-radius:12px; padding:.9rem; box-shadow:0 10px 30px rgba(0,0,0,.18); }
  .tc-toc p{ margin:0 0 .5rem; font-size:.7rem; text-transform:uppercase; letter-spacing:.08em; color:#7a8794; font-weight:700; padding:0 .4rem; }
  .tc-toc ol{ list-style:none; margin:0; padding:0; counter-reset:tc-toc-counter; display:flex; flex-direction:column; gap:.15rem; }
  .tc-toc li{ counter-increment:tc-toc-counter; }
  .tc-toc a{
    display:flex; gap:.5rem; align-items:baseline; text-decoration:none; color:#51606f;
    font-size:.82rem; padding:.4rem .4rem; border-radius:6px; line-height:1.35;
  }
  .tc-toc a::before{ content: counter(tc-toc-counter) "."; color:#a56f00; font-weight:700; flex:none; }
  .tc-toc a:hover{ background:#f5f6f8; color:#16202b; }

  .tc-doc{ background:#ffffff; border:1px solid #e2e5ea; border-radius:14px; padding:.5rem 1.8rem 1.8rem; box-shadow:0 10px 30px rgba(0,0,0,.18); }
  .tc-section{ padding-top:1.8rem; border-top:1px solid #eceef1; scroll-margin-top:110px; }
  .tc-section:first-child{ border-top:none; }
  .tc-section h2{ margin:0 0 .8rem; font-size:1.12rem; font-weight:700; color:#16202b; }
  .tc-section h3{ margin:1.1rem 0 .4rem; font-size:.94rem; font-weight:700; color:#a56f00; }
  .tc-section p{ margin:0 0 .8rem; color:#51606f; line-height:1.7; font-size:.92rem; }
  .tc-section p:last-child{ margin-bottom:0; }
  .tc-section ol,.tc-section ul{ margin:0 0 .8rem; padding-left:1.3rem; color:#51606f; line-height:1.7; font-size:.92rem; }
  .tc-section li{ margin-bottom:.3rem; }

  .tc-closing{ margin-top:2rem; padding-top:1.5rem; border-top:1px solid #eceef1; text-align:center; }
  .tc-closing strong{ display:block; color:#16202b; font-size:1rem; }
  .tc-closing span{ display:block; color:#7a8794; font-size:.85rem; margin-top:.2rem; }

  @media (max-width:900px){
    .tc-layout{ grid-template-columns:1fr; }
    .tc-toc{ position:static; }
    .tc-doc{ padding:.5rem 1.1rem 1.4rem; }
  }
</style>

<main class="tc-page">

  <section class="tc-hero">
    <p class="tc-eyebrow">Condiciones comerciales del servicio</p>
    <h1>Términos y Condiciones del Servicio</h1>
    <p class="empresa">INTERNATIONAL COURIER SERVICE S.A.C. — Nombre comercial: iFast Shipping</p>
    <p class="fecha">Última actualización: 01 de enero de 2026</p>
  </section>

  <div class="tc-layout">
    <nav class="tc-toc" aria-label="Índice de contenidos">
      <p>Contenido</p>
      <ol>
        <li><a href="#tc-1">Identificación de la empresa</a></li>
        <li><a href="#tc-2">Objeto del servicio</a></li>
        <li><a href="#tc-3">Aceptación de los términos</a></li>
        <li><a href="#tc-4">Plazos y condiciones del servicio</a></li>
        <li><a href="#tc-5">Servicio de compra por encargo</a></li>
        <li><a href="#tc-6">Compras a pedido y formas de pago</a></li>
        <li><a href="#tc-7">Formas y validación de los pagos</a></li>
        <li><a href="#tc-8">Libro de Reclamaciones y atención de reclamos</a></li>
        <li><a href="#tc-9">Pérdida de productos y reembolsos</a></li>
        <li><a href="#tc-10">Obligaciones del cliente</a></li>
        <li><a href="#tc-11">Responsabilidad sobre la información declarada</a></li>
        <li><a href="#tc-12">Disposiciones finales</a></li>
      </ol>
    </nav>

    <article class="tc-doc">

      <section class="tc-section" id="tc-1">
        <h2>1. Identificación de la empresa</h2>
        <p>Los presentes Términos y Condiciones regulan la prestación de los servicios ofrecidos por INTERNATIONAL COURIER SERVICE S.A.C., con nombre comercial iFast Shipping, en adelante, "iFast Shipping" o "la Empresa".</p>
        <p>El uso y/o contratación de cualquiera de los servicios ofrecidos por iFast Shipping implica la aceptación de los presentes Términos y Condiciones por parte del cliente.</p>
      </section>

      <section class="tc-section" id="tc-2">
        <h2>2. Objeto del servicio</h2>
        <p>iFast Shipping brinda servicios relacionados con la recepción, transporte, gestión de importación y entrega de productos provenientes del extranjero, de acuerdo con las condiciones, tarifas y modalidades comunicadas al cliente.</p>
        <p>Asimismo, la Empresa podrá ofrecer el servicio de compra por encargo, mediante el cual el cliente solicita a iFast Shipping la adquisición de determinados productos a proveedores del extranjero.</p>
      </section>

      <section class="tc-section" id="tc-3">
        <h2>3. Aceptación de los Términos y Condiciones</h2>
        <p>Al contratar o utilizar cualquiera de los servicios de iFast Shipping, el cliente declara haber leído, comprendido y aceptado los presentes Términos y Condiciones.</p>
        <p>La aceptación comprende también las condiciones específicas comunicadas para cada servicio, incluyendo tarifas, plazos, modalidades de pago y restricciones aplicables.</p>
      </section>

      <section class="tc-section" id="tc-4">
        <h2>4. Plazos y condiciones del servicio</h2>

        <h3>4.1. Plazo operativo estándar</h3>
        <p>Las importaciones tienen un tiempo operativo habitual de 4 a 7 días hábiles, contados a partir de la fecha de embarque desde Miami.</p>
        <p>Este plazo es referencial y puede variar debido a circunstancias operativas, logísticas, aduaneras o de transporte.</p>

        <h3>4.2. Demoras y circunstancias externas</h3>
        <p>En caso de presentarse demoras ocasionadas por retrasos o cancelaciones de vuelos, revisiones aduaneras, inspecciones, congestión logística, restricciones de transporte u otras circunstancias ajenas al control directo de la Empresa, iFast Shipping comunicará oportunamente dicha situación al cliente.</p>
        <p>Los plazos indicados no constituyen una garantía de entrega cuando la demora sea ocasionada por circunstancias externas a la gestión de la Empresa.</p>

        <h3>4.3. Envíos a provincia</h3>
        <p>Para los envíos con destino a provincia, el plazo máximo de despacho será de 24 horas, contadas desde el momento en que la liquidación correspondiente haya sido enviada al cliente y se hayan cumplido las condiciones necesarias para efectuar el despacho.</p>

        <h3>4.4. Solicitudes de embarque</h3>
        <p>Las solicitudes de embarque podrán ser recibidas las 24 horas del día mediante el correo electrónico habilitado por iFast Shipping.</p>
        <p>La recepción de una solicitud no implica necesariamente su procesamiento inmediato, ya que las solicitudes serán gestionadas de acuerdo con el horario operativo y las condiciones del servicio.</p>

        <h3>4.5. Servicio de compras</h3>
        <p>El servicio de compras se gestiona exclusivamente dentro del horario de atención de la Empresa:</p>
        <ul>
          <li>Lunes a viernes: de 9:00 a. m. a 6:00 p. m.</li>
        </ul>
        <p>Las solicitudes recibidas fuera de dicho horario serán procesadas dentro del siguiente horario operativo disponible.</p>
      </section>

      <section class="tc-section" id="tc-5">
        <h2>5. Servicio de compra por encargo</h2>

        <h3>5.1. Condiciones del servicio</h3>
        <p>iFast Shipping podrá realizar compras por encargo a solicitud del cliente.</p>
        <p>La Empresa no cobra comisión por realizar la compra por el cliente, por lo que su responsabilidad se limita a gestionar la adquisición conforme a la información proporcionada y a realizar el envío del producto hacia el almacén correspondiente.</p>

        <h3>5.2. Responsabilidad del proveedor</h3>
        <p>El cliente reconoce y acepta que iFast Shipping no controla el proceso de fabricación, preparación, embalaje o despacho realizado por el proveedor.</p>
        <p>Por lo tanto, la Empresa no será responsable por productos que el proveedor envíe incompletos, defectuosos, diferentes a los solicitados o dañados antes o durante su entrega al almacén de Miami, sin perjuicio de las gestiones que puedan realizarse frente al proveedor cuando corresponda.</p>
      </section>

      <section class="tc-section" id="tc-6">
        <h2>6. Compras a pedido y formas de pago</h2>

        <h3>6.1. Pago inicial</h3>
        <p>Para las compras realizadas a pedido, el cliente deberá efectuar un pago inicial equivalente al 50 % del valor del producto para que iFast Shipping pueda proceder con la orden.</p>

        <h3>6.2. Pago del saldo</h3>
        <p>El 50 % restante deberá ser cancelado una vez que el producto haya llegado al país y se encuentre disponible para continuar con el proceso correspondiente.</p>

        <h3>6.3. Pago del servicio de importación</h3>
        <p>El pago correspondiente al servicio de importación se realizará una vez que el producto haya llegado al país.</p>
        <p>La tarifa establecida es:</p>
        <ul>
          <li>US$ 10.00 por kilogramo, correspondiente al servicio de envío.</li>
          <li>US$ 5.00, correspondiente al servicio de desaduanaje.</li>
        </ul>
        <p>Las tarifas podrán estar sujetas a modificación previa comunicación al cliente cuando corresponda.</p>
      </section>

      <section class="tc-section" id="tc-7">
        <h2>7. Formas y validación de los pagos</h2>
        <p>Todos los pagos relacionados con los servicios de iFast Shipping deberán realizarse exclusivamente a las cuentas bancarias oficiales de INTERNATIONAL COURIER SERVICE S.A.C.</p>
        <p>El comprobante de pago deberá identificar como beneficiario a INTERNATIONAL COURIER SERVICE S.A.C.</p>
        <p>Queda expresamente prohibido realizar pagos a cuentas personales de trabajadores, representantes, intermediarios o terceros que no hayan sido formalmente autorizados por la Empresa.</p>
        <p>iFast Shipping no asumirá responsabilidad por pagos efectuados a cuentas que no pertenezcan oficialmente a INTERNATIONAL COURIER SERVICE S.A.C.</p>
      </section>

      <section class="tc-section" id="tc-8">
        <h2>8. Libro de Reclamaciones y atención de reclamos</h2>

        <h3>8.1. Libro de Reclamaciones</h3>
        <p>En cumplimiento de la normativa vigente aplicable, iFast Shipping pone a disposición de sus clientes el <a href="<?= APP_BASE ?>/libro-reclamaciones.php" style="color:#a56f00;font-weight:600;">Libro de Reclamaciones Virtual</a>, disponible a través de los canales y/o plataforma habilitados por la Empresa.</p>

        <h3>8.2. Atención de reclamos</h3>
        <p>Todo reclamo registrado formalmente será atendido y respondido en un plazo máximo de quince (15) días hábiles, conforme a la normativa aplicable.</p>
        <p>La presentación de un reclamo no suspende las obligaciones de pago que correspondan al cliente, salvo que legalmente corresponda lo contrario.</p>
      </section>

      <section class="tc-section" id="tc-9">
        <h2>9. Pérdida de productos y reembolsos</h2>
        <p>En caso de pérdida de un producto y siempre que exista evidencia verificable de su recepción en el almacén de Miami, iFast Shipping podrá efectuar el reembolso correspondiente de acuerdo con las condiciones establecidas en estos Términos y Condiciones.</p>
        <p>El monto del reembolso se calculará considerando únicamente la base imponible consignada en la factura o comprobante de compra presentado por el cliente, sin incluir impuestos, gastos adicionales, comisiones, costos financieros u otros conceptos que no formen parte de dicha base imponible.</p>
        <p>El cliente deberá presentar la documentación que permita acreditar el valor del producto y su recepción en el almacén.</p>
      </section>

      <section class="tc-section" id="tc-10">
        <h2>10. Obligaciones del cliente</h2>
        <p>El cliente se compromete a:</p>
        <ol>
          <li>Proporcionar información correcta, completa y actualizada.</li>
          <li>Declarar correctamente las características y el contenido de los productos enviados.</li>
          <li>Proporcionar comprobantes de compra o documentación cuando sean requeridos.</li>
          <li>Realizar los pagos dentro de los plazos establecidos.</li>
          <li>Verificar que los datos de envío y contacto proporcionados sean correctos.</li>
          <li>No solicitar el transporte o importación de mercancías prohibidas o restringidas por la legislación aplicable.</li>
          <li>Cumplir con los requerimientos de las autoridades aduaneras y demás autoridades competentes cuando corresponda.</li>
        </ol>
      </section>

      <section class="tc-section" id="tc-11">
        <h2>11. Responsabilidad del cliente sobre la información declarada</h2>
        <p>El cliente será responsable de la información proporcionada a iFast Shipping respecto del producto, incluyendo su descripción, cantidad, valor, características, documentación y demás información necesaria para la correcta gestión del servicio.</p>
        <p>Cualquier consecuencia derivada de información falsa, incompleta o incorrecta proporcionada por el cliente será de responsabilidad de este, en la medida permitida por la legislación aplicable.</p>
      </section>

      <section class="tc-section" id="tc-12">
        <h2>12. Disposiciones finales</h2>
        <p>Los presentes Términos y Condiciones forman parte de las condiciones comerciales aplicables a los servicios contratados con iFast Shipping.</p>
        <p>La contratación de los servicios implica la aceptación de las condiciones aquí establecidas, sin perjuicio de los derechos que correspondan al consumidor conforme a la legislación peruana.</p>
        <p>iFast Shipping podrá actualizar estos Términos y Condiciones cuando resulte necesario, comunicando las modificaciones a través de sus canales oficiales.</p>
      </section>

      <div class="tc-closing">
        <strong>INTERNATIONAL COURIER SERVICE S.A.C.</strong>
        <span>Nombre comercial: iFast Shipping</span>
      </div>

    </article>
  </div>

</main>

<?php include 'includes/footer.php'; ?>

<script src="js/main.min.js" defer></script>

</body>
</html>
