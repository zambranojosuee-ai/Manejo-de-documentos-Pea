document.addEventListener("DOMContentLoaded", function () {
  const btnActualizar = document.getElementById("btnActualizar");
  const btnGuardar = document.getElementById("btnGuardar");
  const btnCancelar = document.getElementById("btnCancelar");

  btnActualizar.addEventListener("click", async () => {
    const id = document.getElementById("id").value.trim();

    if (!id) {
      mostrarMensaje("ID de usuario no válido.", "red");
      return;
    }

    try {
      const res = await fetch("php/docente/devolver.php?id=" + id);
      const datos = await res.json();

      if (datos.success) {
        document.getElementById("correo").value = datos.docente.emailPro;
        document.getElementById("celular").value = datos.docente.celular;
        document.getElementById("contra").value = datos.docente.contra; 
        document.getElementById("correo").disabled = false;
        document.getElementById("celular").disabled = false;
        document.getElementById("contra").disabled = false;

        btnGuardar.hidden = false;
        btnCancelar.hidden = false;
        btnCancelar.style.backgroundColor='red';
        btnActualizar.hidden = true;

        mostrarMensaje("Campos habilitados para edición.", "green");
      } else {
        mostrarMensaje("No se encontraron datos del usuario.", "red");
      }
    } catch (error) {
      console.error("Error:", error);
      mostrarMensaje("Error al obtener los datos del usuario.", "red");
    }
  });

  btnCancelar.addEventListener("click", () => {
    document.getElementById("correo").disabled = true;
    document.getElementById("celular").disabled = true;
    document.getElementById("contra").disabled = true;
    btnGuardar.hidden = true;
    btnCancelar.hidden = true;
    btnActualizar.hidden = false;
    mostrarMensaje("Cambios cancelados.", "orange");
    
    document.addEventListener('DOMContentLoaded', function () {
    fetch('php/docente/perfilusuario.php')
        .then(response => response.json())
        .then(data => {
            if (data.id && data.nombre && data.rol && data.apellido && data.celular && data.correo && data.usuario && data.contra) {
               document.getElementById('id').textContent = data.id;
                document.getElementById('nombres').textContent = data.nombre;
                document.getElementById('apellido').textContent = data.apellido;
                  document.getElementById('celular').textContent = data.celular;
                document.getElementById('correo').textContent = data.correo;
                  document.getElementById('rol').textContent = data.rol;
                document.getElementById('user').textContent = data.usuario;
                  document.getElementById('contra').textContent = data.contra;
                
            } else {
                console.error("data".error);
            }
        })
        .catch(error => {
            console.error('Error al obtener el nombre:', error);
        });
});
  });
});

function mostrarMensaje(texto, color) {
  const mensaje = document.getElementById("mensaje");
  mensaje.textContent = texto;
  mensaje.style.color = color;
  mensaje.style.display = "block";
  setTimeout(() => {
    mensaje.style.display = "none";
  }, 3000);
}
