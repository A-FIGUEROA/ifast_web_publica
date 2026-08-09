<?php
/**
 * FONDO GLOBAL IFAST
 * Capa fija detrás de toda la página: gradiente marino,
 * rutas de vuelo SVG animadas y cajas cayendo como lluvia.
 * Se incluye UNA SOLA VEZ en index.php justo después de <body>.
 */
$_gbId = 'gbg' . substr(md5(microtime(true)), 0, 6);
$_gbR1 = $_gbId . 'r1';
$_gbR2 = $_gbId . 'r2';
$_gbR3 = $_gbId . 'r3';

// Cajas: posición horizontal, duración, delay, tamaño
$_gbBoxes = [
    ['l' =>  5, 'd' => 18, 'o' =>   0, 'w' => 18],
    ['l' => 12, 'd' => 22, 'o' =>  -5, 'w' => 22],
    ['l' => 22, 'd' => 16, 'o' => -10, 'w' => 16],
    ['l' => 35, 'd' => 25, 'o' =>  -3, 'w' => 20],
    ['l' => 48, 'd' => 20, 'o' =>  -8, 'w' => 18],
    ['l' => 58, 'd' => 17, 'o' => -14, 'w' => 24],
    ['l' => 68, 'd' => 23, 'o' =>  -2, 'w' => 16],
    ['l' => 75, 'd' => 19, 'o' =>  -7, 'w' => 20],
    ['l' => 82, 'd' => 21, 'o' => -11, 'w' => 18],
    ['l' => 90, 'd' => 15, 'o' =>  -4, 'w' => 22],
    ['l' => 42, 'd' => 28, 'o' => -17, 'w' => 14],
    ['l' => 55, 'd' => 14, 'o' =>  -9, 'w' => 26],
];
?>
<style>
/* =======================================================
   FONDO GLOBAL — capa fija detrás de toda la página
   ======================================================= */

.ifast-global-bg {
    position: fixed;
    inset: 0;
    z-index: -1;
    pointer-events: none;
    overflow: hidden;
    background: linear-gradient(170deg,
        #000814  0%,
        #001630 35%,
        #002855 65%,
        #003566 100%);
}

/* Rutas SVG — cubre todo el viewport */
.ifast-global-svg {
    position: absolute;
    inset: 0;
    width: 100%;
    height: 100%;
}

.ifast-global-path {
    fill: none;
    stroke: rgba(255, 195, 0, 0.52);
    stroke-width: 0.75;
    stroke-dasharray: 3.2 2.4;
    stroke-linecap: round;
    filter: drop-shadow(0 0 2.5px rgba(255,195,0,.55));
    animation: ifast-gb-dash 5s linear infinite;
}
.ifast-global-path--alt {
    stroke: rgba(255, 255, 255, 0.28);
    filter: drop-shadow(0 0 2px rgba(255,255,255,.3));
    animation-duration: 7s;
    animation-direction: reverse;
}
.ifast-global-path--dim {
    stroke: rgba(255, 195, 0, 0.18);
    filter: none;
    animation-duration: 11s;
}
@keyframes ifast-gb-dash { to { stroke-dashoffset: -56; } }

/* Puntos de hub */
.ifast-global-dot {
    fill: #ffc300;
    opacity: .75;
    transform-box: fill-box;
    transform-origin: center;
    animation: ifast-gb-dot 2.8s ease-out infinite;
}
.ifast-global-dot:nth-of-type(2) { animation-delay: .65s; }
.ifast-global-dot:nth-of-type(3) { animation-delay: 1.3s; }
.ifast-global-dot:nth-of-type(4) { animation-delay: 1.95s; }
.ifast-global-dot:nth-of-type(5) { animation-delay: 2.6s; }
@keyframes ifast-gb-dot {
    0%   { transform: scale(1);   opacity: .8; }
    70%  { transform: scale(4.5); opacity: 0;  }
    100% { transform: scale(4.5); opacity: 0;  }
}

/* Aviones */
.ifast-global-plane text {
    fill: #ffc300;
    filter: drop-shadow(0 0 3px rgba(255,195,0,.85));
}
.ifast-global-plane--alt text {
    fill: rgba(255,255,255,.78);
    filter: drop-shadow(0 0 2px rgba(255,255,255,.6));
}
.ifast-global-plane--dim text {
    fill: rgba(255,195,0,.42);
    filter: none;
}

/* Cajas cayendo — lluvia de paquetes */
.ifast-global-box {
    position: absolute;
    top: -40px;
    border: 1.8px solid rgba(255, 195, 0, 0.42);
    border-radius: 3px;
    opacity: 0;
    filter: drop-shadow(0 0 4px rgba(255,195,0,.18));
    animation-name: ifast-gb-fall;
    animation-timing-function: linear;
    animation-iteration-count: infinite;
}
.ifast-global-box::after {
    content: '';
    position: absolute;
    left: 0; right: 0;
    top: 43%;
    border-top: 1.8px solid rgba(255, 195, 0, 0.42);
}
@keyframes ifast-gb-fall {
    0%   { top: -4%;  opacity: 0;    transform: rotate(0deg); }
    6%   { opacity: .42; }
    94%  { opacity: .42; }
    100% { top: 106%; opacity: 0;    transform: rotate(38deg); }
}

/* =======================================================
   SECCIONES — vidrio semitransparente (sin backdrop-filter
   para evitar problemas de z-index con modales)
   ======================================================= */

.hero-section,
.section,
.nosotros-section,
.mision-vision-section,
.tienda-section,
.modalidades-section,
.tarifas-section,
.calculo-section,
.ifast-jobs-section,
.testimonials-section,
.footer-section {
    background: rgba(0, 8, 20, 0.30) !important;
}

/* Hero más transparente para que la lluvia y rutas
   sean más visibles en el primer impacto */
.hero-section {
    background: rgba(0, 8, 20, 0.10) !important;
}

/* Warehouse excluido — mantiene su foto de fondo */

/* =======================================================
   MOBILE — menos cajas para rendimiento
   ======================================================= */
@media (max-width: 768px) {
    .ifast-global-box:nth-child(n+9) { display: none; }
    .ifast-global-bg { opacity: .82; }
}

/* Accesibilidad */
@media (prefers-reduced-motion: reduce) {
    .ifast-global-path,
    .ifast-global-box,
    .ifast-global-dot  { animation: none !important; }
    .ifast-global-plane { display: none; }
}
</style>

<div class="ifast-global-bg" aria-hidden="true">

    <!-- Rutas de vuelo + aviones -->
    <svg class="ifast-global-svg" viewBox="0 0 100 100" preserveAspectRatio="none">

        <path id="<?= $_gbR1 ?>" class="ifast-global-path"
              d="M -5,78 C 15,35 40,92 65,48 S 95,8 108,18"/>
        <path id="<?= $_gbR2 ?>" class="ifast-global-path ifast-global-path--alt"
              d="M 108,88 C 80,58 58,78 38,32 S 8,28 -8,52"/>
        <path id="<?= $_gbR3 ?>" class="ifast-global-path ifast-global-path--dim"
              d="M 10,5 C 30,50 55,15 78,52 S 100,68 112,58"/>

        <circle class="ifast-global-dot" cx="-5"  cy="78"  r="1.4"/>
        <circle class="ifast-global-dot" cx="65"  cy="48"  r="1.4"/>
        <circle class="ifast-global-dot" cx="108" cy="18"  r="1.4"/>
        <circle class="ifast-global-dot" cx="38"  cy="32"  r="1.1"/>
        <circle class="ifast-global-dot" cx="78"  cy="52"  r="1.0"/>

        <g class="ifast-global-plane">
            <text x="0" y="2.2" font-size="7" text-anchor="middle">&#9992;</text>
            <animateMotion dur="14s" repeatCount="indefinite" rotate="auto">
                <mpath href="#<?= $_gbR1 ?>"/>
            </animateMotion>
        </g>

        <g class="ifast-global-plane ifast-global-plane--alt">
            <text x="0" y="1.8" font-size="5.5" text-anchor="middle">&#9992;</text>
            <animateMotion dur="18s" begin="4s" repeatCount="indefinite" rotate="auto">
                <mpath href="#<?= $_gbR2 ?>"/>
            </animateMotion>
        </g>

        <g class="ifast-global-plane ifast-global-plane--dim">
            <text x="0" y="1.6" font-size="4.5" text-anchor="middle">&#9992;</text>
            <animateMotion dur="22s" begin="9s" repeatCount="indefinite" rotate="auto">
                <mpath href="#<?= $_gbR3 ?>"/>
            </animateMotion>
        </g>

    </svg>

    <!-- Cajas cayendo — lluvia continua de inicio a fin -->
    <?php foreach ($_gbBoxes as $b): ?>
    <span class="ifast-global-box"
          style="left:<?= $b['l'] ?>%;
                 width:<?= $b['w'] ?>px;
                 height:<?= $b['w'] ?>px;
                 animation-duration:<?= $b['d'] ?>s;
                 animation-delay:<?= $b['o'] ?>s;"></span>
    <?php endforeach; ?>

</div>
