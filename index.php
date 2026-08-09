<?php
require_once __DIR__ . '/config/app.php';
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
?>

<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>IFAST Shipping - Logística Internacional</title>
  <meta name="description" content="Expertos en logística internacional y envíos desde USA y China a Perú">
  
  <!-- Preload de recursos críticos -->
  <link rel="preload" href="css/styles.min.css" as="style">
  <link rel="preload" href="js/main.min.js" as="script">
  
  <!-- Hojas de estilo -->
  <link rel="stylesheet" href="css/styles.min.css" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" />
  
  <!-- Favicon -->
  <link rel="icon" href="img/favicon.ico" type="image/x-icon">
  
  <!-- Preconexión a dominios externos -->
  <link rel="preconnect" href="https://cdnjs.cloudflare.com">
  <link rel="preconnect" href="https://cdn.jsdelivr.net">
</head>

<body>

  <?php include 'includes/global_bg.php'; ?>

  <?php include 'includes/header.php'; ?>

  <!-- FAQ Modal -->
<?php include 'includes/faq_content.php'; ?>
  <!-- HERO Section -->
  <?php include 'includes/hero_section.php'; ?>

  <!-- Anuncios / Carrusel -->
  <?php include 'includes/anuncios_section.php'; ?>

  <!-- Servicios Section -->
  <?php include 'includes/servicios_section.php';?>


  <!-- Nosotros Section -->
  <?php include 'includes/nosotros_section.php'; ?>
   <?php include 'includes/vision_mision_section.php'; ?>

  <!-- Tiendas Section -->
  <?php include 'includes/tiendas_section.php'; include 'includes/tiendaflotante_section.php';?>


  <!-- Modalidades Section -->
  <?php include 'includes/modalidades_section.php'; ?>

  <!-- Tarifas Section -->
  <?php include 'includes/tarifas_section.php'; ?>

  <!-- calculadora Section -->
  <?php include 'includes/calculadora_section.php'; ?>

  <!-- Warehouse Section -->
  <?php include 'includes/warehouse_section.php'; ?>

    <!-- POSTULANTES SECCIÓN -->
<?php  include 'includes/postulantes.php';   ?>


  <!-- Testimonios Section -->
  <?php  include 'includes/testimonios_section.php';   ?>
 <?php include 'includes/formulario_testimonio.php'; ?>

  <!-- Footer -->
  <?php include 'includes/footer.php'; ?>


  <!-- Social Media Floaters -->
  <?php include 'includes/social_media.php'; ?>

  <!-- Scripts base -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js" defer></script>
  <script src="js/main.min.js" defer></script>

  <!-- GSAP + ScrollTrigger -->
  <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/gsap.min.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/ScrollTrigger.min.js"></script>

  <script>
  (function () {

    // ======== GSAP + ScrollTrigger ========
    if (typeof gsap !== 'undefined' && typeof ScrollTrigger !== 'undefined') {
      gsap.registerPlugin(ScrollTrigger);

      // Hero stats — entrada escalonada al cargar
      gsap.from('.hero-stat', {
        opacity: 0, y: 25, duration: 0.7, stagger: 0.18, delay: 1.2, ease: 'power2.out'
      });

      // Servicios
      gsap.from('#title-servicios', {
        immediateRender: false,
        opacity: 0, y: 35, duration: 0.8, ease: 'power2.out',
        scrollTrigger: { trigger: '#servicios', start: 'top 82%', once: true }
      });
      gsap.from('.card-flip-wrapper', {
        immediateRender: false,
        opacity: 0, y: 60, duration: 0.7, stagger: 0.2, ease: 'power2.out',
        scrollTrigger: { trigger: '.card-container', start: 'top 78%', once: true }
      });
      gsap.from('.aereo-card', {
        immediateRender: false,
        opacity: 0, y: 50, duration: 0.8, ease: 'power2.out',
        scrollTrigger: { trigger: '.aereo-card', start: 'top 82%', once: true }
      });

      // Misión / Visión
      gsap.from('.mision-vision-box', {
        immediateRender: false,
        opacity: 0, y: 60, duration: 0.7, stagger: 0.25, ease: 'back.out(1.3)',
        scrollTrigger: { trigger: '.mision-vision-section', start: 'top 80%', once: true }
      });

      // Tiendas recomendadas
      gsap.from('.tienda-categoria-title', {
        immediateRender: false,
        opacity: 0, y: 30, duration: 0.8, ease: 'power2.out',
        scrollTrigger: { trigger: '#tiendas', start: 'top 82%', once: true }
      });
      gsap.from('.tienda-categoria-carousel-container', {
        immediateRender: false,
        opacity: 0, y: 40, duration: 0.9, ease: 'power2.out',
        scrollTrigger: { trigger: '#tiendas', start: 'top 75%', once: true }
      });

      // Modalidades
      gsap.from('.modalidades-title', {
        immediateRender: false,
        opacity: 0, y: 35, duration: 0.8, ease: 'power2.out',
        scrollTrigger: { trigger: '.modalidades-section', start: 'top 82%', once: true }
      });
      gsap.from('.modalidades-subtitle', {
        immediateRender: false,
        opacity: 0, y: 25, duration: 0.8, delay: 0.2, ease: 'power2.out',
        scrollTrigger: { trigger: '.modalidades-section', start: 'top 80%', once: true }
      });
      gsap.from('.modalidad-box', {
        immediateRender: false,
        opacity: 0, y: 70, duration: 0.8, stagger: 0.3, ease: 'power2.out',
        scrollTrigger: { trigger: '.modalidades-grid', start: 'top 78%', once: true }
      });

      // Tarifas
      gsap.from('.tarifa-box', {
        immediateRender: false,
        opacity: 0, scale: 0.85, duration: 0.7, stagger: 0.2, ease: 'back.out(1.4)',
        scrollTrigger: { trigger: '#tarifas', start: 'top 82%', once: true }
      });

      // Calculadora
      gsap.from('.calculo-formulario', {
        immediateRender: false,
        opacity: 0, x: -50, duration: 0.8, ease: 'power2.out',
        scrollTrigger: { trigger: '#calculo-envio', start: 'top 80%', once: true }
      });
      gsap.from('.calculo-resultado', {
        immediateRender: false,
        opacity: 0, x: 50, duration: 0.8, ease: 'power2.out',
        scrollTrigger: { trigger: '#calculo-envio', start: 'top 80%', once: true }
      });

      // Warehouse
      gsap.from('.warehouse-design-box', {
        immediateRender: false,
        opacity: 0, scale: 0.9, duration: 0.9, ease: 'back.out(1.3)',
        scrollTrigger: { trigger: '.warehouse-design-section', start: 'top 82%', once: true }
      });

      // Testimonios
      gsap.from('.testimonials-header', {
        immediateRender: false,
        opacity: 0, y: 30, duration: 0.8, ease: 'power2.out',
        scrollTrigger: { trigger: '.testimonials-section', start: 'top 82%', once: true }
      });

      // Footer — immediateRender:false evita que GSAP los deje en opacity:0 desde el inicio
      gsap.from('.footer-col', {
        immediateRender: false,
        opacity: 0, y: 30, duration: 0.7, stagger: 0.15, ease: 'power2.out',
        scrollTrigger: { trigger: '.footer-section', start: 'top 85%', once: true }
      });
    }

    // ======== TILT 3D — modalidades ========
    document.querySelectorAll('.modalidad-box').forEach(function (card) {
      card.addEventListener('mousemove', function (e) {
        var rect = this.getBoundingClientRect();
        var rotX = (((e.clientY - rect.top)  / rect.height) - 0.5) * -14;
        var rotY = (((e.clientX - rect.left) / rect.width)  - 0.5) *  14;
        this.style.transition = 'transform 0.08s ease, border-color 0.4s, box-shadow 0.4s';
        this.style.transform  = 'perspective(1000px) rotateX(' + rotX + 'deg) rotateY(' + rotY + 'deg) translateY(-10px) scale(1.02)';
      });
      card.addEventListener('mouseleave', function () {
        this.style.transition = 'transform 0.6s cubic-bezier(0.175,0.885,0.32,1.275), border-color 0.4s, box-shadow 0.4s';
        this.style.transform  = '';
      });
    });

  }());
  </script>

</body>
</html>