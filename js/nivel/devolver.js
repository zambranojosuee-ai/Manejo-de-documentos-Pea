document.addEventListener("click", async (e) => {
  if (e.target.classList.contains("editar-btn")) {
    const id = e.target.getAttribute("data-id");

    try {
      const res = await fetch("php/nivel/devolver.php?id=" + id);
      const datos = await res.json();

      if (datos.success) {
        
        document.getElementById("id").value = datos.nivel.idNiv;
        document.getElementById("nombre").value = datos.nivel.nomNiv;
        document.getElementById("btnActualizar").hidden=false;
         document.getElementById("btnGuardar").hidden=true;

        const btnLimpiar = document.getElementById("limpiar");
        btnLimpiar.textContent = "Cancelar";
        btnLimpiar.style.backgroundColor="red";

        btnLimpiar.onclick = function () {
          document.getElementById("id").value = "";
          document.getElementById("nombre").value = "";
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
