<?php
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

  <?php include 'includes/header.php'; ?>

  <!-- FAQ Modal -->
<?php include 'includes/faq_content.php'; ?>
  <!-- HERO Section -->
  <?php include 'includes/hero_section.php'; ?>

  <!-- Servicios Section -->
  <?php include 'includes/servicios_section.php';?>


  <!-- Nosotros Section -->
  <?php include 'includes/nosotros_section.php'; ?>
   <?php include 'includes/vision_mision_section.php'; ?>

  <!-- Tiendas Section -->
  <?php include 'includes/tiendas_section.php'; include 'includes/tiendaflotante_section.php';?>

  <?include 'includes/tiendaflotante_section.php';?>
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

  <!-- Scripts -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js" defer></script>
  <script src="js/main.min.js" defer></script>

</body>
</html>