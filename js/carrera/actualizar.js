document.addEventListener("DOMContentLoaded", function () {
    const btnActualizar = document.getElementById("btnActualizar");
    const idCarr = document.getElementById("idcarr");
    const nombCarr = document.getElementById("nombcarr");

    btnActualizar.addEventListener("click", function () {
        const id = idCarr.value.trim();
        const nombre = nombCarr.value.trim();

        if (id === "" || nombre === "") {
            mostrarMensaje("Todos los campos son obligatorios.","red");
            return;
        }

        const datos = new URLSearchParams();
        datos.append("idcarr", id);
        datos.append("nomcarrera", nombre);

        fetch("php/carrera/actualizar.php", {
            method: "POST",
            headers: {
                "Content-Type": "application/x-www-form-urlencoded"
            },
            body: datos.toString()
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                mostrarMensaje("Carrera actualizada correctamente.","green");
                leercarrera();
                 document.getElementById("btnGuardar").hidden=false;
                 document.getElementById("btnActualizar").hidden=true;
                idCarr.value = "";
                nombCarr.value = "";
                const btnLimpiar = document.getElementById("limpiar");
                btnLimpiar.textContent = "Limpiar";
                btnLimpiar.style.backgroundColor = "#27ae60";
            } else {
                const mensajeError = data.message || "No se pudo actualizar la asignatura.";
        mostrarMensaje(mensajeError, "red");
            }
        })
        .catch(error => {
            console.error("Error:", error);
            mostrarMensaje("Ocurrió un error al enviar la solicitud.","red");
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