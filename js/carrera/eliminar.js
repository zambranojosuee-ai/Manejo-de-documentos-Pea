document.addEventListener("DOMContentLoaded", function () {
  document.querySelector("#tablacarrera").addEventListener("click", function (e) {
    if (e.target.classList.contains("eliminar-btn")) {
      const id = e.target.getAttribute("data-id");

      if (confirm("¿Estás seguro de eliminar esta carrera?")) {
        fetch(`php/carrera/eliminar.php?id=${id}`, {
          method: 'GET',
          cache: 'no-cache'
        })
        .then(response => response.text())
        .then(data => {
          const respuesta = data.trim();
          if (respuesta === "1") {
            mostrarMensaje("Carrera eliminada correctamente.", "green");
            setTimeout(() => {
            leercarrera();
            }, 200);
          } else {
            mostrarMensaje("No se pudo eliminar la carrera.", "red");
          }
        })
        .catch(error => {
          console.error("Error al eliminar:", error);
          mostrarMensaje("Error al intentar eliminar.", "red");
        });
      }
    }
  });
});
function leercarrera() {
  fetch('php/carrera/leer.php')
    .then(response => response.text())
    .then(data => {
      document.querySelector("#tablacarrera tbody").innerHTML = data;
    })
    .catch(error => {
      console.error("Error al cargar los datos:", error);
    });
}


window.addEventListener('DOMContentLoaded', leercarrera);

