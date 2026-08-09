<?php
/**
 * Capa decorativa ambiental "courier": rutas de vuelo punteadas con un
 * avión recorriéndolas + paquetes cayendo. Puramente visual (aria-hidden,
 * pointer-events:none), no afecta contenido ni interacción.
 * Incluir como primer hijo dentro de una sección con position:relative.
 */
$ifastOv = 'io' . substr(md5(mt_rand()), 0, 6);
?>
<div class="ifast-route-overlay" aria-hidden="true">
    <svg class="ifast-route-svg" viewBox="0 0 100 100" preserveAspectRatio="none">
        <path id="<?php echo $ifastOv; ?>r1" class="ifast-route-path"
              d="M -5,78 C 15,35 40,92 65,48 S 95,8 108,18" />
        <path id="<?php echo $ifastOv; ?>r2" class="ifast-route-path ifast-route-path--alt"
              d="M 108,88 C 80,58 58,78 38,32 S 8,28 -8,52" />

        <circle class="ifast-hub-dot-svg" cx="-5" cy="78" r="1.3" />
        <circle class="ifast-hub-dot-svg" cx="65" cy="48" r="1.3" />
        <circle class="ifast-hub-dot-svg" cx="108" cy="18" r="1.3" />
        <circle class="ifast-hub-dot-svg" cx="38" cy="32" r="1.1" />

        <g class="ifast-plane-icon">
            <text x="0" y="2.2" font-size="7.5" text-anchor="middle">&#9992;</text>
            <animateMotion dur="13s" repeatCount="indefinite" rotate="auto">
                <mpath href="#<?php echo $ifastOv; ?>r1" />
            </animateMotion>
        </g>
        <g class="ifast-plane-icon ifast-plane-icon--alt">
            <text x="0" y="1.8" font-size="6" text-anchor="middle">&#9992;</text>
            <animateMotion dur="17s" begin="3s" repeatCount="indefinite" rotate="auto">
                <mpath href="#<?php echo $ifastOv; ?>r2" />
            </animateMotion>
        </g>
    </svg>

    <?php for ($i = 0; $i < 9; $i++):
        $left  = mt_rand(4, 94);
        $dur   = mt_rand(14, 24);
        $delay = -mt_rand(0, 16);
    ?>
    <span class="ifast-box-particle"
          style="left:<?php echo $left; ?>%; animation-duration:<?php echo $dur; ?>s; animation-delay:<?php echo $delay; ?>s;"></span>
    <?php endfor; ?>
</div>
