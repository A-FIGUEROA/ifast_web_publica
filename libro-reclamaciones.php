<?php
require_once __DIR__ . '/config/app.php';
?>

<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Libro de Reclamaciones - IFAST Shipping</title>
  <meta name="description" content="Registra tu reclamo o queja ante INTERNATIONAL COURIER SERVICE S.A.C. (IFAST Shipping).">
  <link rel="stylesheet" href="css/styles.min.css" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" />
  <link rel="icon" href="img/favicon.ico" type="image/x-icon">
</head>
<body>

<?php include 'includes/global_bg.php'; ?>
<?php include 'includes/header.php'; ?>
<?php include 'includes/faq_content.php'; ?>

<style>
  .lr-page{ --lr-ok:#5fd39a; --lr-ok-text:#1f9d63; font-family:'Segoe UI',Tahoma,Geneva,Verdana,sans-serif; }
  .lr-page *{box-sizing:border-box;}

  .lr-hero{ max-width:1180px; margin:0 auto; padding:9rem 1.5rem 1.6rem; position:relative; z-index:1; }
  .lr-eyebrow{ font-size:.72rem; letter-spacing:.14em; text-transform:uppercase; color:var(--secondary-color); font-weight:700; margin:0 0 .6rem; }
  .lr-hero h1{ margin:0 0 .55rem; font-size:clamp(1.6rem,3vw,2.15rem); font-weight:800; color:var(--light-color); text-wrap:balance; }
  .lr-hero p.lede{ margin:0; max-width:62ch; color:#c9d2dc; line-height:1.6; font-size:.98rem; }

  .lr-establecimiento{ max-width:1180px; margin:1.4rem auto 0; padding:0 1.5rem; position:relative; z-index:1; }
  .lr-establecimiento-card{
    background:#ffffff; border:1px solid #e2e5ea; border-radius:12px; box-shadow:0 10px 30px rgba(0,0,0,.18);
    padding:1rem 1.3rem; display:grid; grid-template-columns:repeat(4,1fr); gap:1rem 1.6rem;
  }
  .lr-establecimiento-card .f{display:flex;flex-direction:column;gap:.2rem;}
  .lr-establecimiento-card .k{font-size:.68rem;text-transform:uppercase;letter-spacing:.08em;color:#7a8794;}
  .lr-establecimiento-card .v{font-size:.88rem;color:#16202b;font-weight:600;}

  .lr-layout{ max-width:1180px; margin:1.8rem auto 4rem; padding:0 1.5rem; display:grid; grid-template-columns:270px 1fr; gap:1.6rem; align-items:start; position:relative; z-index:1; }
  .lr-rail{ position:sticky; top:100px; display:flex; flex-direction:column; gap:1rem; }
  .lr-legal-note{
    background:#ffffff; border:1px solid #e2e5ea; border-left:3px solid var(--secondary-color);
    border-radius:8px; padding:.9rem 1rem; font-size:.78rem; line-height:1.55; color:#51606f;
    box-shadow:0 10px 30px rgba(0,0,0,.18);
  }
  .lr-legal-note strong{color:#16202b;}

  .lr-panel{ background:#ffffff; border:1px solid #e2e5ea; border-radius:14px; overflow:hidden; box-shadow:0 10px 30px rgba(0,0,0,.18); }
  .lr-panel + .lr-panel{margin-top:1.1rem;}
  .lr-panel-head{ padding:1rem 1.3rem; border-bottom:1px solid #e2e5ea; display:flex; align-items:baseline; justify-content:space-between; gap:1rem; }
  .lr-panel-head h2{margin:0;font-size:1.02rem;font-weight:700;color:#16202b;}
  .lr-panel-head .n{font-size:.72rem;color:#7a8794;font-weight:600;}
  .lr-panel-body{padding:1.2rem 1.3rem 1.4rem;}

  .lr-tipo-toggle{display:flex;gap:.8rem;}
  .lr-tipo-opt{ flex:1; border:1px solid #e2e5ea; background:#f5f6f8; border-radius:10px; padding:.85rem 1rem; cursor:pointer; }
  .lr-tipo-opt.sel{border-color:var(--secondary-color); box-shadow:inset 0 0 0 1px var(--secondary-color); background:#fff8e1;}
  .lr-tipo-opt .t{font-weight:700;font-size:.92rem;display:flex;align-items:center;gap:.5rem;color:#16202b;}
  .lr-tipo-opt.sel .t{color:#a56f00;}
  .lr-tipo-opt .d{font-size:.76rem;color:#7a8794;margin-top:.3rem;line-height:1.5;}

  .lr-grid2{display:grid;grid-template-columns:1fr 1fr;gap:1rem;}
  .lr-grid3{display:grid;grid-template-columns:1.3fr 1fr 1fr;gap:1rem;}
  .lr-field{display:flex;flex-direction:column;gap:.35rem;margin-bottom:1rem;}
  .lr-field:last-child{margin-bottom:0;}
  .lr-field label{font-size:.78rem;color:#51606f;font-weight:600;}
  .lr-field label .opt{color:#7a8794;font-weight:400;}
  .lr-field input,.lr-field select,.lr-field textarea{
    background:#f5f6f8; border:1px solid #dde1e6; border-radius:8px; padding:.62rem .75rem;
    color:#16202b; font-family:inherit; font-size:.88rem; width:100%;
  }
  .lr-field textarea{resize:vertical;min-height:88px;line-height:1.5;}
  .lr-field input:focus,.lr-field select:focus,.lr-field textarea:focus{ outline:2px solid var(--secondary-color); outline-offset:1px; border-color:var(--secondary-color); }
  .lr-counter{font-size:.7rem;color:#7a8794;text-align:right;}

  .lr-menor-toggle{ display:flex;align-items:center;gap:.6rem; font-size:.82rem;color:#51606f; margin:.2rem 0 1rem; }
  .lr-menor-toggle input{width:16px;height:16px;accent-color:var(--secondary-color);}
  .lr-apoderado{display:none;}
  .lr-apoderado.show{display:grid;}

  .lr-declaracion{ display:flex;gap:.65rem;align-items:flex-start; font-size:.78rem;color:#51606f; line-height:1.55; padding-top:.2rem; }
  .lr-declaracion input{margin-top:.2rem;accent-color:var(--secondary-color);width:16px;height:16px;flex:none;}

  .lr-actions{ display:flex;align-items:center;justify-content:flex-end;gap:.8rem; margin-top:1.3rem; }
  .lr-btn-primary{
    background:var(--secondary-color); border:none; color:#000814; padding:.72rem 1.5rem; border-radius:8px;
    font-weight:700; font-size:.85rem; cursor:pointer; box-shadow:0 6px 18px rgba(255,195,0,.28);
  }
  .lr-btn-primary:hover{background:#e6b000;}
  .lr-btn-primary:disabled{opacity:.6;cursor:not-allowed;}
  .lr-btn-secondary{
    background:transparent; border:1px solid #dde1e6; color:#51606f; padding:.72rem 1.2rem;
    border-radius:8px; font-weight:600; font-size:.85rem; cursor:pointer;
  }

  .lr-error{ background:#fdeceb; border:1px solid #f3a9a3; color:#a3231b; border-radius:8px; padding:.8rem 1rem; font-size:.85rem; margin-bottom:1rem; }

  [hidden]{display:none!important;}

  .lr-constancia-wrap{max-width:760px;margin:9rem auto 4rem;padding:0 1.5rem;position:relative;z-index:1;}
  .lr-constancia{background:#ffffff;border:1px solid #e2e5ea;border-radius:16px;overflow:hidden;box-shadow:0 10px 30px rgba(0,0,0,.18);}
  .lr-constancia-top{ background:linear-gradient(135deg,#000814,#003566); padding:1.8rem 1.8rem 1.5rem; text-align:center; border-bottom:1px solid #e2e5ea; }
  .lr-ok-icon{ width:46px;height:46px;border-radius:50%; background:rgba(95,211,154,.15);border:1px solid var(--lr-ok); display:flex;align-items:center;justify-content:center;margin:0 auto .8rem; }
  .lr-constancia-top h2{margin:0 0 .3rem;font-size:1.2rem;color:#ffffff;}
  .lr-constancia-top p{margin:0;color:#c9d2dc;font-size:.86rem;}
  .lr-codigo{ font-family:'Consolas',ui-monospace,monospace; font-size:1.5rem;font-weight:700;letter-spacing:.04em; color:var(--secondary-color);margin-top:1rem; }
  .lr-constancia-body{padding:1.5rem 1.8rem;background:#ffffff;}
  .lr-cons-row{ display:flex;justify-content:space-between;gap:1rem; padding:.65rem 0;border-bottom:1px dashed #e2e5ea; font-size:.85rem; }
  .lr-cons-row:last-child{border-bottom:none;}
  .lr-cons-row .k{color:#7a8794;}
  .lr-cons-row .v{color:#16202b;font-weight:600;text-align:right;max-width:60%;}
  .lr-constancia-foot{ padding:1.2rem 1.8rem 1.6rem; display:flex;gap:.8rem;justify-content:center; border-top:1px solid #e2e5ea; background:#ffffff; }

  @media (max-width:900px){
    .lr-layout{grid-template-columns:1fr;}
    .lr-rail{position:static;}
    .lr-establecimiento-card{grid-template-columns:1fr 1fr;}
    .lr-grid2,.lr-grid3{grid-template-columns:1fr;}
  }

  @media print{
    body *{visibility:hidden;}
    .lr-constancia, .lr-constancia *{visibility:visible;}
    .lr-constancia{position:absolute;top:0;left:0;width:100%;}
    .lr-constancia-foot{display:none;}
  }
</style>

<main class="lr-page">

  <section class="lr-hero">
    <p class="lr-eyebrow">Libro de reclamaciones virtual · Ley 29571 — D.S. 101-2022-PCM</p>
    <h1>Registra tu reclamo o queja</h1>
    <p class="lede">Este medio está a tu disposición para dejar constancia de tu disconformidad con un producto, servicio o atención recibida. La presentación del reclamo no impide acudir a otras vías de solución de conflictos.</p>
  </section>

  <section class="lr-establecimiento">
    <div class="lr-establecimiento-card">
      <div class="f"><span class="k">Proveedor</span><span class="v">INTERNATIONAL COURIER SERVICE S.A.C.</span></div>
      <div class="f"><span class="k">RUC</span><span class="v">20611227982</span></div>
      <div class="f"><span class="k">Dirección del establecimiento</span><span class="v">Mza. A Lote. 10 Urb. Los Productores, Santa Anita - Lima</span></div>
      <div class="f"><span class="k">Correo de gestión</span><span class="v">sugerencias_reclamos@ifast.com.pe</span></div>
    </div>
  </section>

  <div id="lr-view-form">
    <div class="lr-layout">
      <div class="lr-rail">
        <div class="lr-legal-note">
          <strong>¿Reclamo o queja?</strong><br>
          Un <strong>reclamo</strong> es por el producto o servicio en sí. Una <strong>queja</strong> es por la atención recibida. Ambas quedan registradas con el mismo valor legal.
        </div>
        <div class="lr-legal-note">
          Recibirás una <strong>constancia por correo</strong> apenas se registre tu caso, y una respuesta en un plazo máximo de <strong>15 días hábiles</strong>.
        </div>
      </div>

      <div>
        <form id="lrForm" novalidate>
          <div id="lrErrorBox"></div>

          <!-- honeypot anti-spam -->
          <input type="text" name="website" tabindex="-1" autocomplete="off" style="position:absolute;left:-9999px;" aria-hidden="true">

          <div class="lr-panel">
            <div class="lr-panel-head"><h2>1 · Tipo de reporte</h2><span class="n">obligatorio</span></div>
            <div class="lr-panel-body">
              <input type="hidden" name="tipo" id="lrTipo" value="reclamo">
              <div class="lr-tipo-toggle">
                <div class="lr-tipo-opt sel" data-tipo="reclamo">
                  <div class="t"><i class="fas fa-box"></i> Reclamo</div>
                  <div class="d">Disconformidad relacionada al producto o servicio contratado (paquete dañado, retraso, cobro indebido).</div>
                </div>
                <div class="lr-tipo-opt" data-tipo="queja">
                  <div class="t"><i class="fas fa-comment-dots"></i> Queja</div>
                  <div class="d">Malestar no relacionado al producto o servicio, sino a la atención recibida.</div>
                </div>
              </div>
            </div>
          </div>

          <div class="lr-panel">
            <div class="lr-panel-head"><h2>2 · Datos del consumidor reclamante</h2><span class="n">obligatorio</span></div>
            <div class="lr-panel-body">
              <div class="lr-grid3">
                <div class="lr-field"><label>Nombres y apellidos</label><input name="nombres" required placeholder="Ej. María Fernanda Rojas Díaz"></div>
                <div class="lr-field"><label>Tipo de documento</label>
                  <select name="tipo_documento" required>
                    <option value="DNI">DNI</option>
                    <option value="CE">Carné de extranjería</option>
                    <option value="Pasaporte">Pasaporte</option>
                    <option value="RUC">RUC</option>
                  </select>
                </div>
                <div class="lr-field"><label>N° de documento</label><input name="numero_documento" required placeholder="00000000"></div>
              </div>
              <div class="lr-grid3">
                <div class="lr-field"><label>Correo electrónico</label><input type="email" name="email" required placeholder="nombre@correo.com"></div>
                <div class="lr-field"><label>Teléfono</label><input name="telefono" required placeholder="+51 9XX XXX XXX"></div>
                <div class="lr-field"><label>Domicilio</label><input name="domicilio" required placeholder="Distrito, dirección"></div>
              </div>
              <label class="lr-menor-toggle"><input type="checkbox" id="lrMenor" name="es_menor_edad" value="1"> El reclamante es menor de edad (se solicitan datos del padre, madre o apoderado)</label>
              <div class="lr-grid2 lr-apoderado" id="lrApoderadoFields">
                <div class="lr-field"><label>Nombres del padre, madre o apoderado</label><input name="apoderado_nombres" placeholder="Nombre completo"></div>
                <div class="lr-field"><label>N° de documento del apoderado</label><input name="apoderado_documento" placeholder="00000000"></div>
              </div>
            </div>
          </div>

          <div class="lr-panel">
            <div class="lr-panel-head"><h2>3 · Detalle de la reclamación</h2><span class="n">obligatorio</span></div>
            <div class="lr-panel-body">
              <div class="lr-grid2">
                <div class="lr-field"><label>N° de guía, orden o servicio contratado <span class="opt">(si aplica)</span></label><input name="referencia_pedido" placeholder="Ej. IFAST-EXP-004512"></div>
                <div class="lr-field"><label>Monto reclamado <span class="opt">(si aplica)</span></label><input name="monto_reclamado" inputmode="decimal" placeholder="0.00"></div>
              </div>
              <div class="lr-field">
                <label>Detalle del reclamo o queja</label>
                <textarea name="detalle" id="lrDetalle" maxlength="2000" required placeholder="Describe qué ocurrió, cuándo y con qué pedido o servicio se relaciona."></textarea>
                <div class="lr-counter"><span id="lrDetalleCount">0</span> / 2000 caracteres</div>
              </div>
              <div class="lr-field">
                <label>Pedido concreto del consumidor</label>
                <textarea name="pedido_consumidor" required placeholder="¿Qué solución esperas? Ej. reembolso, reenvío, respuesta formal."></textarea>
              </div>
            </div>
          </div>

          <div class="lr-panel">
            <div class="lr-panel-head"><h2>4 · Confirmar y enviar</h2></div>
            <div class="lr-panel-body">
              <label class="lr-declaracion">
                <input type="checkbox" name="declaracion" value="1" required>
                Declaro que la información consignada es veraz. Entiendo que recibiré una copia de este reclamo al correo indicado y que <strong>INTERNATIONAL COURIER SERVICE S.A.C.</strong> cuenta con un plazo máximo de 15 días hábiles para responder.
              </label>
              <div class="lr-actions">
                <button type="submit" class="lr-btn-primary" id="lrSubmitBtn">Enviar reclamo →</button>
              </div>
            </div>
          </div>
        </form>
      </div>
    </div>
  </div>

  <div id="lr-view-ok" hidden>
    <div class="lr-constancia-wrap">
      <div class="lr-constancia">
        <div class="lr-constancia-top">
          <div class="lr-ok-icon">
            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="#5fd39a" stroke-width="2.5"><path d="M20 6 9 17l-5-5"/></svg>
          </div>
          <h2>Reclamo registrado</h2>
          <p id="lrOkEmailMsg">Se envió una copia de esta constancia a tu correo.</p>
          <div class="lr-codigo" id="lrOkCodigo">—</div>
        </div>
        <div class="lr-constancia-body">
          <div class="lr-cons-row"><span class="k">Tipo</span><span class="v" id="lrOkTipo">—</span></div>
          <div class="lr-cons-row"><span class="k">Fecha de registro</span><span class="v" id="lrOkFecha">—</span></div>
          <div class="lr-cons-row"><span class="k">Reclamante</span><span class="v" id="lrOkNombres">—</span></div>
          <div class="lr-cons-row"><span class="k">Referencia</span><span class="v" id="lrOkReferencia">—</span></div>
          <div class="lr-cons-row"><span class="k">Plazo legal de respuesta</span><span class="v" id="lrOkPlazo">—</span></div>
          <div class="lr-cons-row"><span class="k">Estado</span><span class="v" style="color:var(--lr-ok-text)">● Pendiente de atención</span></div>
        </div>
        <div class="lr-constancia-foot">
          <button class="lr-btn-secondary" onclick="location.reload()">← Registrar otro reclamo</button>
          <button class="lr-btn-primary" onclick="window.print()">Descargar / imprimir constancia</button>
        </div>
      </div>
    </div>
  </div>

</main>

<?php include 'includes/footer.php'; ?>

<script src="js/main.min.js" defer></script>
<script>
(function () {
  // Selección de tipo (reclamo / queja)
  document.querySelectorAll('.lr-tipo-opt').forEach(function (el) {
    el.addEventListener('click', function () {
      document.querySelectorAll('.lr-tipo-opt').forEach(function (o) { o.classList.remove('sel'); });
      el.classList.add('sel');
      document.getElementById('lrTipo').value = el.getAttribute('data-tipo');
    });
  });

  // Mostrar/ocultar datos del apoderado
  var menorCheckbox = document.getElementById('lrMenor');
  var apoderadoFields = document.getElementById('lrApoderadoFields');
  menorCheckbox.addEventListener('change', function () {
    apoderadoFields.classList.toggle('show', menorCheckbox.checked);
  });

  // Contador de caracteres
  var detalle = document.getElementById('lrDetalle');
  var detalleCount = document.getElementById('lrDetalleCount');
  detalle.addEventListener('input', function () {
    detalleCount.textContent = detalle.value.length;
  });

  // Envío del formulario
  var form = document.getElementById('lrForm');
  var errorBox = document.getElementById('lrErrorBox');
  var submitBtn = document.getElementById('lrSubmitBtn');

  form.addEventListener('submit', function (e) {
    e.preventDefault();
    errorBox.innerHTML = '';
    submitBtn.disabled = true;
    submitBtn.textContent = 'Enviando...';

    var formData = new FormData(form);

    fetch('process/process_reclamo.php', { method: 'POST', body: formData })
      .then(function (res) { return res.json(); })
      .then(function (data) {
        if (!data.success) {
          errorBox.innerHTML = '<div class="lr-error">' + data.message + '</div>';
          submitBtn.disabled = false;
          submitBtn.textContent = 'Enviar reclamo →';
          window.scrollTo({ top: form.offsetTop - 120, behavior: 'smooth' });
          return;
        }

        document.getElementById('lrOkCodigo').textContent = data.data.codigo;
        document.getElementById('lrOkTipo').textContent = data.data.tipo;
        document.getElementById('lrOkFecha').textContent = data.data.fecha_registro;
        document.getElementById('lrOkNombres').textContent = data.data.nombres;
        document.getElementById('lrOkReferencia').textContent = data.data.referencia || '—';
        document.getElementById('lrOkPlazo').textContent = data.data.fecha_limite;
        document.getElementById('lrOkEmailMsg').textContent = 'Se envió una copia de esta constancia a ' + data.data.email;

        document.getElementById('lr-view-form').hidden = true;
        document.getElementById('lr-view-ok').hidden = false;
        window.scrollTo({ top: 0, behavior: 'smooth' });
      })
      .catch(function () {
        errorBox.innerHTML = '<div class="lr-error">Ocurrió un error inesperado. Intenta nuevamente.</div>';
        submitBtn.disabled = false;
        submitBtn.textContent = 'Enviar reclamo →';
      });
  });
})();
</script>

</body>
</html>
