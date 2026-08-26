<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Calculadora de Tarifas de Transporte</title>
  <link rel="stylesheet" href="estilos.css" />
</head>

<body>

  <div class="container">

    <h1>🚚 Calculadora de Tarifas</h1>

    <label for="destino">
      Selecciona el destino del vehículo:
    </label>

    <select id="destino" onchange="mostrarFormulario()">
      <option value="">-- Selecciona --</option>
      <option value="urbano">Urbano</option>
      <option value="metropolitano">Metropolitano</option>
      <option value="nacional">Nacional</option>
    </select>


    <!-- =====================================================
         FORMULARIO DESTINO URBANO
    ====================================================== -->

    <div id="formularioUrbano" class="formulario oculto">

      <h2>🏙️ Destino Urbano</h2>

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
      />

      <label for="zona">
        Selecciona la zona:
      </label>

      <select id="zona">

        <option value="0">
          Zona 0
        </option>

        <option value="1">
          Zona 1
        </option>

        <option value="2">
          Zona 2
        </option>

        <option value="3">
          Zona 3
        </option>

      </select>

      <button onclick="calcularTarifaUrbano()">
        Calcular Tarifa
      </button>

    </div>


    <!-- =====================================================
         FORMULARIO DESTINO METROPOLITANO
    ====================================================== -->

    <div id="formularioMetropolitano" class="formulario oculto">

      <h2>🚛 Destino Metropolitano</h2>

      <label for="metroDestino">
        Selecciona el destino metropolitano:
      </label>

      <select id="metroDestino">

        <option value="">
          -- Selecciona destino --
        </option>

        <!-- NUEVAS TARIFAS METROPOLITANAS -->

        <option value="NEIVA">
          NEIVA
        </option>

        <option value="EL TRIUNFO OCCIDENTE">
          EL TRIUNFO OCCIDENTE
        </option>

        <option value="FORTALECILLA">
          FORTALECILLA
        </option>

        <option value="LA ULLOA">
          LA ULLOA
        </option>

        <option value="CAGUAN">
          CAGUAN
        </option>

        <option value="AIPE">
          AIPE
        </option>

        <option value="BARAYA">
          BARAYA
        </option>

        <option value="CAMPOALEGRE">
          CAMPOALEGRE
        </option>

        <option value="PALERMO">
          PALERMO
        </option>

        <option value="EL JUNCAL">
          EL JUNCAL
        </option>

        <option value="RIVERA">
          RIVERA
        </option>

        <option value="VILLAVIEJA">
          VILLAVIEJA
        </option>


        <!-- DESTINOS QUE NO APARECEN
             EN LA NUEVA TABLA.
             SE CONSERVAN POR COMPATIBILIDAD -->

        <option value="TELLO">
          TELLO
        </option>

        <option value="SAN ANDRES TELLO">
          SAN ANDRES TELLO
        </option>

        <option value="SAN ANTONIO">
          SAN ANTONIO
        </option>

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
      />

      <button onclick="calcularTarifaMetropolitano()">
        Calcular Tarifa
      </button>

    </div>


    <!-- =====================================================
         FORMULARIO DESTINO NACIONAL
    ====================================================== -->

    <div id="formularioNacional" class="formulario oculto">

      <h2>🌎 Destino Nacional</h2>

      <label for="nacionalDestino">
        Selecciona el destino nacional:
      </label>

      <select id="nacionalDestino">

        <option value="">
          -- Selecciona destino --
        </option>

        <option value="ACEVEDO">
          ACEVEDO
        </option>

        <option value="AGRADO">
          AGRADO
        </option>

        <option value="ALGECIRAS">
          ALGECIRAS
        </option>

        <option value="ALPUJARRA">
          ALPUJARRA
        </option>

        <option value="ALTAMIRA">
          ALTAMIRA
        </option>

        <option value="BOGOTA">
          BOGOTA
        </option>

        <option value="CALI">
          CALI
        </option>

        <option value="COLOMBIA">
          COLOMBIA
        </option>

        <option value="EL PATA">
          EL PATA
        </option>

        <option value="ELIAS">
          ELIAS
        </option>

        <option value="FLORENCIA">
          FLORENCIA
        </option>

        <option value="GARZON">
          GARZON
        </option>

        <option value="GIGANTE">
          GIGANTE
        </option>

        <option value="GIRARDOT">
          GIRARDOT
        </option>

        <option value="GUADALUPE">
          GUADALUPE
        </option>

        <option value="HOBO">
          HOBO
        </option>

        <option value="IBAGUE">
          IBAGUE
        </option>

        <option value="IQUIRA">
          IQUIRA
        </option>

        <option value="ISNOS">
          ISNOS
        </option>

        <option value="LA ARGENTINA">
          LA ARGENTINA
        </option>

        <option value="LA PLATA">
          LA PLATA
        </option>

        <option value="MOCOA">
          MOCOA
        </option>

        <option value="NATAGA">
          NATAGA
        </option>

        <option value="NATAGAIMA">
          NATAGAIMA
        </option>

        <option value="OPORAPA">
          OPORAPA
        </option>

        <option value="PAICOL">
          PAICOL
        </option>

        <option value="PAICOL - VEREDA EL CARMEN">
          PAICOL - VEREDA EL CARMEN
        </option>

        <option value="PALESTINA">
          PALESTINA
        </option>

        <option value="PALMIRA">
          PALMIRA
        </option>

        <option value="PEREIRA">
          PEREIRA
        </option>

        <option value="PITAL">
          PITAL
        </option>

        <option value="PITALITO">
          PITALITO
        </option>

        <option value="PUERTO ASIS">
          PUERTO ASIS
        </option>

        <option value="SALADO BLANCO">
          SALADO BLANCO
        </option>

        <option value="SAN AGUSTIN">
          SAN AGUSTIN
        </option>

        <option value="SAN ANDRES DE TELLO">
          SAN ANDRES DE TELLO
        </option>

        <option value="SAN ANTONIO">
          SAN ANTONIO
        </option>

        <option value="SAN VICENTE DEL CAGUAN">
          SAN VICENTE DEL CAGUAN
        </option>

        <option value="SANAGUSTIN">
          SANAGUSTIN
        </option>

        <option value="SANTAMARIA">
          SANTAMARIA
        </option>

        <option value="SANTANDER DE QUILICHAO">
          SANTANDER DE QUILICHAO
        </option>

        <option value="SUAZA">
          SUAZA
        </option>

        <option value="TARQUI">
          TARQUI
        </option>

        <option value="TERUEL">
          TERUEL
        </option>

        <option value="TESALIA">
          TESALIA
        </option>

        <option value="TIMANA">
          TIMANA
        </option>

        <option value="YAGUARA">
          YAGUARA
        </option>

      </select>


      <label for="tipoVehiculo">
        Selecciona la tipología del vehículo:
      </label>

      <select id="tipoVehiculo">

        <option value="1.5">
          1,5
        </option>

        <option value="2">
          2
        </option>

        <option value="3.5">
          3,5
        </option>

        <option value="4.5">
          4,5
        </option>

        <option value="7">
          7
        </option>

        <option value="10">
          10
        </option>

        <option value="34">
          34
        </option>

      </select>


      <button onclick="calcularTarifaNacional()">
        Calcular Tarifa
      </button>

    </div>


    <!-- =====================================================
         RESULTADO
    ====================================================== -->

    <div id="resultado"></div>

  </div>


  <!-- =====================================================
       JAVASCRIPT
  ====================================================== -->

  <script src="app.js"></script>

</body>
</html>
