
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Calculadora de Tarifas | Transporte & Logística</title>

    <link rel="stylesheet" href="estilos.css">

    <style>
        :root {
            --fondo: #081321;
            --panel: #112238;
            --panel2: #162b42;
            --azul: #0077b6;
            --cian: #00b4d8;
            --cian-claro: #5ee7ff;
            --blanco: #f4f9ff;
            --texto-secundario: #9db4c9;
            --borde: rgba(94, 231, 255, .15);
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            min-height: 100vh;
            font-family: "Segoe UI", Arial, sans-serif;
            color: var(--blanco);
            background:
                radial-gradient(circle at top right,
                    rgba(0,180,216,.13), transparent 35%),
                linear-gradient(135deg, #081321, #0d1b2a 55%, #101f35);
        }

        .app-wrapper {
            max-width: 1100px;
            margin: auto;
            padding: 35px 20px;
        }

        /* ENCABEZADO */

        .hero {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 30px;
            padding: 35px;
            border: 1px solid var(--borde);
            border-radius: 24px;
            background:
                linear-gradient(135deg,
                    rgba(16,42,67,.97),
                    rgba(8,19,33,.98));
            box-shadow: 0 20px 50px rgba(0,0,0,.25);
            position: relative;
            overflow: hidden;
        }

        .hero::after {
            content: "";
            position: absolute;
            width: 350px;
            height: 350px;
            border-radius: 50%;
            right: -140px;
            top: -150px;
            background: rgba(0,180,216,.08);
        }

        .hero-content {
            flex: 1;
            z-index: 1;
        }

        .tag {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            color: var(--cian-claro);
            font-size: 12px;
            letter-spacing: 2px;
            font-weight: 800;
            text-transform: uppercase;
            margin-bottom: 15px;
        }

        .hero h1 {
            font-size: clamp(28px, 5vw, 43px);
            text-align: left;
            margin: 0;
            line-height: 1.2;
            color: #ffffff;
        }

        .hero h1 span {
            color: var(--cian-claro);
        }

        .hero p {
            color: var(--texto-secundario);
            font-size: 15px;
            line-height: 1.7;
            margin-top: 15px;
            max-width: 560px;
        }

        .truck-logo {
            width: 310px;
            min-width: 220px;
            z-index: 1;
            filter: drop-shadow(0 12px 25px rgba(0,180,216,.15));
        }

        /* INFORMACIÓN */

        .features {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 15px;
            margin: 25px 0;
        }

        .feature {
            background: rgba(17,34,56,.85);
            border: 1px solid var(--borde);
            border-radius: 16px;
            padding: 18px;
            text-align: center;
        }

        .feature-icon {
            font-size: 25px;
            margin-bottom: 8px;
        }

        .feature h3 {
            margin: 5px 0;
            font-size: 14px;
            color: white;
        }

        .feature p {
            margin: 0;
            font-size: 12px;
            color: var(--texto-secundario);
        }

        /* PANEL PRINCIPAL */

        .main-panel {
            background: rgba(17,34,56,.96);
            border: 1px solid var(--borde);
            border-radius: 24px;
            padding: 30px;
            box-shadow: 0 15px 40px rgba(0,0,0,.2);
        }

        .panel-title {
            margin-bottom: 25px;
        }

        .panel-title h2 {
            text-align: left;
            margin: 0 0 8px;
            color: white;
            font-size: 23px;
        }

        .panel-title p {
            color: var(--texto-secundario);
            font-size: 14px;
            margin: 0;
        }

        label {
            color: #dbeaf8;
            font-weight: 600;
            font-size: 14px;
        }

        select,
        input {
            width: 100%;
            margin-top: 10px;
            padding: 14px;
            background-color: #0b192a !important;
            color: white !important;
            border: 1px solid rgba(94,231,255,.2) !important;
            border-radius: 12px !important;
            font-size: 15px;
            outline: none;
            transition: .2s;
        }

        select:focus,
        input:focus {
            border-color: var(--cian) !important;
            box-shadow: 0 0 0 3px rgba(0,180,216,.12);
        }

        select option {
            background: #0b192a;
            color: white;
        }

        .selector-principal {
            margin-bottom: 25px;
        }

        .formulario {
            display: block;
            background: linear-gradient(145deg, #162b42, #102238);
            padding: 25px;
            border: 1px solid rgba(94,231,255,.13);
            border-radius: 18px;
            margin-top: 20px;
        }

        .formulario.oculto {
            display: none !important;
        }

        .formulario h2 {
            text-align: left;
            color: var(--cian-claro);
            font-size: 19px;
            margin-top: 0;
            margin-bottom: 20px;
        }

        .formulario label {
            margin-top: 20px;
        }

        button {
            width: 100%;
            padding: 15px;
            border: none;
            border-radius: 12px;
            background: linear-gradient(135deg, #0077b6, #00b4d8);
            color: white;
            font-size: 16px;
            font-weight: 800;
            letter-spacing: .4px;
            cursor: pointer;
            transition: transform .2s, box-shadow .2s;
            box-shadow: 0 8px 20px rgba(0,119,182,.25);
        }

        button:hover {
            transform: translateY(-2px);
            box-shadow: 0 12px 25px rgba(0,180,216,.25);
        }

        /* RESULTADOS */

        #resultado {
            margin-top: 25px;
            font-weight: normal;
            font-size: 16px;
            text-align: center;
        }

        .resultado-card {
            background: linear-gradient(145deg, #102238, #0b192a);
            padding: 25px;
            border-radius: 18px;
            border: 1px solid rgba(0,180,216,.35);
            text-align: left;
            animation: aparecer .4s ease;
        }

        .resultado-card h3 {
            color: var(--cian-claro);
            text-align: center;
            margin: 0 0 20px;
            font-size: 21px;
        }

        .resultado-card p {
            line-height: 1.7;
            color: #e1edf7;
        }

        .resultado-card .valor-flete {
            background: rgba(0,180,216,.1);
            border: 1px solid rgba(0,180,216,.25);
            border-radius: 12px;
            padding: 18px;
            color: #5ee7ff;
            text-align: center;
            font-size: 23px;
            font-weight: 800;
        }

        .resultado-card small {
            display: block;
            color: var(--texto-secundario);
            text-align: center;
            margin-top: 15px;
        }

        @keyframes aparecer {
            from {
                opacity: 0;
                transform: translateY(10px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* PIE DE PÁGINA */

        .footer {
            text-align: center;
            padding: 25px 10px 10px;
            color: #7992a9;
            font-size: 12px;
        }

        .footer span {
            color: var(--cian-claro);
        }

        /* RESPONSIVE */

        @media (max-width: 760px) {
            .hero {
                flex-direction: column;
                text-align: center;
                padding: 25px;
            }

            .hero h1 {
                text-align: center;
            }

            .hero p {
                margin-left: auto;
                margin-right: auto;
            }

            .truck-logo {
                width: 250px;
            }

            .features {
                grid-template-columns: 1fr;
            }

            .main-panel {
                padding: 20px;
            }

            .formulario {
                padding: 18px;
            }
        }

        @media (max-width: 400px) {
            .app-wrapper {
                padding: 15px 10px;
            }

            .hero h1 {
                font-size: 27px;
            }
        }
    </style>
</head>

<body>

<div class="app-wrapper">

    <!-- =====================================================
         ENCABEZADO / LOGO
    ====================================================== -->

    <header class="hero">

        <div class="hero-content">

            <div class="tag">
                <span>●</span> SISTEMA DE TRANSPORTE
            </div>

            <h1>
                Calculadora de<br>
                <span>Tarifas Logísticas</span>
            </h1>

            <p>
                Herramienta de consulta para la liquidación de fletes,
                análisis de rutas y estimación de distancias por carretera
                desde Neiva, Huila.
            </p>

        </div>

        <!-- LOGO SVG CAMIÓN -->

        <svg class="truck-logo"
             viewBox="0 0 500 300"
             xmlns="http://www.w3.org/2000/svg"
             role="img"
             aria-label="Ilustración de un camión de transporte">

            <defs>
                <linearGradient id="truckBody" x1="0" x2="1">
                    <stop offset="0%" stop-color="#0077b6"/>
                    <stop offset="100%" stop-color="#00b4d8"/>
                </linearGradient>

                <linearGradient id="cabColor" x1="0" x2="1">
                    <stop offset="0%" stop-color="#00b4d8"/>
                    <stop offset="100%" stop-color="#5ee7ff"/>
                </linearGradient>
            </defs>

            <!-- SOMBRA -->

            <ellipse cx="250" cy="245" rx="205" ry="25"
                     fill="#020a13" opacity=".5"/>

            <!-- PLATAFORMA -->

            <rect x="35" y="170" width="280" height="60"
                  rx="8" fill="url(#truckBody)"/>

            <!-- CONTENEDOR -->

            <rect x="48" y="80" width="250" height="95"
                  rx="12" fill="url(#truckBody)"/>

            <path d="M65 95 H280 M65 115 H280 M65 135 H280 M65 155 H280"
                  stroke="#ffffff" stroke-width="3"
                  opacity=".15"/>

            <rect x="58" y="90" width="10" height="75"
                  fill="#ffffff" opacity=".2"/>

            <!-- CABINA -->

            <path d="M315 115
                     L370 115
                     L430 165
                     L430 225
                     L310 225
                     L310 145
                     Z"
                  fill="url(#cabColor)"/>

            <!-- VENTANA -->

            <path d="M330 130
                     L365 130
                     L402 165
                     L330 165
                     Z"
                  fill="#0d1b2a" opacity=".9"/>

            <path d="M367 130 L367 165"
                  stroke="#00b4d8" stroke-width="5"/>

            <!-- PARACHOQUES -->

            <rect x="420" y="200" width="20" height="20"
                  rx="4" fill="#dbeaf8"/>

            <!-- LUCES -->

            <rect x="426" y="176" width="12" height="18"
                  rx="3" fill="#ffe082"/>

            <!-- RUEDAS -->

            <g>
                <circle cx="115" cy="225" r="38" fill="#07111d"/>
                <circle cx="115" cy="225" r="23" fill="#62778a"/>
                <circle cx="115" cy="225" r="12" fill="#0d1b2a"/>
                <circle cx="115" cy="225" r="5" fill="#5ee7ff"/>
            </g>

            <g>
                <circle cx="285" cy="225" r="38" fill="#07111d"/>
                <circle cx="285" cy="225" r="23" fill="#62778a"/>
                <circle cx="285" cy="225" r="12" fill="#0d1b2a"/>
                <circle cx="285" cy="225" r="5" fill="#5ee7ff"/>
            </g>

            <g>
                <circle cx="385" cy="225" r="38" fill="#07111d"/>
                <circle cx="385" cy="225" r="23" fill="#62778a"/>
                <circle cx="385" cy="225" r="12" fill="#0d1b2a"/>
                <circle cx="385" cy="225" r="5" fill="#5ee7ff"/>
            </g>

            <!-- DETALLES -->

            <rect x="330" y="180" width="65" height="8"
                  rx="4" fill="#ffffff" opacity=".4"/>

            <path d="M35 170 H300"
                  stroke="#5ee7ff" stroke-width="4"/>

            <!-- RUTA DECORATIVA -->

            <path d="M40 270
                     C120 250 180 290 250 270
                     S380 250 460 270"
                  stroke="#00b4d8"
                  stroke-width="4"
                  stroke-dasharray="12 10"
                  fill="none"
                  opacity=".5"/>

        </svg>

    </header>


    <!-- =====================================================
         CARACTERÍSTICAS
    ====================================================== -->

    <section class="features">

        <div class="feature">
            <div class="feature-icon">🚚</div>
            <h3>Tarifas de transporte</h3>
            <p>Consulta y liquidación de fletes</p>
        </div>

        <div class="feature">
            <div class="feature-icon">🛣️</div>
            <h3>Distancias por carretera</h3>
            <p>Estimación de recorridos</p>
        </div>

        <div class="feature">
            <div class="feature-icon">📍</div>
            <h3>Origen Neiva</h3>
            <p>Referencia logística regional</p>
        </div>

    </section>


    <!-- =====================================================
         PANEL DE CÁLCULO
    ====================================================== -->

    <main class="main-panel">

        <div class="panel-title">

            <h2>📊 Panel de cálculo</h2>

            <p>
                Selecciona el tipo de servicio y configura
                los datos necesarios para calcular el flete.
            </p>

        </div>


        <!-- SELECCIÓN PRINCIPAL -->

        <div class="selector-principal">

            <label for="destino">
                Tipo de servicio:
            </label>

            <select id="destino" onchange="mostrarFormulario()">

                <option value="">
                    -- Selecciona el tipo de servicio --
                </option>

                <option value="urbano">
                    🏙️ Urbano
                </option>

                <option value="metropolitano">
                    🚛 Metropolitano
                </option>

                <option value="nacional">
                    🌎 Nacional
                </option>

            </select>

        </div>


        <!-- =================================================
             FORMULARIO URBANO
        ================================================== -->

        <div id="formularioUrbano" class="formulario oculto">

            <h2>🏙️ Tarifa Urbana</h2>

            <label for="peso">
                Peso de la carga (kg):
            </label>

            <input
                type="number"
                id="peso"
                min="0"
                step="0.01"
                placeholder="Ingrese el peso en kg"
                required
            >

            <label for="zona">
                Selecciona la zona:
            </label>

            <select id="zona">

                <option value="0">Zona 0</option>
                <option value="1">Zona 1</option>
                <option value="2">Zona 2</option>
                <option value="3">Zona 3</option>

            </select>

            <button onclick="calcularTarifaUrbano()">
                CALCULAR TARIFA URBANA
            </button>

        </div>


        <!-- =================================================
             FORMULARIO METROPOLITANO
        ================================================== -->

        <div id="formularioMetropolitano" class="formulario oculto">

            <h2>🚛 Tarifa Metropolitana</h2>

            <label for="metroDestino">
                Selecciona el destino:
            </label>

            <select id="metroDestino">

                <option value="">
                    -- Selecciona destino --
                </option>

                <option value="NEIVA">NEIVA</option>
                <option value="EL TRIUNFO OCCIDENTE">EL TRIUNFO OCCIDENTE</option>
                <option value="FORTALECILLA">FORTALECILLA</option>
                <option value="LA ULLOA">LA ULLOA</option>
                <option value="CAGUAN">CAGUAN</option>
                <option value="AIPE">AIPE</option>
                <option value="BARAYA">BARAYA</option>
                <option value="CAMPOALEGRE">CAMPOALEGRE</option>
                <option value="PALERMO">PALERMO</option>
                <option value="EL JUNCAL">EL JUNCAL</option>
                <option value="RIVERA">RIVERA</option>
                <option value="VILLAVIEJA">VILLAVIEJA</option>
                <option value="TELLO">TELLO</option>
                <option value="SAN ANDRES TELLO">SAN ANDRES TELLO</option>
                <option value="SAN ANTONIO">SAN ANTONIO</option>

            </select>

            <label for="pesoMetro">
                Peso de la carga (kg):
            </label>

            <input
                type="number"
                id="pesoMetro"
                min="0"
                step="0.01"
                placeholder="Ingrese el peso en kg"
                required
            >

            <button onclick="calcularTarifaMetropolitano()">
                CALCULAR TARIFA METROPOLITANA
            </button>

        </div>


        <!-- =================================================
             FORMULARIO NACIONAL
        ================================================== -->

        <div id="formularioNacional" class="formulario oculto">

            <h2>🌎 Tarifa Nacional</h2>

            <label for="nacionalDestino">
                Selecciona el destino:
            </label>

            <select id="nacionalDestino">

                <option value="">-- Selecciona destino --</option>

                <option value="ACEVEDO">ACEVEDO</option>
                <option value="AGRADO">AGRADO</option>
                <option value="ALGECIRAS">ALGECIRAS</option>
                <option value="ALPUJARRA">ALPUJARRA</option>
                <option value="ALTAMIRA">ALTAMIRA</option>
                <option value="BOGOTA">BOGOTA</option>
                <option value="CALI">CALI</option>
                <option value="COLOMBIA">COLOMBIA</option>
                <option value="EL PATA">EL PATA</option>
                <option value="ELIAS">ELIAS</option>
                <option value="FLORENCIA">FLORENCIA</option>
                <option value="GARZON">GARZON</option>
                <option value="GIGANTE">GIGANTE</option>
                <option value="GIRARDOT">GIRARDOT</option>
                <option value="GUADALUPE">GUADALUPE</option>
                <option value="HOBO">HOBO</option>
                <option value="IBAGUE">IBAGUE</option>
                <option value="IQUIRA">IQUIRA</option>
                <option value="ISNOS">ISNOS</option>
                <option value="LA ARGENTINA">LA ARGENTINA</option>
                <option value="LA PLATA">LA PLATA</option>
                <option value="MOCOA">MOCOA</option>
                <option value="NATAGA">NATAGA</option>
                <option value="NATAGAIMA">NATAGAIMA</option>
                <option value="OPORAPA">OPORAPA</option>
                <option value="PAICOL">PAICOL</option>
                <option value="PAICOL - VEREDA EL CARMEN">PAICOL - VEREDA EL CARMEN</option>
                <option value="PALESTINA">PALESTINA</option>
                <option value="PALMIRA">PALMIRA</option>
                <option value="PEREIRA">PEREIRA</option>
                <option value="PITAL">PITAL</option>
                <option value="PITALITO">PITALITO</option>
                <option value="PUERTO ASIS">PUERTO ASIS</option>
                <option value="SALADO BLANCO">SALADO BLANCO</option>
                <option value="SAN AGUSTIN">SAN AGUSTIN</option>
                <option value="SAN ANDRES DE TELLO">SAN ANDRES DE TELLO</option>
                <option value="SAN ANTONIO">SAN ANTONIO</option>
                <option value="SAN VICENTE DEL CAGUAN">SAN VICENTE DEL CAGUAN</option>
                <option value="SANAGUSTIN">SANAGUSTIN</option>
                <option value="SANTAMARIA">SANTAMARIA</option>
                <option value="SANTANDER DE QUILICHAO">SANTANDER DE QUILICHAO</option>
                <option value="SUAZA">SUAZA</option>
                <option value="TARQUI">TARQUI</option>
                <option value="TERUEL">TERUEL</option>
                <option value="TESALIA">TESALIA</option>
                <option value="TIMANA">TIMANA</option>
                <option value="YAGUARA">YAGUARA</option>

            </select>


            <label for="tipoVehiculo">
                Tipología del vehículo:
            </label>

            <select id="tipoVehiculo">

                <option value="1.5">1,5 toneladas</option>
                <option value="2">2 toneladas</option>
                <option value="3.5">3,5 toneladas</option>
                <option value="4.5">4,5 toneladas</option>
                <option value="7">7 toneladas</option>
                <option value="10">10 toneladas</option>
                <option value="34">34 toneladas</option>

            </select>

            <button onclick="calcularTarifaNacional()">
                CALCULAR TARIFA NACIONAL
            </button>

        </div>


        <!-- =================================================
             RESULTADO
        ================================================== -->

        <div id="resultado"></div>

    </main>


    <!-- =====================================================
         PIE DE PÁGINA
    ====================================================== -->

    <footer class="footer">

        <p>
            <span>TRANSPORTE & LOGÍSTICA</span>
            | Calculadora de tarifas y rutas
        </p>

        <p>
            Origen de referencia: Neiva, Huila, Colombia
        </p>

    </footer>

</div>

<script src="app.js"></script>

</body>
</html>
