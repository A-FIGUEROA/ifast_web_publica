<!-- =====================================================
     SNIPPET: TRABAJA CON NOSOTROS — pegar en ifast.com.pe
     ===================================================== -->
<style>
  .ifast-jobs-section {
    background: linear-gradient(135deg, #00296B 0%, #00509D 60%, #0077cc 100%);
    padding: 80px 20px;
    text-align: center;
    position: relative;
    overflow: hidden;
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
  }

  /* Círculos decorativos de fondo */
  .ifast-jobs-section::before,
  .ifast-jobs-section::after {
    content: '';
    position: absolute;
    border-radius: 50%;
    background: rgba(255, 255, 255, 0.04);
    animation: floatCircle 8s ease-in-out infinite;
  }

  .ifast-jobs-section::before {
    width: 400px; height: 400px;
    top: -120px; left: -100px;
    animation-delay: 0s;
  }

  .ifast-jobs-section::after {
    width: 300px; height: 300px;
    bottom: -80px; right: -80px;
    animation-delay: 3s;
  }

  @keyframes floatCircle {
    0%, 100% { transform: translateY(0) scale(1); }
    50%       { transform: translateY(-20px) scale(1.05); }
  }

  /* Partículas flotantes */
  .ifast-particles {
    position: absolute;
    inset: 0;
    pointer-events: none;
    overflow: hidden;
  }

  .ifast-particle {
    position: absolute;
    width: 6px; height: 6px;
    background: rgba(253, 197, 0, 0.5);
    border-radius: 50%;
    animation: floatUp linear infinite;
  }

  .ifast-particle:nth-child(1)  { left:  8%; animation-duration: 7s;  animation-delay: 0s;   width:4px;  height:4px; }
  .ifast-particle:nth-child(2)  { left: 18%; animation-duration: 9s;  animation-delay: 1.5s; width:7px;  height:7px; background:rgba(255,255,255,.2); }
  .ifast-particle:nth-child(3)  { left: 32%; animation-duration: 6s;  animation-delay: 0.8s; }
  .ifast-particle:nth-child(4)  { left: 48%; animation-duration: 11s; animation-delay: 2.2s; width:5px;  height:5px; background:rgba(255,255,255,.15); }
  .ifast-particle:nth-child(5)  { left: 62%; animation-duration: 8s;  animation-delay: 0.4s; }
  .ifast-particle:nth-child(6)  { left: 75%; animation-duration: 10s; animation-delay: 3s;   width:4px;  height:4px; }
  .ifast-particle:nth-child(7)  { left: 88%; animation-duration: 7s;  animation-delay: 1s;   background:rgba(253,197,0,.4); }
  .ifast-particle:nth-child(8)  { left: 55%; animation-duration: 12s; animation-delay: 4s;   width:8px;  height:8px; background:rgba(255,255,255,.1); }

  @keyframes floatUp {
    0%   { transform: translateY(110%) rotate(0deg);   opacity: 0; }
    10%  { opacity: 1; }
    90%  { opacity: 1; }
    100% { transform: translateY(-10%) rotate(360deg); opacity: 0; }
  }

  /* Contenido */
  .ifast-jobs-inner {
    position: relative;
    z-index: 2;
    max-width: 680px;
    margin: 0 auto;
  }

  .ifast-jobs-tag {
    display: inline-block;
    background: rgba(253, 197, 0, 0.2);
    border: 1px solid rgba(253, 197, 0, 0.5);
    color: #FDC500;
    font-size: .8rem;
    font-weight: 700;
    letter-spacing: 2px;
    text-transform: uppercase;
    padding: 6px 18px;
    border-radius: 30px;
    margin-bottom: 22px;
    animation: fadeSlideDown 0.7s ease both;
  }

  .ifast-jobs-title {
    color: #ffffff;
    font-size: clamp(1.8rem, 4vw, 2.8rem);
    font-weight: 800;
    line-height: 1.2;
    margin-bottom: 16px;
    animation: fadeSlideDown 0.7s ease 0.15s both;
  }

  .ifast-jobs-title span {
    color: #FDC500;
    position: relative;
  }

  .ifast-jobs-title span::after {
    content: '';
    position: absolute;
    bottom: -3px; left: 0; right: 0;
    height: 3px;
    background: #FDC500;
    border-radius: 2px;
    animation: lineGrow 0.8s ease 0.9s both;
    transform-origin: left;
    transform: scaleX(0);
  }

  @keyframes lineGrow {
    to { transform: scaleX(1); }
  }

  .ifast-jobs-desc {
    color: rgba(255, 255, 255, 0.75);
    font-size: 1.05rem;
    line-height: 1.7;
    margin-bottom: 35px;
    animation: fadeSlideDown 0.7s ease 0.3s both;
  }

  /* Beneficios */
  .ifast-benefits {
    display: flex;
    justify-content: center;
    gap: 12px;
    flex-wrap: wrap;
    margin-bottom: 38px;
    animation: fadeSlideDown 0.7s ease 0.45s both;
  }

  .ifast-benefit {
    background: rgba(255, 255, 255, 0.1);
    backdrop-filter: blur(4px);
    border: 1px solid rgba(255, 255, 255, 0.18);
    color: white;
    padding: 8px 16px;
    border-radius: 30px;
    font-size: .83rem;
    font-weight: 500;
    display: flex;
    align-items: center;
    gap: 6px;
    transition: background .3s;
  }

  .ifast-benefit:hover {
    background: rgba(255, 255, 255, 0.2);
  }

  /* Botón */
  .ifast-jobs-btn {
    display: inline-flex;
    align-items: center;
    gap: 10px;
    background: #FDC500;
    color: #00296B;
    text-decoration: none;
    font-size: 1.05rem;
    font-weight: 800;
    padding: 17px 40px;
    border-radius: 50px;
    position: relative;
    overflow: hidden;
    transition: transform .3s, box-shadow .3s;
    animation: fadeSlideDown 0.7s ease 0.6s both, pulse 2.5s ease 1.5s infinite;
    box-shadow: 0 8px 30px rgba(253, 197, 0, 0.4);
    letter-spacing: .3px;
  }

  .ifast-jobs-btn::before {
    content: '';
    position: absolute;
    top: 50%; left: 50%;
    width: 0; height: 0;
    background: rgba(255, 255, 255, 0.25);
    border-radius: 50%;
    transform: translate(-50%, -50%);
    transition: width .5s, height .5s;
  }

  .ifast-jobs-btn:hover::before {
    width: 400px; height: 400px;
  }

  .ifast-jobs-btn:hover {
    transform: translateY(-4px) scale(1.03);
    box-shadow: 0 16px 40px rgba(253, 197, 0, 0.55);
  }

  .ifast-jobs-btn:active {
    transform: translateY(-1px) scale(1.01);
  }

  .ifast-btn-arrow {
    font-size: 1.1rem;
    transition: transform .3s;
  }

  .ifast-jobs-btn:hover .ifast-btn-arrow {
    transform: translateX(5px);
  }

  @keyframes pulse {
    0%, 100% { box-shadow: 0 8px 30px rgba(253,197,0,.4); }
    50%       { box-shadow: 0 8px 50px rgba(253,197,0,.7); }
  }

  /* Nota debajo del botón */
  .ifast-jobs-note {
    margin-top: 18px;
    color: rgba(255, 255, 255, 0.45);
    font-size: .8rem;
    animation: fadeSlideDown 0.7s ease 0.75s both;
  }

  /* Avatares decorativos */
  .ifast-team-avatars {
    display: flex;
    justify-content: center;
    align-items: center;
    gap: -8px;
    margin-bottom: 28px;
    animation: fadeSlideDown 0.7s ease 0.2s both;
  }

  .ifast-avatar {
    width: 42px; height: 42px;
    border-radius: 50%;
    border: 2.5px solid rgba(255,255,255,.5);
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.1rem;
    margin-left: -10px;
    background: rgba(255,255,255,.15);
    backdrop-filter: blur(4px);
    transition: transform .3s;
  }

  .ifast-avatar:first-child { margin-left: 0; }
  .ifast-avatar:hover { transform: translateY(-4px) scale(1.1); z-index: 1; }

  .ifast-avatar-more {
    width: 42px; height: 42px;
    border-radius: 50%;
    border: 2.5px solid rgba(253,197,0,.6);
    background: rgba(253,197,0,.15);
    color: #FDC500;
    font-size: .7rem;
    font-weight: 700;
    display: flex;
    align-items: center;
    justify-content: center;
    margin-left: -10px;
  }

  .ifast-team-label {
    color: rgba(255,255,255,.5);
    font-size: .78rem;
    margin-left: 14px;
    text-align: left;
    line-height: 1.4;
  }

  .ifast-team-label strong {
    color: rgba(255,255,255,.8);
    display: block;
    font-size: .85rem;
  }

  /* Animaciones de entrada */
  @keyframes fadeSlideDown {
    from { opacity: 0; transform: translateY(-18px); }
    to   { opacity: 1; transform: translateY(0); }
  }
</style>

<section class="ifast-jobs-section">

  <!-- Partículas -->
  <div class="ifast-particles">
    <div class="ifast-particle"></div>
    <div class="ifast-particle"></div>
    <div class="ifast-particle"></div>
    <div class="ifast-particle"></div>
    <div class="ifast-particle"></div>
    <div class="ifast-particle"></div>
    <div class="ifast-particle"></div>
    <div class="ifast-particle"></div>
  </div>

  <div class="ifast-jobs-inner">

    <div class="ifast-jobs-tag">✦ Únete al equipo</div>

    <!-- Avatares del equipo -->
    <div class="ifast-team-avatars">
      <div class="ifast-avatar">😊</div>
      <div class="ifast-avatar">🙋</div>
      <div class="ifast-avatar">👨‍💼</div>
      <div class="ifast-avatar">👩‍💼</div>
      <div class="ifast-avatar-more">+10</div>
      <div class="ifast-team-label">
        <strong>Nuestro equipo te espera</strong>
        vacantes disponibles
      </div>
    </div>

    <h2 class="ifast-jobs-title">
      ¿Deseas trabajar<br>con <span>nosotros</span>?
    </h2>

    <p class="ifast-jobs-desc">
      Sé parte de la familia IFAST. Buscamos personas con talento,<br>
      actitud y ganas de crecer junto a nosotros.
    </p>

    <!-- Beneficios -->
    <div class="ifast-benefits">
      <div class="ifast-benefit">🚀 Crecimiento profesional</div>
      <div class="ifast-benefit">💼 Buen ambiente laboral</div>
      <div class="ifast-benefit">⭐ Excelentes beneficios</div>
    </div>

    <a href="/postular.php" target="_blank" class="ifast-jobs-btn">
      Postula aquí
      <span class="ifast-btn-arrow">→</span>
    </a>

    <div class="ifast-jobs-note">
      ✓ Proceso 100% en línea &nbsp;·&nbsp; ✓ Solo toma 2 minutos
    </div>

  </div>
</section>
<!-- =====================================================
     FIN DEL SNIPPET
     ===================================================== -->
