
    <style>
        /* ============================================
           NUESTROS SERVICIOS — Cards 3D Flip
           ============================================ */

        /* Override de .section para esta sección */
        .section {
            width: 100%;
            min-height: 20vh;
            padding: 40px 0;
            background: transparent;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            position: relative;
            overflow: hidden;
        }

        .section h2 {
            color: white;
            font-size: 1.8rem;
            font-weight: bold;
            margin-bottom: 15px;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        /* Grid contenedor */
        .card-container {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 25px;
            width: 100%;
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 20px;
        }

        /* ---- Flip Card wrapper ---- */
        .card-flip-wrapper {
            perspective: 1200px;
            width: 100%;
            height: 300px;
            cursor: pointer;
        }

        .card-flip-inner {
            width: 100%;
            height: 100%;
            position: relative;
            transform-style: preserve-3d;
            transition: transform 0.7s cubic-bezier(0.4, 0, 0.2, 1);
            border-radius: 14px;
        }

        .card-flip-wrapper:hover .card-flip-inner,
        .card-flip-wrapper.flipped .card-flip-inner {
            transform: rotateY(180deg);
        }

        /* Caras compartidas */
        .card-flip-front,
        .card-flip-back {
            position: absolute;
            width: 100%;
            height: 100%;
            backface-visibility: hidden;
            -webkit-backface-visibility: hidden;
            border-radius: 14px;
            overflow: hidden;
        }

        /* FRENTE — imagen */
        .card-flip-front {
            border: 1px solid #333;
        }

        .card-flip-front img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
            transition: transform 0.5s ease;
        }

        .card-flip-wrapper:hover .card-flip-front img {
            transform: scale(1.06);
        }

        .card-flip-overlay {
            position: absolute;
            bottom: 0;
            left: 0;
            right: 0;
            background: linear-gradient(transparent 0%, rgba(0, 8, 20, 0.88) 100%);
            padding: 32px 18px 18px;
        }

        .card-flip-overlay h3 {
            color: #ffc300;
            font-size: 0.95rem;
            font-weight: 700;
            margin: 0 0 5px 0;
            line-height: 1.3;
        }

        .card-flip-hint {
            color: rgba(255, 255, 255, 0.52);
            font-size: 0.72rem;
            letter-spacing: 0.4px;
        }

        /* REVERSO — descripción */
        .card-flip-back {
            background: linear-gradient(135deg, #001d3d 0%, #003566 100%);
            border: 1px solid rgba(255, 195, 0, 0.4);
            transform: rotateY(180deg);
            display: flex;
            flex-direction: column;
            justify-content: center;
            padding: 28px;
        }

        .card-flip-back h3 {
            color: #ffc300;
            font-size: 1rem;
            font-weight: 700;
            margin-bottom: 16px;
            line-height: 1.4;
        }

        .card-flip-back p {
            color: rgba(255, 255, 255, 0.85);
            font-size: 0.9rem;
            line-height: 1.65;
            text-align: justify;
        }

        /* ---- Card Aéreo Profesional ---- */
        .aereo-card {
            background: transparent;
            border-radius: 14px;
            padding: 30px;
            cursor: pointer;
            border: 1px solid #333;
            overflow: hidden;
            position: relative;
            display: flex;
            align-items: flex-start;
            gap: 30px;
            max-width: 900px;
            width: 95%;
            margin: 0 auto;
            transition: all 0.3s ease;
        }

        .aereo-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.4);
            border-color: #FFD60A;
        }

        .aereo-image {
            width: 45%;
            max-width: 480px;
            height: 200px;
            object-fit: cover;
            border-radius: 10px;
            flex-shrink: 0;
        }

        .aereo-content {
            flex: 1;
            display: flex;
            flex-direction: column;
            justify-content: flex-start;
        }

        .aereo-title {
            color: #FFD60A;
            font-size: 1.4rem;
            font-weight: bold;
            margin-bottom: 15px;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .aereo-description {
            max-height: 0;
            overflow: hidden;
            transition: max-height 0.4s ease-out;
        }

        .aereo-card:hover .aereo-description {
            max-height: 300px;
        }

        .aereo-description p {
            color: #ccc;
            font-size: 0.95rem;
            line-height: 1.6;
            opacity: 0;
            transition: opacity 0.3s ease 0.1s;
            text-align: justify;
        }

        .aereo-card:hover .aereo-description p {
            color: #ffffff;
            opacity: 1;
        }

        .aereo-card::after {
            content: "▼";
            position: absolute;
            right: 20px;
            top: 20px;
            color: #666;
            font-size: 0.9rem;
            transition: transform 0.3s ease, color 0.3s ease;
        }

        .aereo-card:hover::after {
            transform: rotate(180deg);
            color: #FFD60A;
        }

        /* ---- Responsive Tablets ---- */
        @media (max-width: 1024px) {
            .card-container {
                grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
                gap: 20px;
                padding: 0 15px;
            }
        }

        /* ---- Responsive Mobile ---- */
        @media (max-width: 768px) {
            .card-flip-wrapper {
                height: 260px;
            }

            .card-container {
                grid-template-columns: 1fr;
                padding: 0 15px;
            }

            .aereo-card {
                flex-direction: column;
                text-align: center;
                gap: 20px;
                padding: 20px;
                margin: 0 15px;
            }

            .aereo-image {
                width: 100%;
                max-width: 100%;
                height: 180px;
            }

            .aereo-title {
                font-size: 1.2rem;
            }

            .aereo-description p {
                text-align: left;
            }
        }

        /* ---- Responsive Small Mobile ---- */
        @media (max-width: 480px) {
            .card-flip-wrapper {
                height: 240px;
            }

            .card-flip-overlay h3 {
                font-size: 0.88rem;
            }

            .card-flip-back h3 {
                font-size: 0.92rem;
            }

            .card-flip-back p {
                font-size: 0.85rem;
            }

            .aereo-image {
                height: 160px;
            }

            .aereo-title {
                font-size: 1.1rem;
            }
        }
    </style>

    <section id="servicios" class="section">
        <h2 class="title-servicios" id="title-servicios">Nuestros Servicios</h2>
        <br>

        <div class="card-container">

            <!-- Card 1: Compra online -->
            <div class="card-flip-wrapper" onclick="this.classList.toggle('flipped')">
                <div class="card-flip-inner">
                    <div class="card-flip-front">
                        <img src="img/sobre_nosotros.webp" alt="Compra desde donde quieras">
                        <div class="card-flip-overlay">
                            <h3>🛒 Compra desde donde quieras</h3>
                            <div class="card-flip-hint">↻ Toca para conocer más</div>
                        </div>
                    </div>
                    <div class="card-flip-back">
                        <h3>"¿App o página? ¡Tú eliges dónde comprar, nosotros lo traemos!"</h3>
                        <p>No importa si compras desde una app móvil, una tienda online o tu navegador favorito. Con nuestra plataforma, tú decides cómo y dónde comprar, y nosotros nos encargamos del resto.</p>
                    </div>
                </div>
            </div>

            <!-- Card 2: Recibimos en USA -->
            <div class="card-flip-wrapper" onclick="this.classList.toggle('flipped')">
                <div class="card-flip-inner">
                    <div class="card-flip-front">
                        <img src="img/usa2.png" alt="Recibimos en USA">
                        <div class="card-flip-overlay">
                            <h3>📦 Te recibimos en Miami, USA</h3>
                            <div class="card-flip-hint">↻ Toca para conocer más</div>
                        </div>
                    </div>
                    <div class="card-flip-back">
                        <h3>📦 ¿Compraste online? ¡Nosotros lo recibimos por ti en USA!</h3>
                        <p>Compra en cualquier tienda del mundo y envíalo a nuestra dirección en Miami. Te ofrecemos seguimiento en tiempo real, control de paquetes y recepción segura.</p>
                    </div>
                </div>
            </div>

            <!-- Card 3: Entregamos en Perú -->
            <div class="card-flip-wrapper" onclick="this.classList.toggle('flipped')">
                <div class="card-flip-inner">
                    <div class="card-flip-front">
                        <img src="img/peru01.jpg" alt="Entregamos en Perú">
                        <div class="card-flip-overlay">
                            <h3>🚚 Entregamos en todo el Perú</h3>
                            <div class="card-flip-hint">↻ Toca para conocer más</div>
                        </div>
                    </div>
                    <div class="card-flip-back">
                        <h3>🚚 Recibe tus compras en cualquier parte del Perú</h3>
                        <p>Despachamos tus productos con total seguridad y rapidez, desde Lima hasta cualquier punto del país. Cobertura nacional, entrega confiable.</p>
                    </div>
                </div>
            </div>

        </div>
        <br><br>

        <div class="aereo-card">
            <img src="img/servicios.webp" alt="Aereo Profesional" class="aereo-image">
            <div class="aereo-content">
                <h3 class="aereo-title">SERVICIO AÉREO PROFESIONAL</h3>
                <div class="aereo-description">
                    <p>IFAST SHIPPING tiene a disposición una amplia red de agentes en distintas partes del mundo, así como en Estados Unidos, con capacidad para evaluar que sus mercancías cuenten con un espacio de reserva y lleguen a su punto de destino más rápido y en menor tiempo. Un servicio conveniente para el bien de usted y su negocio.</p>
                </div>
            </div>
        </div>
    </section>
