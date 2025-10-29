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
