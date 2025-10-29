function leerasignar() {
  fetch('php/asignar/leer.php')
    .then(response => response.text())
    .then(data => {
      document.querySelector("#tablaasignar tbody").innerHTML = data;
    })
    .catch(error => {
      console.error("Error al cargar los datos:", error);
    });
}


window.addEventListener('DOMContentLoaded', leerasignar);