document.addEventListener("DOMContentLoaded", function () {
    const btnGuardar = document.getElementById("btnGuardar");
    const nombnivel = document.getElementById("nombre");

    btnGuardar.addEventListener("click", function () {
        const nombre = nombnivel.value.trim();

        if (nombre === "") {
           mostrarMensaje("El nombre del nivel no puede estar vacío.","red");
            return;
        }

        fetch("php/nivel/crear.php", {
            method: "POST",
            headers: {
                "Content-Type": "application/x-www-form-urlencoded"
            },
            body: `nomnivel=${encodeURIComponent(nombre)}`
        })
        .then(response => response.text())
        .then(data => {
            if (data === "1") {
               mostrarMensaje("Nivel guardado exitosamente.","green");
                nombnivel.value = "";
                leernivel();
            } else {
                mostrarMensaje("Error al guardar el nivel.","red");
            }
        })
        .catch(error => {
            console.error("Error:", error);
            mostrarMensaje("Ocurrió un error al procesar la solicitud.","red");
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
