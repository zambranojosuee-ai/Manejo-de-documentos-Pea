document.addEventListener("DOMContentLoaded", function () {
    const btnActualizar = document.getElementById("btnActualizar");
    const idniv = document.getElementById("id");
    const nombniv = document.getElementById("nombre");
    const mensaje = document.getElementById("mensaje");

    btnActualizar.addEventListener("click", function () {
        const id = idniv.value.trim();
        const nombre = nombniv.value.trim();

        if (id === "" || nombre === "") {
            mostrarMensaje("Todos los campos son obligatorios.","red");
            return;
        }

        const datos = new URLSearchParams();
        datos.append("idniv", id);
        datos.append("nomniv", nombre);

        fetch("php/nivel/actualizar.php", {
            method: "POST",
            headers: {
                "Content-Type": "application/x-www-form-urlencoded"
            },
            body: datos.toString()
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                mostrarMensaje("Nivel actualizado correctamente.","green");
                leernivel();
                 document.getElementById("btnGuardar").hidden=false;
                 document.getElementById("btnActualizar").hidden=true;
                idniv.value = "";
                nombniv.value = "";
                const btnLimpiar = document.getElementById("limpiar");
                btnLimpiar.textContent = "Limpiar";
                btnLimpiar.style.backgroundColor = "#27ae60";
            } else {
                mostrarMensaje("No se pudo actualizar.","red");
            }
        })
        .catch(error => {
            console.error("Error:", error);
            mostrarMensaje("Ocurrió un error al enviar la solicitud.","red");
        });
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
function mostrarMensaje(texto, color) {
  mensaje.textContent = texto;      
  mensaje.style.color = color;      
  mensaje.style.display = 'block';  

  
  setTimeout(() => {
    mensaje.style.display = 'none';
  }, 3000);
}
