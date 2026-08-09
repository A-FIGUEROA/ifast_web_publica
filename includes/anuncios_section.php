<?php
/**
 * Carrusel de anuncios — basado en IMÁGENES
 * Para añadir slides: agrega un elemento al array $anuncios.
 */
$anuncios = [
    [
        'img'    => 'img/portada.png',
        'alt'    => 'IFAST Shipping - Portada',
        'titulo' => 'Logística internacional a tu alcance',
        'cta'    => 'Ver servicios',
        'href'   => '#servicios',
    ],
    [
        'img'    => 'img/portada02.jpg',
        'alt'    => 'IFAST Shipping - Servicios',
        'titulo' => 'Envíos Express USA → Perú desde $6/lb',
        'cta'    => 'Cotizar ahora',
        'href'   => '#calculo-envio',
    ],
    [
        'img'    => 'img/avion.jpg',
        'alt'    => 'Flete aéreo IFAST',
        'titulo' => 'Servicio de flete aéreo profesional',
        'cta'    => 'Ver tarifas',
        'href'   => '#tarifas',
    ],
    [
        'img'    => 'img/ANUNCIO.PNG',
        'alt'    => 'Anuncio IFAST Shipping',
        'titulo' => 'Novedades y promociones exclusivas',
        'cta'    => 'Conocer más',
        'href'   => '#modalidades',
    ],
];
?>

<style>
/* ============================================================
   CARRUSEL DE IMÁGENES — Anuncios IFAST
   ============================================================ */

.anuncios-section {
    padding: 14px 0 50px;
    background: transparent;
    position: relative;
    overflow: hidden;          /* evita que cualquier imagen desborde */
}

/* ---- Pista: altura fija + overflow oculto ---- */
.anuncios-track {
    position: relative;
    height: 280px;             /* altura total del carrusel */
    max-width: 1300px;
    margin: 0 auto;
    overflow: hidden;          /* recorta todo lo que salga */
    cursor: grab;
    touch-action: pan-y;
    user-select: none;
}
.anuncios-track:active { cursor: grabbing; }

/* ---- Card base — tamaño explícito ---- */
.anuncio-card {
    position: absolute;
    top: 50%;
    left: 50%;
    width: 52%;
    max-width: 660px;
    min-width: 180px;
    height: 250px;             /* altura fija: nunca desborda */
    border-radius: 16px;
    overflow: hidden;          /* recorta la imagen dentro del card */
    border: 2px solid transparent;

    /* Estado por defecto: oculto */
    transform: translate(-50%, -50%) scale(0.6);
    opacity: 0;
    pointer-events: none;
    z-index: 0;
    transition:
        transform    0.52s cubic-bezier(0.4, 0, 0.2, 1),
        opacity      0.52s cubic-bezier(0.4, 0, 0.2, 1),
        border-color 0.35s ease,
        box-shadow   0.35s ease;
}

/* ---- ACTIVA ---- */
.anuncio-card[data-offset="0"] {
    transform: translate(-50%, -50%) scale(1.0);
    opacity: 1;
    pointer-events: auto;
    z-index: 2;
    border-color: rgba(255, 195, 0, 0.55);
    box-shadow:
        0 24px 60px rgba(0, 0, 0, 0.65),
        0  0   50px rgba(255, 195, 0, 0.12);
}

/* ---- IZQUIERDA ---- */
.anuncio-card[data-offset="-1"] {
    transform: translate(calc(-50% - 54%), -50%) scale(0.80);
    opacity: 0.40;
    pointer-events: auto;
    z-index: 1;
}

/* ---- DERECHA ---- */
.anuncio-card[data-offset="1"] {
    transform: translate(calc(-50% + 54%), -50%) scale(0.80);
    opacity: 0.40;
    pointer-events: auto;
    z-index: 1;
}

/* ---- Imagen — ocupa exactamente el card ---- */
.anuncio-img {
    position: absolute;
    inset: 0;
    width: 100%;
    height: 100%;
    object-fit: cover;
    object-position: center;
    display: block;
    transition: transform 0.6s ease;
    pointer-events: none;
}

.anuncio-card[data-offset="0"]:hover .anuncio-img {
    transform: scale(1.05);
}

/* ---- Overlay texto — solo en card activa ---- */
.anuncio-overlay {
    position: absolute;
    bottom: 0; left: 0; right: 0;
    background: linear-gradient(
        to top,
        rgba(0, 8, 20, 0.92) 0%,
        rgba(0, 8, 20, 0.50) 50%,
        transparent 100%
    );
    padding: 44px 24px 20px;
    opacity: 0;
    transform: translateY(6px);
    transition: opacity 0.4s ease, transform 0.4s ease;
    pointer-events: none;
    z-index: 1;
}

.anuncio-card[data-offset="0"] .anuncio-overlay {
    opacity: 1;
    transform: translateY(0);
    pointer-events: auto;
}

.anuncio-overlay-title {
    font-size: 1.05rem;
    font-weight: 700;
    color: #ffffff;
    margin: 0 0 12px;
    text-shadow: 0 2px 8px rgba(0,0,0,0.7);
    line-height: 1.35;
}

.anuncio-overlay-cta {
    display: inline-block;
    background: linear-gradient(135deg, #ffc300, #ffd60a);
    color: #000814;
    font-size: 0.76rem;
    font-weight: 800;
    padding: 8px 20px;
    border-radius: 30px;
    text-decoration: none;
    letter-spacing: 0.3px;
    transition: filter 0.25s, transform 0.25s;
}
.anuncio-overlay-cta:hover {
    filter: brightness(1.1);
    transform: translateY(-2px);
}

/* ---- Controles ---- */
.anuncios-controls {
    display: flex;
    justify-content: center;
    align-items: center;
    gap: 14px;
    margin-top: 18px;
}

.anuncios-arrow {
    width: 38px; height: 38px;
    border: 1px solid rgba(255, 195, 0, 0.32);
    border-radius: 50%;
    background: rgba(0, 8, 20, 0.55);
    color: #ffc300;
    font-size: 1.15rem;
    display: flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
    transition: background 0.25s, border-color 0.25s, transform 0.2s;
    padding: 0; line-height: 1;
}
.anuncios-arrow:hover {
    background: rgba(255, 195, 0, 0.15);
    border-color: #ffc300;
    transform: scale(1.12);
}

.anuncios-dots { display: flex; gap: 8px; align-items: center; }

.anuncio-dot {
    width: 7px; height: 7px;
    border-radius: 50%;
    background: rgba(255, 195, 0, 0.28);
    border: none; padding: 0;
    cursor: pointer;
    transition: background 0.3s, transform 0.3s;
}
.anuncio-dot.is-active {
    background: #ffc300;
    transform: scale(1.5);
}

/* Barra de progreso */
.anuncios-progress {
    width: 0%;
    height: 2px;
    background: linear-gradient(90deg, #ffc300, #ffd60a);
    border-radius: 2px;
    max-width: 110px;
}

/* ---- Responsive ---- */
@media (max-width: 900px) {
    .anuncio-card { width: 64%; }
    .anuncio-card[data-offset="-1"] {
        transform: translate(calc(-50% - 56%), -50%) scale(0.76);
    }
    .anuncio-card[data-offset="1"] {
        transform: translate(calc(-50% + 56%), -50%) scale(0.76);
    }
}

@media (max-width: 600px) {
    .anuncios-track { height: 220px; }
    .anuncio-card   { height: 200px; width: 88%; }

    /* Una sola imagen en móvil */
    .anuncio-card[data-offset="-1"],
    .anuncio-card[data-offset="1"] {
        opacity: 0;
        pointer-events: none;
    }
    .anuncio-card[data-offset="0"] { width: 90%; }

    .anuncio-overlay-title { font-size: 0.92rem; }
    .anuncios-progress { display: none; }
}
</style>

<section class="anuncios-section" aria-label="Galería de anuncios">

    <div class="anuncios-track" id="anunciosTrack">
        <?php foreach ($anuncios as $i => $a): ?>
        <div class="anuncio-card" data-index="<?= $i ?>">
            <img
                src="<?= htmlspecialchars($a['img']) ?>"
                alt="<?= htmlspecialchars($a['alt']) ?>"
                class="anuncio-img"
                loading="<?= $i === 0 ? 'eager' : 'lazy' ?>"
                draggable="false"
            />
            <div class="anuncio-overlay">
                <p class="anuncio-overlay-title"><?= $a['titulo'] ?></p>
                <a href="<?= htmlspecialchars($a['href']) ?>" class="anuncio-overlay-cta"><?= $a['cta'] ?> &rarr;</a>
            </div>
        </div>
        <?php endforeach; ?>
    </div>

    <div class="anuncios-controls" aria-label="Controles del carrusel">
        <button class="anuncios-arrow" id="anunciosPrev" aria-label="Anterior">&#8249;</button>

        <div class="anuncios-dots" role="tablist">
            <?php foreach ($anuncios as $i => $a): ?>
            <button class="anuncio-dot <?= $i === 0 ? 'is-active' : '' ?>"
                    role="tab"
                    aria-label="Anuncio <?= $i + 1 ?>"
                    data-goto="<?= $i ?>"></button>
            <?php endforeach; ?>
        </div>

        <div class="anuncios-progress" id="anunciosProgress"></div>

        <button class="anuncios-arrow" id="anunciosNext" aria-label="Siguiente">&#8250;</button>
    </div>

</section>

<script>
(function () {

    var INTERVAL = 4500;
    var track    = document.getElementById('anunciosTrack');
    var cards    = Array.from(track.querySelectorAll('.anuncio-card'));
    var dots     = Array.from(document.querySelectorAll('.anuncio-dot'));
    var progress = document.getElementById('anunciosProgress');
    var total    = cards.length;
    var current  = 0;
    var timer    = null;
    var dragX    = 0;
    var dragging = false;

    function render() {
        cards.forEach(function (card, i) {
            var offset = i - current;
            if (offset >  Math.floor(total / 2)) offset -= total;
            if (offset < -Math.floor(total / 2)) offset += total;
            if (Math.abs(offset) <= 1) {
                card.setAttribute('data-offset', offset);
            } else {
                card.removeAttribute('data-offset');
            }
        });
        dots.forEach(function (dot, i) {
            dot.classList.toggle('is-active', i === current);
        });
    }

    function goTo(index) {
        current = ((index % total) + total) % total;
        render();
    }

    function next() { goTo(current + 1); }
    function prev() { goTo(current - 1); }

    function startProgress() {
        if (!progress) return;
        progress.style.transition = 'none';
        progress.style.width = '0%';
        requestAnimationFrame(function () {
            requestAnimationFrame(function () {
                progress.style.transition = 'width ' + INTERVAL + 'ms linear';
                progress.style.width = '100%';
            });
        });
    }

    function startAuto() {
        clearInterval(timer);
        startProgress();
        timer = setInterval(function () { next(); startProgress(); }, INTERVAL);
    }

    function stopAuto() {
        clearInterval(timer);
        if (progress) { progress.style.transition = 'none'; progress.style.width = '0%'; }
    }

    document.getElementById('anunciosPrev').addEventListener('click', function () { prev(); startAuto(); });
    document.getElementById('anunciosNext').addEventListener('click', function () { next(); startAuto(); });

    dots.forEach(function (dot) {
        dot.addEventListener('click', function () {
            goTo(parseInt(this.dataset.goto, 10)); startAuto();
        });
    });

    cards.forEach(function (card, i) {
        card.addEventListener('click', function () {
            if (i !== current) { goTo(i); startAuto(); }
        });
    });

    track.addEventListener('mouseenter', stopAuto);
    track.addEventListener('mouseleave', startAuto);

    track.addEventListener('pointerdown', function (e) {
        dragging = true; dragX = e.clientX;
        track.setPointerCapture(e.pointerId);
        stopAuto();
    });
    track.addEventListener('pointerup', function (e) {
        if (!dragging) return;
        dragging = false;
        var diff = e.clientX - dragX;
        if (Math.abs(diff) > 45) { diff < 0 ? next() : prev(); }
        startAuto();
    });

    document.addEventListener('keydown', function (e) {
        if (e.key === 'ArrowRight') { next(); startAuto(); }
        if (e.key === 'ArrowLeft')  { prev(); startAuto(); }
    });

    render();
    startAuto();

}());
</script>
