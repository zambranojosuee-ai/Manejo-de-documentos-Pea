document.addEventListener("DOMContentLoaded", function () {
  document.querySelector("#tablanivel").addEventListener("click", function (e) {
    if (e.target.classList.contains("eliminar-btn")) {
      const id = e.target.getAttribute("data-id");

      if (confirm("¿Estás seguro de eliminar este nivel?")) {
        fetch(`php/nivel/eliminar.php?id=${id}`, {
          method: 'GET',
          cache: 'no-cache'
        })
        .then(response => response.text())
        .then(data => {
          const respuesta = data.trim();
          if (respuesta === "1") {
            mostrarMensaje("Nivel eliminado correctamente.", "green");
            setTimeout(() => {
            leernivel();
            }, 200);
          } else {
            mostrarMensaje("No se pudo eliminar el nivel.", "red");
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
function leernivel() {
  fetch('php/nivel/leer.php')
    .then(response => response.text())
    .then(data => {
      document.querySelector("#tablanivel tbody").innerHTML = data;
    })
    .catch(error => {
      console.error("Error al cargar los datos:", error);
    });
}


window.addEventListener('DOMContentLoaded', leernivel);


