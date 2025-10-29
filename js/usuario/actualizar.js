document.addEventListener("DOMContentLoaded", function () {
    const btnActualizar = document.getElementById("btnActualizar");
    const mensaje = document.getElementById("mensaje");

    btnActualizar.addEventListener("click", function () {
        const id = document.getElementById("id").value.trim();
        const nombre = document.getElementById("nombre").value.trim();
        const apellido = document.getElementById("apellido").value.trim();
        const correo = document.getElementById("correo").value.trim();
        const celular = document.getElementById("celular").value.trim();
        const rol = document.getElementById("rol").value;

        if (!id || !nombre || !apellido || !correo || !celular || !rol) {
            mostrarMensaje("Todos los campos son obligatorios.", "red");
            return;
        }

        const datos = new URLSearchParams();
        datos.append("id", id);
        datos.append("nomdocente", nombre);
        datos.append("apedocente", apellido);
        datos.append("corrdocente", correo);
        datos.append("celdocente", celular);
        datos.append("rol", rol);

        fetch("php/docente/actualizar.php", {
            method: "POST",
            headers: {
                "Content-Type": "application/x-www-form-urlencoded"
            },
            body: datos.toString()
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                mostrarMensaje("Docente actualizado correctamente.", "green");
                leerdocente();
                // Restaurar botón
                document.getElementById("btnGuardar").hidden = false;
                document.getElementById("btnActualizar").hidden = true;
                document.getElementById("formdocente").reset();
                document.getElementById("limpiar").textContent = "Limpiar";
                document.getElementById("limpiar").style.backgroundColor = "#27ae60";
            } else {
                mostrarMensaje("No se pudo actualizar el docente.", "red");
            }
        })
        .catch(error => {
            console.error("Error:", error);
            mostrarMensaje("Error al procesar la solicitud.", "red");
        });
    });
});

function leerdocente() {
    fetch('php/docente/leer.php')
        .then(response => response.text())
        .then(data => {
            document.querySelector("#tabladocente tbody").innerHTML = data;
        })
        .catch(error => {
            console.error("Error al cargar los datos:", error);
        });
}

window.addEventListener("DOMContentLoaded", leerdocente);

function mostrarMensaje(texto, color) {
    const mensaje = document.getElementById("mensaje");
    mensaje.textContent = texto;
    mensaje.style.color = color;
    mensaje.style.display = "block";

    setTimeout(() => {
        mensaje.style.display = "none";
    }, 3000);
}
