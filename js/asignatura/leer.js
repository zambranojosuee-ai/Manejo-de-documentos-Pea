function leerasignatura() {
  fetch('php/asignatura/leer.php')
    .then(response => response.text())
    .then(data => {
      document.querySelector("#tablaasigatura tbody").innerHTML = data;
    })
    .catch(error => {
      console.error("Error al cargar los datos:", error);
    });
}


window.addEventListener('DOMContentLoaded', leerasignatura);

function cargarCarreras() {
  fetch('php/carrera/filtrarcarrera.php')
    .then(response => response.text())
    .then(data => {
      document.getElementById('carrera').innerHTML = data;
    })
    .catch(error => {
      console.error('Error al cargar carreras:', error);
    });
}


window.addEventListener('DOMContentLoaded', () => {
  cargarCarreras();
});
function cargarNivel() {
  fetch('php/nivel/filtrarnivel.php')
    .then(response => response.text())
    .then(data => {
      document.getElementById('nivel').innerHTML = data;
    })
    .catch(error => {
      console.error('Error al cargar los niveles:', error);
    });
}


window.addEventListener('DOMContentLoaded', () => {
  cargarNivel();
});
