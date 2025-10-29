function leerusuario() {
  fetch('php/docente/leer.php')
    .then(response => response.text())
    .then(data => {
      document.querySelector("#tabladocente tbody").innerHTML = data;
    })
    .catch(error => {
      console.error("Error al cargar los datos:", error);
    });
}


window.addEventListener('DOMContentLoaded', leerusuario);
