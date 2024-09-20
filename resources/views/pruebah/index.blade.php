<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Mostrar Puntos en el Mapa desde una Cadena de Texto</title>
  <link rel="stylesheet" href="https://unpkg.com/leaflet/dist/leaflet.css" />
  <style>
    #map {
      height: 650px;
    }
  </style>
</head>
<body>
  <div id="map"></div>

  <script src="https://unpkg.com/leaflet/dist/leaflet.js"></script>
  <script>
    // Inicializar el mapa
    var mymap = L.map('map').setView([7.06507, -73.14029], 13); // Coordenadas iniciales

    // Añadir el mapa base
    L.tileLayer('https://{s}.basemaps.cartocdn.com/light_all/{z}/{x}/{y}{r}.png', {
      attribution: ''
    }).addTo(mymap);

    // Variable con la cadena de texto
    // var puntos = "lat:7,1338116,lng:-73,1327483,placa:420TS&&&lat:6,01025,lng:-73,6743866,placa:AUTOHOR&&&lat:7,0652683,lng:-73,14062,placa:BE08SW&&&lat:7,16471,lng:-73,568105,placa:BE09SW";
    var puntos = @json($array);
    // Dividir la cadena en puntos
    var puntosArray = puntos.split("&&&");

    // Crear un icono personalizado
    var myIcon = L.icon({
      iconUrl: 'https://skala.sodeker.com/storage/imagenes/arrow3.png',
      iconSize: [32, 32], // Tamaño del icono en píxeles
      iconAnchor: [16, 32], // Punto de anclaje del icono (la punta del icono estará en esta posición)
      popupAnchor: [0, -32] // Punto de anclaje del cuadro emergente (la esquina superior izquierda del cuadro emergente estará en esta posición)
    });

    // Iterar sobre los puntos y agregar marcadores con el icono personalizado
    puntosArray.forEach(function(punto) {
      var coordenadas = punto.match(/lat:(.+),lng:(.+),placa:(.+)/);
      if (coordenadas) {
        var latitud = parseFloat(coordenadas[1].replace(',', '.'));
        var longitud = parseFloat(coordenadas[2].replace(',', '.'));
        var placa = coordenadas[3];
        
        // Añadir marcador al mapa
        L.marker([latitud, longitud], { icon: myIcon }).addTo(mymap).bindPopup('<b>Placa:</b> ' + placa);
      }
    });
  </script>
</body>
</html>




{{-- <!DOCTYPE html>
<html>
  <head>
    <title>Marcar Puntos en Google Maps</title>
    <script
      src="https://maps.googleapis.com/maps/api/js?key=AIzaSyBPXOvqphtFSUty95ooxNCjkGlehVEGWd4&callback=initMap"
      async
      defer
    ></script>
    <script>

      function initMap() {
        var datos = @json($array);
        var posicionesConDatos = datos.split("&&&");

        var marcadores = posicionesConDatos.map(function(posicionConDatos) {
          var partes = posicionConDatos.split(/[,:]/);
          console.warn(partes);
          var latitud = parseFloat(partes[1] + '.' + partes[2]);
          var longitud = parseFloat(partes[4] + '.' + partes[5]);
          var placa = partes[7];

          return {
            lat: isNaN(latitud) ? null : latitud,
            lng: isNaN(longitud) ? null : longitud,
            placa: placa
          };
        });

        console.warn(marcadores);

        var map = new google.maps.Map(document.getElementById("map"), {
          zoom: 12,
          center: marcadores[0] 
        });

        
        var estiloMapa = [
            {
                featureType: 'poi',
                elementType: 'labels',
                stylers: [{ visibility: 'off' }]
            },
            {
                featureType: 'transit',
                elementType: 'labels',
                stylers: [{ visibility: 'off' }]
            }
        ];

        map.setOptions({ styles: estiloMapa });

        var iconoPersonalizado = {
          url: 'https://skala.sodeker.com/storage/imagenes/arrow3.png',
          scaledSize: new google.maps.Size(30, 30),
        };

        marcadores.forEach(function(marcador, index) {
          if (!isNaN(marcador.lat) && !isNaN(marcador.lng)) {
            var marker = new google.maps.Marker({
              position: { lat: marcador.lat, lng: marcador.lng },
              map: map,
              title: "Placa: " + marcador.placa,
              icon: iconoPersonalizado,
              // label: {
              //     text: marcador.placa,
              //     color: 'red',
              //     fontWeight: 'bold',
              //   },
            });
          }

          // Crear la infoventana para mostrar la placa
          var infoWindow = new google.maps.InfoWindow({
            content: '<b>' + marcador.placa + '</b>'
          });

          // Agregar evento de clic al marcador para abrir la infoventana
          marker.addListener('click', function() {
            infoWindow.open(map, marker);
          });
        });
      }

    </script>
  </head>
  <body>

    <div id="map" style="height: 800px; width: 100%;"></div>

  </body>
</html> --}}
