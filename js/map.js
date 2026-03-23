// Inicializar el mapa centrado en Colombia
const map = L.map('map').setView([4.5709, -74.2973], 6);

// Cargar el mapa de OpenStreetMap
L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
  maxZoom: 18,
  attribution: 'Map data © <a href="https://openstreetmap.org">OpenStreetMap</a> contributors'
}).addTo(map);

// Coordenadas de Bogotá y Barranquilla
const locations = [
  {
    name: "Sede Bogotá",
    coords: [4.60971, -74.08175],
    description: "Nuestra sede principal en Bogotá."
  },
  {
    name: "Sede Barranquilla",
    coords: [10.96854, -74.78132],
    description: "Sede en Barranquilla para atender a la costa atlántica."
  }
];

// Agregar marcadores para cada sede
locations.forEach(location => {
  L.marker(location.coords).addTo(map)
    .bindPopup(`<div class="map-popup">${location.name}<br>${location.description}</div>`)
    .openPopup();
});
