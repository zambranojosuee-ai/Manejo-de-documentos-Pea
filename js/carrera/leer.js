function leercarrera() {
  fetch('php/ubicacion/leer.php')
    .then(response => response.text())
    .then(data => {
      document.querySelector("#tabla-ubi tbody").innerHTML = data;
    })
    .catch(error => {
      console.error("Error al cargar los datos:", error);
    });
}


window.addEventListener('DOMContentLoaded', leercarrera);
