 
document.addEventListener("click", async (e) => {
  if (e.target.classList.contains("editar-btn")) {
    const id = e.target.getAttribute("data-id");

    try {
      const res = await fetch("php/asignatura/devolver.php?id=" + id);
      const datos = await res.json();

      if (datos.success) {
        
        document.getElementById("idasig").value = datos.asignatura.idAsig;
        document.getElementById("nomasignatura").value = datos.asignatura.nombAsig;
          document.getElementById("desasignatura").value = datos.asignatura.descripcion;
        document.getElementById("obasignatura").value = datos.asignatura.objetivo;
        document.getElementById("modasignatura").value = datos.asignatura.modalidad;
        document.getElementById("jorasignatura").value = datos.asignatura.jornada;
         document.getElementById("forasignatura").value = datos.asignatura.camFormacion;
        document.getElementById("uniasignatura").value = datos.asignatura.uniOrgCurri;
        document.getElementById("cdasignatura").value = datos.asignatura.codAsig;
         document.getElementById("horas").value = datos.asignatura.horaTot;
        document.getElementById("carrera").value = datos.asignatura.carrera;
        document.getElementById("nivel").value = datos.asignatura.nivel;
        document.getElementById("btnActualizar").hidden=false;
         document.getElementById("btnGuardar").hidden=true;

        const btnLimpiar = document.getElementById("limpiar");
        const form = document.getElementById("formasignatura");
        btnLimpiar.textContent = "Cancelar";
        btnLimpiar.style.backgroundColor="red";

        btnLimpiar.onclick = function () {
           form.reset();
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
