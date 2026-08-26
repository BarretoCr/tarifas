function mostrarFormulario() {
  const destino = document.getElementById("destino").value;
  const formularioUrbano = document.getElementById("formularioUrbano");
  const formularioMetro = document.getElementById("formularioMetropolitano");
  const formularioNacional = document.getElementById("formularioNacional");
  const resultado = document.getElementById("resultado");

  formularioUrbano.classList.add("oculto");
  formularioMetro.classList.add("oculto");
  formularioNacional.classList.add("oculto");
  resultado.innerHTML = "";

  if (destino === "urbano") {
    formularioUrbano.classList.remove("oculto");
  } else if (destino === "metropolitano") {
    formularioMetro.classList.remove("oculto");
  } else if (destino === "nacional") {
    formularioNacional.classList.remove("oculto");
  }
}


function calcularTarifaUrbano() {
  const peso = parseFloat(document.getElementById("peso").value);
  const zona = parseInt(document.getElementById("zona").value);
  const resultado = document.getElementById("resultado");

  if (isNaN(peso) || peso <= 0) {
    resultado.innerHTML = "❗ Ingresa un peso válido.";
    return;
  }

  let tarifaBase = 0;
  let adicional = 0;

  switch (zona) {
    case 0:
      tarifaBase = 17784;
      adicional = 28;
      break;

    case 1:
      tarifaBase = 27641;
      adicional = 33;
      break;

    case 2:
      tarifaBase = 41113;
      adicional = 43;
      break;

    case 3:
      tarifaBase = 48888;
      adicional = 54;
      break;

    default:
      resultado.innerHTML = "❗ Zona no válida.";
      return;
  }

  let total = tarifaBase;

  if (peso > 750) {
    total += (peso - 750) * adicional;
  }

  resultado.innerHTML =
    `✅ Tarifa Urbana: $${total.toLocaleString("es-CO", {
      maximumFractionDigits: 0
    })}`;
}


/* ============================================================
   TARIFAS METROPOLITANAS
   ============================================================ */

function calcularTarifaMetropolitano() {
  const destinoMetro = document.getElementById("metroDestino").value;
  const pesoMetro = parseFloat(document.getElementById("pesoMetro").value);
  const resultado = document.getElementById("resultado");

  if (isNaN(pesoMetro) || pesoMetro <= 0) {
    resultado.innerHTML = "❗ Ingresa un peso válido.";
    return;
  }

  const tarifasMetro = {

    "NEIVA": {
      base: 49023,
      adicional: 134
    },

    "EL TRIUNFO OCCIDENTE": {
      base: 57038,
      adicional: 78
    },

    "FORTALECILLA": {
      base: 57038,
      adicional: 78
    },

    "LA ULLOA": {
      base: 56211,
      adicional: 78
    },

    "CAGUAN": {
      base: 53744,
      adicional: 78
    },

    "AIPE": {
      base: 113337,
      adicional: 78
    },

    "BARAYA": {
      base: 63173,
      adicional: 78
    },

    "CAMPOALEGRE": {
      base: 113337,
      adicional: 78
    },

    "PALERMO": {
      base: 88182,
      adicional: 78
    },

    "EL JUNCAL": {
      base: 54688,
      adicional: 78
    },

    "RIVERA": {
      base: 88182,
      adicional: 78
    },

    "VILLAVIEJA": {
      base: 88182,
      adicional: 78
    },

    /*
     * TELLO, SAN ANDRES TELLO y SAN ANTONIO
     * no aparecen en la nueva tabla metropolitana.
     * Se conservan las tarifas antiguas.
     */

    "TELLO": {
      base: 41085,
      adicional: 51
    },

    "SAN ANDRES TELLO": {
      base: 113916,
      adicional: 63
    },

    "SAN ANTONIO": {
      base: 113916,
      adicional: 63
    },

    /*
     * Alias para evitar problemas si el HTML
     * todavía utiliza los nombres anteriores.
     */

    "FORTALECILLAS": {
      base: 57038,
      adicional: 78
    },

    "LAULLOA": {
      base: 56211,
      adicional: 78
    },

    "TRIUNFO": {
      base: 57038,
      adicional: 78
    }
  };

  if (!tarifasMetro[destinoMetro]) {
    resultado.innerHTML =
      "❗ Destino metropolitano no válido.";
    return;
  }

  const tarifa = tarifasMetro[destinoMetro];

  let total = tarifa.base;

  if (pesoMetro > 1000) {
    total += (pesoMetro - 1000) * tarifa.adicional;
  }

  resultado.innerHTML =
    `✅ Tarifa Metropolitano para ${destinoMetro}: $${total.toLocaleString("es-CO", {
      maximumFractionDigits: 0
    })}`;
}


/* ============================================================
   TARIFAS NACIONALES
   ============================================================ */

function calcularTarifaNacional() {

  const destino = document.getElementById("nacionalDestino").value;
  const tipoVehiculo = document.getElementById("tipoVehiculo").value;
  const resultado = document.getElementById("resultado");

  const tarifasNacional = {

    "FLORENCIA": {
      "1.5": 790459,
      "2": 811169,
      "3.5": 873297,
      "4.5": 914718,
      "7": 578798
    },

    "GARZON": {
      "2": 541885,
      "3.5": 337851,
      "4.5": 440446
    },

    "LA PLATA": {
      "1.5": 593906,
      "2": 334549,
      "3.5": 494420,
      "4.5": 658696
    },

    "PITALITO": {
      "1.5": 414974,
      "2": 414974,
      "3.5": 684559,
      "4.5": 819350
    },

    "YAGUARA": {
      "1.5": 128601,
      "2": 166217,
      "3.5": 279067,
      "4.5": 354300
    },

    "ACEVEDO": {
      "1.5": 370448,
      "2": 431225,
      "3.5": 613560,
      "4.5": 735116,
      "10": 1360444
    },

    "AGRADO": {
      "1.5": 280939,
      "2": 332419,
      "3.5": 486867,
      "4.5": 589834
    },

    "ALGECIRAS": {
      "1.5": 130890,
      "2": 166644,
      "3.5": 273898,
      "4.5": 345402,
      "7": 547796
    },

    "ALPUJARRA": {
      "1.5": 290227,
      "2": 305958,
      "3.5": 353150,
      "4.5": 384611
    },

    "ALTAMIRA": {
      "1.5": 294493,
      "2": 347407,
      "3.5": 506145,
      "4.5": 611968
    },

    "BOGOTA": {
      "4.5": 1340163,
      "34": 3931984
    },

    "CALI": {
      "1.5": 2198208,
      "2": 2198208,
      "4.5": 2747762,
      "10": 4121642
    },

    "COLOMBIA": {
      "1.5": 222269,
      "2": 267315,
      "3.5": 402458,
      "4.5": 492553
    },

    "EL PATA": {
      "1.5": 249053,
      "2": 264785,
      "3.5": 311976,
      "4.5": 343437
    },

    "ELIAS": {
      "1.5": 347067,
      "2": 404986,
      "3.5": 578737,
      "4.5": 694574
    },

    "GIGANTE": {
      "1.5": 601000,
      "2": 414974,
      "3.5": 684559,
      "4.5": 819350
    },

    "GIRARDOT": {
      "1.5": 414974,
      "4.5": 736620
    },

    "GUADALUPE": {
      "1.5": 128601,
      "2": 166217,
      "3.5": 279067,
      "4.5": 354300
    },

    "HOBO": {
      "1.5": 181245,
      "2": 196975,
      "3.5": 244168,
      "4.5": 275631
    },

    "IBAGUE": {
      "1.5": 644149
    },

    "IQUIRA": {
      "1.5": 155424,
      "2": 193321,
      "3.5": 307011,
      "4.5": 382804
    },

    "ISNOS": {
      "1.5": 459959,
      "2": 530031,
      "3.5": 740254,
      "4.5": 880400
    },

    "LA ARGENTINA": {
      "1.5": 315292,
      "2": 370351,
      "3.5": 535523,
      "4.5": 645638
    },

    "MOCOA": {
      "1.5": 1113717,
      "2": 1129448,
      "3.5": 1176641,
      "4.5": 1208103
    },

    "NATAGA": {
      "1.5": 252893,
      "2": 301515,
      "3.5": 447382,
      "4.5": 544626
    },

    "NATAGAIMA": {
      "2": 295608,
      "4.5": 518646,
      "10": 1009329
    },

    "OPORAPA": {
      "1.5": 410399,
      "2": 474754,
      "3.5": 667812,
      "4.5": 796519
    },

    "PAICOL": {
      "1.5": 229513,
      "2": 275276,
      "3.5": 412561,
      "4.5": 504086
    },

    "PAICOL - VEREDA EL CARMEN": {
      "2": 432456,
      "4.5": 936543
    },

    "PALESTINA": {
      "1.5": 413914,
      "2": 478983,
      "3.5": 674186,
      "4.5": 804323
    },

    "PALMIRA": {
      "1.5": 1113978
    },

    "PEREIRA": {
      "1.5": 1057248
    },

    "PITAL": {
      "1.5": 289116,
      "2": 341311,
      "3.5": 497903,
      "4.5": 602300
    },

    "PUERTO ASIS": {
      "2": 1182432,
      "4.5": 1550611,
      "10": 2129177
    },

    "SALADO BLANCO": {
      "1.5": 376045,
      "2": 436821,
      "3.5": 619156,
      "4.5": 740712
    },

    "SAN AGUSTIN": {
      "1.5": 456446,
      "2": 525806,
      "3.5": 733881,
      "4.5": 872598
    },

    "SAN ANDRES DE TELLO": {
      "1.5": 168988,
      "2": 206083,
      "3.5": 317367,
      "4.5": 391556
    },

    "SAN ANTONIO": {
      "1.5": 168988,
      "2": 206083,
      "3.5": 317367,
      "4.5": 391556
    },

    "SAN VICENTE DEL CAGUAN": {
      "2": 1131832,
      "4.5": 1997352,
      "10": 2396822
    },

    "SANAGUSTIN": {
      "2": 456446
    },

    "SANTAMARIA": {
      "1.5": 126446,
      "2": 161482,
      "3.5": 266594,
      "4.5": 336667
    },

    "SANTANDER DE QUILICHAO": {
      "4.5": 1134605
    },

    "SUAZA": {
      "1.5": 319023,
      "2": 374081,
      "3.5": 539256,
      "4.5": 649370
    },

    "TARQUI": {
      "1.5": 317160,
      "2": 372216,
      "3.5": 537389,
      "4.5": 647506
    },

    "TERUEL": {
      "1.5": 123647,
      "2": 158685,
      "3.5": 263796,
      "4.5": 333870
    },

    "TESALIA": {
      "1.5": 204981,
      "2": 248599,
      "3.5": 379452,
      "4.5": 466686
    },

    "TIMANA": {
      "1.5": 328848,
      "2": 385336,
      "3.5": 554799,
      "4.5": 667775
    }
  };


  if (!tarifasNacional[destino] ||
      !tarifasNacional[destino][tipoVehiculo]) {

    resultado.innerHTML =
      "❗ Combinación de destino y tipo de vehículo no válida.";

    return;
  }

  const tarifa = tarifasNacional[destino][tipoVehiculo];

  resultado.innerHTML =
    `✅ Tarifa Nacional para ${destino} con vehículo tipo ${tipoVehiculo}: $${tarifa.toLocaleString("es-CO")}`;
}
