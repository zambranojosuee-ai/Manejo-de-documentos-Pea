 
document.addEventListener("click", async (e) => {
  if (e.target.classList.contains("editar-btn")) {
    const id = e.target.getAttribute("data-id");

    try {
      const res = await fetch("php/docente/devolver.php?id=" + id);
      const datos = await res.json();

      if (datos.success) {
        
        document.getElementById("id").value = datos.docente.idProf;
        document.getElementById("nombre").value = datos.docente.nombPro;
          document.getElementById("apellido").value = datos.docente.apePro;
        document.getElementById("correo").value = datos.docente.emailPro;
        document.getElementById("celular").value = datos.docente.celular;
        document.getElementById("rol").value = datos.docente.rol;
        document.getElementById("btnActualizar").hidden=false;
         document.getElementById("btnGuardar").hidden=true;

        const btnLimpiar = document.getElementById("limpiar");
        btnLimpiar.textContent = "Cancelar";
        btnLimpiar.style.backgroundColor="red";

        btnLimpiar.onclick = function () {
           document.getElementById("id").value = "";
        document.getElementById("nombre").value = "";
         document.getElementById("apellido").value = "";
        document.getElementById("correo").value = "";
        document.getElementById("celular").value = "";
           document.getElementById("btnActualizar").hidden=true;
           document.getElementById("btnGuardar").hidden=false;
          btnLimpiar.textContent = "Limpiar";
          btnLimpiar.style.backgroundColor=" #27ae60";

        };

      } else {
        alert("No se encontraron datos.");
      }
    } catch (error) {
      console.error("Error:", error);
      alert("Error al obtener los datos.");
    }
  }
});
