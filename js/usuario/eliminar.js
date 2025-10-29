document.addEventListener("DOMContentLoaded", function () {
  document.querySelector("#tabladocente").addEventListener("click", function (e) {
    if (e.target.classList.contains("eliminar-btn")) {
      const id = e.target.getAttribute("data-id");

      if (confirm("¿Estás seguro de eliminar este usuario?")) {
        fetch(`php/docente/eliminar.php?id=${id}`, {
          method: 'GET',
          cache: 'no-cache'
        })
        .then(response => response.text())
        .then(data => {
          const respuesta = data.trim();
          if (respuesta === "1") {
            mostrarMensaje("Usuario eliminado correctamente.", "green");
            setTimeout(() => {
            leerusuario();
            }, 200);
          } else {
            mostrarMensaje("No se pudo eliminar el usuario.", "red");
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



