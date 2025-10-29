document.addEventListener("DOMContentLoaded", function () {
    const btnActualizar = document.getElementById("btnActualizar");

    btnActualizar.addEventListener("click", function () {
      const form = document.getElementById("formasignatura");
      const id = document.getElementById("idasig").value.trim();
      const nombre = document.getElementById("nomasignatura").value.trim();
      const descripcion = document.getElementById("desasignatura").value.trim();
      const objetivo = document.getElementById("obasignatura").value.trim();
      const modalidad = document.getElementById("modasignatura").value.trim();
      const jornada = document.getElementById("jorasignatura").value.trim();
      const formacion = document.getElementById("forasignatura").value.trim();
      const unidad = document.getElementById("uniasignatura").value.trim();
      const codigo = document.getElementById("cdasignatura").value.trim();
      const horas = document.getElementById("horas").value.trim();
      const carrera = document.getElementById("carrera").value.trim();
      const nivel = document.getElementById("nivel").value.trim();

    

       if (id === "" || nombre === "" || descripcion === "" || objetivo === ""  || modalidad === "" || jornada === "" ||
    formacion === "" || unidad === "" || codigo === "" || horas === "" || carrera === "" || nivel === "")  {
            mostrarMensaje("Todos los campos son obligatorios.", "red");
            return;
        }


        const datos = new URLSearchParams();
        datos.append("idasig", id);
        datos.append("nomasignatura", nombre);
        datos.append("desasignatura", descripcion);
        datos.append("obasignatura", objetivo);
        datos.append("modasignatura", modalidad);
        datos.append("jorasignatura", jornada);
        datos.append("forasignatura", formacion);
        datos.append("uniasignatura", unidad);
        datos.append("cdasignatura", codigo);
         datos.append("horas", horas);
        datos.append("carrera", carrera);
        datos.append("nivel", nivel);
        
        fetch("php/asignatura/actualizar1.php", {
            method: "POST",
            headers: {
                "Content-Type": "application/x-www-form-urlencoded"
            },
            body: datos.toString()
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                mostrarMensaje("Asignatura actualizada correctamente.", "green");
                leerasignatura();
               form.reset();
                document.getElementById("btnActualizar").hidden=true;
           document.getElementById("btnGuardar").hidden=false;
                document.getElementById("limpiar").textContent = "Limpiar";
                document.getElementById("limpiar").style.backgroundColor = "#27ae60";
            } else {
                const mensajeError = data.message || "No se pudo actualizar la asignatura.";
        mostrarMensaje(mensajeError, "red");
            }
        })
        .catch(error => {
            console.error("Error en fetch o JSON:", error);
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