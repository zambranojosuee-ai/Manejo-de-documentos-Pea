const form = document.getElementById('formasignar');
const mensaje = document.getElementById('mensaje');

form.addEventListener('submit', async function(e) {
    e.preventDefault();
    fetch('php/asignar/crear.php',{
        method: 'POST',
        body:new FormData(form)
    })
    .then(response => response.text())
    .then(data => {
        const codigo = data.trim();
        if (codigo === '1') {
            form.reset();
            mostrarMensaje("Se a asignado al docente con la asignatura con exito","green");
            leerasignar();
        }else {
            mostrarMensaje(codigo,"red");
        }
    })
    })
   function leerasignar() {
  fetch('php/asignar/leer.php')
    .then(response => response.text())
    .then(data => {
      document.querySelector("#tablaasignar tbody").innerHTML = data;
    })
    .catch(error => {
      console.error("Error al cargar los datos:", error);
    });
}


window.addEventListener('DOMContentLoaded', leerasignar);

function mostrarMensaje(texto, color) {
  mensaje.textContent = texto;      
  mensaje.style.color = color;      
  mensaje.style.display = 'block';  

  
  setTimeout(() => {
    mensaje.style.display = 'none';
  }, 3000);
}

   
