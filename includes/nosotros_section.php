<!-- NOSOTROS -->
<section id="nosotros" class="nosotros-section">
    <!-- Partículas flotantes -->
    <div class="particle"></div>
    <div class="particle"></div>
    <div class="particle"></div>
    
    <div class="nosotros-container">
        <!-- Texto a la izquierda -->
        <div class="nosotros-texto">
            <h2 style="color: #ffffff;">Conoce sobre nosotros</h2>
            <p style="color: #ffffff;">
                Somos una agencia de carga que brinda todos los servicios logísticos de fletes y transportes para embarques hacia Perú.
                Llevamos a trabajar con una filosofía de excelencia en el servicio y con un sistema de planeamiento y capacidad operativa
                para obtener decisiones puntuales en todas las operaciones de comercio internacional.
            </p>
            <a href="docs/brochure_ifast.pdf" class="btn-linea" download>
                <i class="fas fa-download" style="margin-right: 8px;"></i>
                Conoce más de nosotros
            </a>
        </div>

        <!-- Imagen a la derecha -->
        <div class="nosotros-img">
            <img src="img/nosotros/nosotros6.jpeg" alt="Equipo IFAST" />
        </div>
    </div>

    <!-- Galería filmstrip -->
    <div class="nosotros-galeria">
        <div class="nos-galeria-eyebrow">
            <span>Nuestro equipo &amp; instalaciones</span>
        </div>
        <div class="nos-carousel-wrapper">
            <button class="nos-carousel-arrow" id="nosPrev" aria-label="Anterior">&#8249;</button>
            <div class="nos-carousel-viewport">
                <div class="nos-carousel-track" id="nosTrack">
                    <div class="nos-foto-card">
                        <img src="img/nosotros/nosotros.jpeg"  alt="Equipo IFAST" loading="lazy" />
                        <div class="nos-foto-overlay"><span>Nuestro equipo</span></div>
                    </div>
                    <div class="nos-foto-card">
                        <img src="img/nosotros/nostros2.jpeg" alt="Equipo IFAST" loading="lazy" />
                        <div class="nos-foto-overlay"><span>Equipo iFAST</span></div>
                    </div>
                    <div class="nos-foto-card">
                        <img src="img/nosotros/nosotros3.jpeg" alt="Instalaciones IFAST" loading="lazy" />
                        <div class="nos-foto-overlay"><span>Instalaciones</span></div>
                    </div>
                    <div class="nos-foto-card">
                        <img src="img/nosotros/nosotros4.jpeg" alt="Almacén IFAST" loading="lazy" />
                        <div class="nos-foto-overlay"><span>Almacén</span></div>
                    </div>
                    <div class="nos-foto-card">
                        <img src="img/nosotros/nosotros5.jpeg" alt="Operaciones IFAST" loading="lazy" />
                        <div class="nos-foto-overlay"><span>Operaciones</span></div>
                    </div>
                </div>
            </div>
            <button class="nos-carousel-arrow" id="nosNext" aria-label="Siguiente">&#8250;</button>
        </div>
        <div class="nos-carousel-dots">
            <button class="nos-dot is-active" data-index="0"></button>
            <button class="nos-dot" data-index="1"></button>
            <button class="nos-dot" data-index="2"></button>
            <button class="nos-dot" data-index="3"></button>
            <button class="nos-dot" data-index="4"></button>
        </div>
    </div>
</section>

<style>
/* Sección Nosotros */
.nosotros-section {
    width: 100%;
    min-height: 50vh;
    padding: 80px 0;
    background: transparent;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    position: relative;
    z-index: 0;
    overflow: hidden;
}

/* Animación de fondo flotante */
.nosotros-section::before {
    content: '';
    position: absolute;
    top: -50%;
    left: -50%;
    width: 200%;
    height: 200%;
    background: radial-gradient(circle, rgba(255, 255, 255, 0.1) 1px, transparent 1px);
    background-size: 50px 50px;
    animation: float-pattern 20s linear infinite;
    z-index: 1;
}

@keyframes float-pattern {
    0% { transform: translateX(-50px) translateY(-50px); }
    100% { transform: translateX(0) translateY(0); }
}

.nosotros-container {
    max-width: 1200px;
    width: 100%;
    padding: 0 20px;
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 60px;
    align-items: center;
    position: relative;
    z-index: 2;
    min-width: 0;
}

.nosotros-container > * {
    min-width: 0;
}

/* Texto lado izquierdo */
.nosotros-texto {
    opacity: 0;
    transform: translateX(-100px);
    animation: slideInLeft 1s ease-out 0.3s forwards;
}

.nosotros-texto h2 {
    font-size: 2.8rem;
    font-weight: 700;
    color: #ffffff !important;
    margin-bottom: 25px;
    line-height: 1.2;
    opacity: 0;
    transform: translateY(-30px);
    animation: fadeInUp 0.8s ease-out 0.6s forwards;
    position: relative;
}

/* Efecto de subrayado animado */
.nosotros-texto h2::after {
    content: '';
    position: absolute;
    bottom: -10px;
    left: 0;
    width: 0;
    height: 4px;
    background: linear-gradient(90deg, #FFC300, #FFD60A);
    border-radius: 2px;
    animation: expandLine 1s ease-out 1.2s forwards;
}

@keyframes expandLine {
    to { width: 60%; }
}

.nosotros-texto p {
    font-size: 1.1rem;
    line-height: 1.8;
    color: #ffffff !important;
    margin-bottom: 35px;
    opacity: 0;
    transform: translateY(20px);
    animation: fadeInUp 0.8s ease-out 0.9s forwards;
    text-align: justify;
}

/* Botón con animación */
.btn-linea {
    display: inline-flex;
    align-items: center;
    padding: 15px 30px;
    background: linear-gradient(45deg, #FFC300, #FFD60A);
    color: #000814;
    text-decoration: none;
    border-radius: 50px;
    font-weight: 600;
    font-size: 1rem;
    transition: all 0.3s ease;
    box-shadow: 0 5px 15px rgba(255, 214, 10, 0.3);
    opacity: 0;
    transform: translateY(20px);
    animation: fadeInUp 0.8s ease-out 1.2s forwards;
    position: relative;
    overflow: hidden;
}

.btn-linea::before {
    content: '';
    position: absolute;
    top: 0;
    left: -100%;
    width: 100%;
    height: 100%;
    background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.3), transparent);
    transition: left 0.5s ease;
}

.btn-linea:hover {
    transform: translateY(-3px);
    box-shadow: 0 8px 25px rgba(255, 214, 10, 0.5);
}

.btn-linea:hover::before {
    left: 100%;
}

.btn-linea i {
    margin-right: 8px;
    animation: bounce 2s ease-in-out infinite;
}

@keyframes bounce {
    0%, 100% { transform: translateY(0); }
    50% { transform: translateY(-3px); }
}

/* Imagen lado derecho */
.nosotros-img {
    position: relative;
    opacity: 0;
    transform: translateX(100px);
    animation: slideInRight 1s ease-out 0.6s forwards,
               nosotros-float 3.5s ease-in-out 1.7s infinite;
    min-width: 0;
    overflow: hidden;
    border-radius: 20px;
    padding: 3px;
    background: #001630;
}

@keyframes nosotros-float {
    0%, 100% { transform: translateY(0px); }
    50%       { transform: translateY(-12px); }
}

/* Borde giratorio — conic-gradient que rota sobre el padding de 3px */
.nosotros-img::before {
    content: '';
    position: absolute;
    width: 200%;
    height: 200%;
    top: -50%;
    left: -50%;
    background: conic-gradient(
        #ffc300 0deg,
        #ffd60a 90deg,
        rgba(0, 22, 48, 0) 180deg,
        rgba(0, 22, 48, 0) 270deg,
        #ffc300 360deg
    );
    animation: nos-border-spin 4s linear infinite;
    z-index: 0;
}

@keyframes nos-border-spin {
    to { transform: rotate(360deg); }
}

.nosotros-img img {
    position: relative;
    z-index: 1;
    width: 100%;
    height: auto;
    border-radius: 17px;
    display: block;
    transition: transform 0.3s ease;
}

.nosotros-img:hover img {
    transform: scale(1.03);
}

@keyframes float {
    0%, 100% { transform: translateY(0px); }
    50% { transform: translateY(-10px); }
}

/* Animaciones principales */
@keyframes slideInLeft {
    to {
        opacity: 1;
        transform: translateX(0);
    }
}

@keyframes slideInRight {
    to {
        opacity: 1;
        transform: translateX(0);
    }
}

@keyframes fadeInUp {
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

/* Partículas flotantes */
.particle {
    position: absolute;
    background: rgba(255, 214, 10, 0.6);
    border-radius: 50%;
    animation: floatParticle 8s ease-in-out infinite;
}

.particle:nth-child(1) {
    width: 8px;
    height: 8px;
    top: 20%;
    left: 10%;
    animation-delay: -2s;
}

.particle:nth-child(2) {
    width: 12px;
    height: 12px;
    top: 60%;
    left: 80%;
    animation-delay: -4s;
}

.particle:nth-child(3) {
    width: 6px;
    height: 6px;
    top: 80%;
    left: 20%;
    animation-delay: -6s;
}

@keyframes floatParticle {
    0%, 100% {
        transform: translateY(0px) rotate(0deg);
        opacity: 0.5;
    }
    50% {
        transform: translateY(-20px) rotate(180deg);
        opacity: 1;
    }
}

/* Responsive */
@media (max-width: 768px) {
    .nosotros-container {
        grid-template-columns: 1fr;
        gap: 40px;
        text-align: center;
    }

    .nosotros-texto {
        order: 2;
    }

    .nosotros-img {
        order: 1;
    }

    .nosotros-texto h2 {
        font-size: 2.2rem;
    }

    .nosotros-texto p {
        font-size: 1rem;
    }

    .btn-linea {
        padding: 12px 25px;
        font-size: 0.9rem;
    }
}

@media (max-width: 480px) {
    .nosotros-section {
        padding: 60px 0;
    }

    .nosotros-container {
        padding: 0 15px;
    }

    .nosotros-texto h2 {
        font-size: 1.8rem;
    }

    .nosotros-texto p {
        font-size: 0.9rem;
    }
}

/* ── Galería filmstrip ── */
.nosotros-galeria {
    max-width: 1200px;
    width: 100%;
    padding: 0 20px;
    margin-top: 52px;
    position: relative;
    z-index: 2;
}

.nos-galeria-eyebrow {
    display: flex;
    align-items: center;
    gap: 16px;
    margin-bottom: 22px;
}

.nos-galeria-eyebrow::before {
    content: '';
    flex: 1;
    height: 1px;
    background: linear-gradient(90deg, transparent, rgba(255, 195, 0, 0.38));
}

.nos-galeria-eyebrow::after {
    content: '';
    flex: 1;
    height: 1px;
    background: linear-gradient(90deg, rgba(255, 195, 0, 0.38), transparent);
}

.nos-galeria-eyebrow span {
    font-size: 0.72rem;
    font-weight: 700;
    letter-spacing: 2.8px;
    text-transform: uppercase;
    color: #ffc300;
    white-space: nowrap;
}

/* Wrapper flechas + viewport */
.nos-carousel-wrapper {
    display: flex;
    align-items: center;
    gap: 12px;
}

.nos-carousel-viewport {
    flex: 1;
    overflow: hidden;
    min-width: 0;
}

.nos-carousel-track {
    display: flex;
    gap: 14px;
    transition: transform 0.52s cubic-bezier(0.4, 0, 0.2, 1);
    will-change: transform;
}

/* Tarjeta — ancho calculado por JS */
.nos-foto-card {
    flex-shrink: 0;
    height: 260px;
    border-radius: 14px;
    overflow: hidden;
    border: 1px solid rgba(255, 195, 0, 0.15);
    cursor: pointer;
    box-shadow: 0 8px 28px rgba(0, 0, 0, 0.45);
    transition: border-color 0.35s ease, box-shadow 0.35s ease;
    position: relative;
}

.nos-foto-card:hover {
    border-color: rgba(255, 195, 0, 0.50);
    box-shadow: 0 12px 36px rgba(0, 0, 0, 0.6), 0 0 22px rgba(255, 195, 0, 0.12);
}

.nos-foto-card img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    object-position: center;
    display: block;
    transition: transform 0.55s ease;
    pointer-events: none;
    user-select: none;
}

.nos-foto-card:hover img {
    transform: scale(1.07);
}

.nos-foto-overlay {
    position: absolute;
    inset: 0;
    background: linear-gradient(
        to top,
        rgba(0, 8, 20, 0.88) 0%,
        rgba(0, 8, 20, 0.25) 45%,
        transparent 100%
    );
    display: flex;
    align-items: flex-end;
    padding: 14px 16px;
    opacity: 0;
    transition: opacity 0.35s ease;
}

.nos-foto-card:hover .nos-foto-overlay { opacity: 1; }

.nos-foto-overlay span {
    font-size: 0.83rem;
    font-weight: 700;
    color: #ffffff;
    letter-spacing: 0.4px;
    text-shadow: 0 1px 6px rgba(0, 0, 0, 0.9);
}

/* Flechas */
.nos-carousel-arrow {
    flex-shrink: 0;
    width: 40px;
    height: 40px;
    border: 1px solid rgba(255, 195, 0, 0.32);
    border-radius: 50%;
    background: rgba(0, 8, 20, 0.55);
    color: #ffc300;
    font-size: 1.4rem;
    display: flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
    transition: background 0.25s, border-color 0.25s, transform 0.2s, opacity 0.25s;
    padding: 0;
    line-height: 1;
}

.nos-carousel-arrow:hover {
    background: rgba(255, 195, 0, 0.15);
    border-color: #ffc300;
    transform: scale(1.12);
}

.nos-carousel-arrow:disabled {
    opacity: 0.28;
    cursor: default;
    transform: none;
    pointer-events: none;
}

/* Puntos */
.nos-carousel-dots {
    display: flex;
    justify-content: center;
    gap: 8px;
    margin-top: 18px;
}

.nos-dot {
    width: 7px;
    height: 7px;
    border-radius: 50%;
    background: rgba(255, 195, 0, 0.28);
    border: none;
    padding: 0;
    cursor: pointer;
    transition: background 0.3s, transform 0.3s;
}

.nos-dot.is-active {
    background: #ffc300;
    transform: scale(1.5);
}

@media (max-width: 600px) {
    .nosotros-galeria { padding: 0 15px; margin-top: 38px; }
    .nos-foto-card    { height: 200px; }
    .nos-carousel-arrow { width: 34px; height: 34px; font-size: 1.2rem; }
}
</style>

<script>
(function () {
    var GAP      = 14;
    var INTERVAL = 4000;

    var track    = document.getElementById('nosTrack');
    var viewport = document.querySelector('.nos-carousel-viewport');
    var cards    = Array.from(track.querySelectorAll('.nos-foto-card'));
    var dots     = Array.from(document.querySelectorAll('.nos-dot'));
    var prevBtn  = document.getElementById('nosPrev');
    var nextBtn  = document.getElementById('nosNext');
    var total    = cards.length;
    var current  = 0;
    var timer    = null;
    var visible  = 3;
    var cw       = 0; // card width en px

    function visibleCount() {
        return window.innerWidth <= 600 ? 1 : window.innerWidth <= 900 ? 2 : 3;
    }

    function maxCurrent() {
        return Math.max(0, total - visible);
    }

    function setup() {
        visible = visibleCount();
        var totalGaps = (visible - 1) * GAP;
        cw = (viewport.clientWidth - totalGaps) / visible;
        cards.forEach(function (c) { c.style.width = cw + 'px'; });
        current = Math.min(current, maxCurrent());
        render(true);
    }

    function render(skipAnim) {
        if (skipAnim) {
            track.style.transition = 'none';
            void track.offsetWidth; // reflow
            track.style.transition = '';
        }
        track.style.transform = 'translateX(-' + (current * (cw + GAP)) + 'px)';
        dots.forEach(function (d, i) { d.classList.toggle('is-active', i === current); });
        prevBtn.disabled = current === 0;
        nextBtn.disabled = current >= maxCurrent();
    }

    function goTo(i) {
        current = Math.max(0, Math.min(i, maxCurrent()));
        render(false);
    }

    function next() { goTo(current + 1); }
    function prev() { goTo(current - 1); }

    function startAuto() {
        clearInterval(timer);
        timer = setInterval(function () {
            goTo(current >= maxCurrent() ? 0 : current + 1);
        }, INTERVAL);
    }

    prevBtn.addEventListener('click', function () { prev(); startAuto(); });
    nextBtn.addEventListener('click', function () { next(); startAuto(); });

    dots.forEach(function (d, i) {
        d.addEventListener('click', function () { goTo(i); startAuto(); });
    });

    viewport.addEventListener('mouseenter', function () { clearInterval(timer); });
    viewport.addEventListener('mouseleave', startAuto);

    /* Drag / touch */
    var dragX = 0;
    track.addEventListener('pointerdown', function (e) {
        dragX = e.clientX;
        track.setPointerCapture(e.pointerId);
        clearInterval(timer);
    });
    track.addEventListener('pointerup', function (e) {
        var diff = e.clientX - dragX;
        if (Math.abs(diff) > 50) { diff < 0 ? next() : prev(); }
        startAuto();
    });

    window.addEventListener('resize', setup);

    setup();
    startAuto();
}());
</script>