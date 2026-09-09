<style>
  /* ====== Definición de variables por si no están cargadas globalmente ====== */
  :root {
    --primary-color: #0d1b2a;
    --secondary-color: #ffc300;
    --light-color: #ffffff;
    --transition: all 0.3s ease;
  }

  /* ================= FOOTER ================= */
  .footer-section {
    background: transparent;
    color: var(--light-color);
    padding: 80px 30px 30px;
    font-size: 1em;
    position: relative;
    z-index: 0;
    overflow: hidden;
  }

  .footer-section::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background-image: radial-gradient(circle at 20% 80%, rgba(255,195,0,0.1) 0%, transparent 30%);
    z-index: 0;
  }

  .footer-container {
    display: flex;
    justify-content: space-between;
    gap: 40px;
    flex-wrap: wrap;
    max-width: 1200px;
    margin: auto;
    padding-bottom: 40px;
    border-bottom: 1px solid rgba(255,255,255,0.2);
    position: relative;
    z-index: 1;
  }

  .footer-col {
    flex: 1 1 300px;
  }

  .footer-col h4 {
    color: var(--light-color);
    font-size: 1.3em;
    margin-bottom: 20px;
    position: relative;
    padding-bottom: 10px;
  }

  .footer-col h4::after {
    content: '';
    position: absolute;
    bottom: 0;
    left: 0;
    width: 50px;
    height: 2px;
    background: linear-gradient(to right, var(--secondary-color), transparent);
  }

  .footer-col p {
    color: #ccc;
    margin-bottom: 20px;
    line-height: 1.6em;
  }

  .footer-logo {
    width: 180px;
    margin-bottom: 20px;
  }

  .footer-social a {
    color: var(--light-color);
    margin-right: 15px;
    font-size: 1.3em;
    transition: var(--transition);
  }

  .footer-social a:hover {
    color: var(--secondary-color);
  }

  .footer-col ul {
    list-style: none;
    padding: 0;
  }

  .footer-col ul li {
    margin: 12px 0;
  }

  .footer-col ul li a {
    color: #ccc;
    text-decoration: none;
    transition: var(--transition);
    display: flex;
    align-items: center;
    gap: 10px;
  }

  .footer-col ul li a:hover {
    color: var(--secondary-color);
    padding-left: 0.625rem;
  }

  .contact-info i {
    color: var(--secondary-color);
    width: 20px;
    text-align: center;
  }

  .footer-bottom {
    text-align: center;
    padding-top: 30px;
    font-size: 0.9em;
    color: #ccc;
    max-width: 1200px;
    margin: auto;
  }

  /* ================= LIBRO DE RECLAMACIONES ================= */
  .footer-libro-reclamaciones {
    max-width: 1200px;
    margin: 30px auto 0;
    display: flex;
    justify-content: center;
    position: relative;
    z-index: 1;
  }

  .libro-reclamaciones-badge {
    display: inline-flex;
    align-items: center;
    background: var(--light-color);
    text-decoration: none;
    padding: 10px 22px;
    border-radius: 10px;
    border: 1px solid transparent;
    box-shadow: 0 6px 18px rgba(0, 0, 0, 0.25);
    transition: var(--transition);
  }

  .libro-reclamaciones-badge:hover {
    border-color: var(--secondary-color);
    transform: translateY(-2px);
  }

  .libro-reclamaciones-badge img {
    height: 44px;
    width: auto;
    display: block;
  }
</style>

<footer class="footer-section">
  <hr class="footer-line">
  <div class="footer-container">
    <!-- Columna 1 -->
    <div class="footer-col">
      <img src="<?= APP_BASE ?>/img/logotipo.png" alt="Logo IFAST" class="footer-logo" />
      <p>
        Somos una agencia de carga que brinda todos los servicios logísticos de fletes y transportes para embarques hacia Perú.
      </p>
    </div>

    <!-- Columna 2 -->
    <div class="footer-col">
      <h4>Nuestras entradas rápidas</h4>
      <p>Nuestros enlaces para que navegues en nuestra web.</p>
      <ul>
        <li><a href="/index.php">Inicio</a></li>
        <li><a href="#nosotros">Nosotros</a></li>
        <li><a href="#servicios">Servicios</a></li>
        <li><a href="#tiendas">Tiendas recomendadas</a></li>
        <li><a href="#modalidades">Modalidades</a></li>
        <li><a href="#tarifas">Tarifas</a></li>
        <li><a href="#faq">F.A.Q</a></li>
        <li><a href="/terminos-condiciones.php">Términos y Condiciones</a></li>
      </ul>
    </div>

    <!-- Columna 3 -->
    <div class="footer-col">
      <h4>Comunícate con nosotros</h4>
      <p>Métodos de contacto de IFAST Shipping.</p>
      <ul class="contact-info">
        <li><i class="fas fa-envelope"></i> info@ifast.com.pe</li>
        <li><i class="fas fa-envelope"></i> ventas@ifast.com.pe</li>
        <li><i class="fas fa-envelope"></i> sugerencias_reclamos@ifast.com.pe</li>
        <li><i class="fas fa-envelope"></i> ventas_emprendedores@ifast.com.pe</li>
        <li><i class="fas fa-phone-alt"></i> (+51) 902 937 040</li>
        <li><i class="fas fa-map-marker-alt"></i> Av. Garcilaso De La Vega N° 258 Urb. La Colonial (CALLAO)</li>
      </ul>
    </div>
  </div>

  <div class="footer-libro-reclamaciones">
    <a href="<?= APP_BASE ?>/libro-reclamaciones.php" class="libro-reclamaciones-badge" title="Libro de Reclamaciones Digital">
      <img src="<?= APP_BASE ?>/img/LOGOS/logo_libro_reclam.webp" alt="Libro de Reclamaciones Digital" />
    </a>
  </div>

  <div class="footer-bottom">
    <hr class="footer-line">
    <p>Ifast Shipping - 2025.</p>
    <p>Desarrollado por anghelo22899@gmail.com</p>
  </div>
</footer>
