document.addEventListener("DOMContentLoaded", function () {
  const btnActualizar = document.getElementById("btnActualizar");
  const btnGuardar = document.getElementById("btnGuardar");
  const btnCancelar = document.getElementById("btnCancelar");

  btnActualizar.addEventListener("click", async () => {
    const id = document.getElementById("id").value.trim();

    document.getElementById("correo").disabled = false;
    document.getElementById("celular").disabled = false;
    document.getElementById("contra").disabled = false;

    btnGuardar.hidden = false;
    btnCancelar.hidden = false;
    btnCancelar.style.backgroundColor = 'red';
    btnActualizar.hidden = true;
  });

  btnCancelar.addEventListener("click", () => {
    document.getElementById("correo").disabled = true;
    document.getElementById("celular").disabled = true;
    document.getElementById("contra").disabled = true;
    btnGuardar.hidden = true;
    btnCancelar.hidden = true;
    btnActualizar.hidden = false;
    mostrarMensaje("Cambios cancelados.", "orange");
  });
});
  
  btnGuardar.addEventListener("click", () => {
    const id = document.getElementById("id").value.trim();
    const correo = document.getElementById("correo").value.trim();
    const celular = document.getElementById("celular").value.trim();
    const contra = document.getElementById("contra").value.trim();

    if (!id || !correo || !celular || !contra) {
      mostrarMensaje("Todos los campos son obligatorios.", "red");
      return;
    }

    const datos = new URLSearchParams();
    datos.append("id", id);
    datos.append("corrdocente", correo);
    datos.append("celdocente", celular);
    datos.append("contra", contra);

    fetch("php/perfil/actualizar.php", {
      method: "POST",
      headers: {
        "Content-Type": "application/x-www-form-urlencoded"
      },
      body: datos.toString()
    })
    .then(response => response.json())
    .then(data => {
      if (data.success) {
        mostrarMensaje("Datos actualizados correctamente.", "green");
        document.getElementById("correo").disabled = true;
        document.getElementById("celular").disabled = true;
        document.getElementById("contra").disabled = true;

        btnGuardar.hidden = true;
        btnCancelar.hidden = true;
        btnActualizar.hidden = false;

      } 
    })
    .catch(error => {
      console.error("Error:", error);
      mostrarMensaje("Error de red al actualizar.", "red");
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
