document.addEventListener("DOMContentLoaded", function () {
    const btnGuardar = document.getElementById("btnGuardar");

    btnGuardar.addEventListener("click", function () {
        const form = document.getElementById("formasignatura");
        const formData = new FormData(form);

        const nombre = formData.get("nomasignatura").trim();
        const descripcion = formData.get("desasignatura").trim();
        const objetivo = formData.get("obasignatura").trim();
        const modalidad = formData.get("modasignatura").trim();
        const jornada = formData.get("jorasignatura").trim();
        const formacion = formData.get("forasignatura").trim();
         const unidad = formData.get("uniasignatura").trim();
        const codigo = formData.get("cdasignatura").trim();
        const horas = formData.get("horas").trim();
       

        if (nombre === "" ||  descripcion === "" || objetivo === ""  || modalidad === "" || jornada === "" || formacion === "" ||
             unidad === "" || codigo === "" || horas === "" ) {
            mostrarMensaje("Todos los campos son obligatorios.", "red");
            return;
        }
        const datos = new URLSearchParams(formData).toString();

        fetch("php/asignatura/crear1.php", {
            method: "POST",
            headers: {
                "Content-Type": "application/x-www-form-urlencoded"
            },
            body: datos
        })
        .then(response => response.text())
        .then(data => {
            if (data === "1") {
                mostrarMensaje("Asignatura guardada exitosamente.", "green");
                form.reset();
                leerasignatura();
            } else {
                mostrarMensaje("Error al guardar la asignatura.", "red");
            }
        })
        .catch(error => {
            console.error("Error:", error);
            mostrarMensaje("Ocurrió un error al procesar la solicitud.", "red");
        });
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

function mostrarMensaje(texto, color) {
  mensaje.textContent = texto;      
  mensaje.style.color = color;      
  mensaje.style.display = 'block';  

  
  setTimeout(() => {
    mensaje.style.display = 'none';
  }, 3000);
}
