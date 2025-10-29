document.addEventListener("DOMContentLoaded", function () {
  document.querySelector("#tablaasigatura").addEventListener("click", function (e) {
    if (e.target.classList.contains("eliminar-btn")) {
      const id = e.target.getAttribute("data-id");

      if (confirm("¿Estás seguro de eliminar esta asignatura?")) {
        fetch(`php/asignatura/eliminar.php?id=${id}`, {
          method: 'GET',
          cache: 'no-cache'
        })
        .then(response => response.text())
        .then(data => {
          const respuesta = data.trim();
          if (respuesta === "1") {
            mostrarMensaje("Asignatura eliminada correctamente.", "green");
            setTimeout(() => {
              leerasignatura();
            }, 200);
          } else {
            mostrarMensaje("No se pudo eliminar la asignatura.", "red");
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
