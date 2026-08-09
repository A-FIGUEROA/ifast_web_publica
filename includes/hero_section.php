<!-- SECTIONS -->
<section class="hero-section">

    <div class="hero-inner">
        <span class="hero-tag">&#10022; Logística internacional</span>

        <div class="hero-typewriter">
            <h1><span id="heroTypewriterText"></span><span class="hero-tw-cursor">|</span></h1>
        </div>

        <p class="hero-subtext">
            Servicios logísticos de fletes y transportes para embarques hacia Perú, con planeamiento y capacidad operativa en cada operación de comercio internacional.
        </p>

        <div class="hero-cta-row">
            <a href="#calculo-envio" class="hero-btn-primary">Cotiza tu envío</a>
            <a href="#nosotros" class="hero-btn-secondary">Conócenos</a>
        </div>

        <div class="hero-stats">
            <div class="hero-stat"><strong>+10</strong><span>Años de experiencia</span></div>
            <div class="hero-stat"><strong>USA &amp; China</strong><span>Origen de envíos</span></div>
            <div class="hero-stat"><strong>100%</strong><span>Proceso en línea</span></div>
        </div>
    </div>
</section>

<!-- STYLE -->
<style>
    .hero-section {
        position: relative;
        z-index: 0;
        min-height: 92vh;
        padding: 130px 30px 60px;
        background: transparent;
        display: flex;
        align-items: center;
        justify-content: center;
        overflow: hidden;
    }

    .hero-inner {
        max-width: 820px;
        width: 100%;
        text-align: center;
        color: #ffffff;
    }

    .hero-tag {
        display: inline-block;
        background: rgba(255, 198, 0, 0.1);
        border: 1px solid #ffd60a;
        color: #ffffff;
        font-size: .8rem;
        font-weight: 700;
        letter-spacing: 1.5px;
        text-transform: uppercase;
        padding: 7px 20px;
        border-radius: 30px;
        margin-bottom: 30px;
    }

    .hero-typewriter {
        min-height: 170px;
        display: flex;
        align-items: center;
        justify-content: center;
        margin-bottom: 26px;
    }

    .hero-typewriter h1 {
        font-size: clamp(2rem, 4.6vw, 3.4rem);
        font-weight: 800;
        line-height: 1.25;
        color: #ffffff;
    }

    #heroTypewriterText {
        background: linear-gradient(90deg, #ffc300, #ffd60a);
        -webkit-background-clip: text;
        background-clip: text;
        -webkit-text-fill-color: transparent;
    }

    .hero-tw-cursor {
        display: inline-block;
        margin-left: 3px;
        color: #ffd60a;
        animation: heroTwBlink 1s step-end infinite;
    }

    @keyframes heroTwBlink {
        0%, 50% { opacity: 1; }
        50.01%, 100% { opacity: 0; }
    }

    .hero-subtext {
        font-size: 1.1rem;
        color: rgba(255,255,255,.78);
        max-width: 560px;
        margin: 0 auto 38px;
        line-height: 1.6;
    }

    .hero-cta-row {
        display: flex;
        gap: 18px;
        justify-content: center;
        flex-wrap: wrap;
        margin-bottom: 50px;
    }

    .hero-btn-primary {
        background: linear-gradient(135deg, #ffc300, #ffd60a);
        color: #000814;
        font-weight: 800;
        padding: 16px 36px;
        border-radius: 50px;
        text-decoration: none;
        box-shadow: 0 10px 28px rgba(255,195,0,.35);
        transition: transform .3s;
    }
    .hero-btn-primary:hover { transform: translateY(-3px); }

    .hero-btn-secondary {
        background: transparent;
        color: #ffffff;
        font-weight: 700;
        padding: 16px 36px;
        border-radius: 50px;
        text-decoration: none;
        border: 2px solid #ffffff;
        transition: all .3s;
    }
    .hero-btn-secondary:hover { background: rgba(255,255,255,.12); }

    .hero-stats {
        display: flex;
        justify-content: center;
        gap: 50px;
        flex-wrap: wrap;
        border-top: 1px solid rgba(255,255,255,.18);
        padding-top: 30px;
    }

    .hero-stat strong {
        display: block;
        font-size: 1.7rem;
        background: linear-gradient(90deg, #ffc300, #ffd60a);
        -webkit-background-clip: text;
        background-clip: text;
        -webkit-text-fill-color: transparent;
        font-weight: 800;
    }
    .hero-stat span {
        font-size: .85rem;
        color: rgba(255,255,255,.65);
        text-transform: uppercase;
        letter-spacing: .5px;
    }

    @media (max-width: 600px) {
        .hero-section { padding: 110px 20px 50px; }
        .hero-stats { gap: 28px; }
    }
</style>

<!-- SCRIPT -->
<script>
    (function () {
        const phrases = [
            'Expertos en logística internacional',
            'Envíos desde USA y China a Perú',
            'Servicios logísticos de fletes y transportes'
        ];
        const el = document.getElementById('heroTypewriterText');
        let pIndex = 0, charIndex = 0, deleting = false;

        function tick() {
            const current = phrases[pIndex];
            if (!deleting) {
                charIndex++;
                el.textContent = current.slice(0, charIndex);
                if (charIndex === current.length) {
                    deleting = true;
                    setTimeout(tick, 1800);
                    return;
                }
            } else {
                charIndex--;
                el.textContent = current.slice(0, charIndex);
                if (charIndex === 0) {
                    deleting = false;
                    pIndex = (pIndex + 1) % phrases.length;
                }
            }
            setTimeout(tick, deleting ? 35 : 65);
        }
        tick();
    })();
</script>
