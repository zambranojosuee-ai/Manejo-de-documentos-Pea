document.addEventListener("DOMContentLoaded", function () {
    const btnGuardar = document.getElementById("btnGuardar");
    const nombCarrera = document.getElementById("nombcarr");
    const mensaje = document.getElementById("mensaje");

    btnGuardar.addEventListener("click", function () {
        const nombre = nombCarrera.value.trim();

        if (nombre === "") {
           mostrarMensaje("El nombre de la carrera no puede estar vacío.","red");
            return;
        }

        fetch("php/carrera/crear.php", { 
            method: "POST",
            headers: {
                "Content-Type": "application/x-www-form-urlencoded"
            },
            body: `nomcarrera=${encodeURIComponent(nombre)}`
        })
        .then(response => response.text())
        .then(data => {
            if (data === "1") {
               mostrarMensaje("Carrera guardada exitosamente.","green");
                nombCarrera.value = "";
                leercarrera();
            } else {
                mostrarMensaje("Error al guardar la carrera.","red");
            }
        })
        .catch(error => {
            console.error("Error:", error);
            mostrarMensaje("Ocurrió un error al procesar la solicitud.","red");
        });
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
function mostrarMensaje(texto, color) {
  mensaje.textContent = texto;      
  mensaje.style.color = color;      
  mensaje.style.display = 'block';  

  
  setTimeout(() => {
    mensaje.style.display = 'none';
  }, 3000);
}
