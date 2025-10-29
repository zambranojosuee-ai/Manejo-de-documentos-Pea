document.addEventListener("DOMContentLoaded", function () {
    const btnGuardar = document.getElementById("btnGuardar");

    btnGuardar.addEventListener("click", function () {
        const form = document.getElementById("formdocente");
        const formData = new FormData(form);

        const nombre = formData.get("nomdocente").trim();
        const apellido = formData.get("apedocente").trim();
        const correo = formData.get("corrdocente").trim();
        const celular = formData.get("celdocente").trim();

        if (nombre === "" || apellido === "" || correo === "" || celular === "") {
            mostrarMensaje("Todos los campos son obligatorios.", "red");
            return;
        }

        const datos = new URLSearchParams(formData).toString();

        fetch("php/docente/crear.php", {
            method: "POST",
            headers: {
                "Content-Type": "application/x-www-form-urlencoded"
            },
            body: datos
        })
        .then(response => response.text())
        .then(data => {
            if (data === "1") {
                mostrarMensaje("Docente guardado exitosamente.", "green");
                form.reset();
                leerusuario();
            } else {
                mostrarMensaje("Error al guardar el docente.", "red");
            }
        })
        .catch(error => {
            console.error("Error:", error);
            mostrarMensaje("Ocurrió un error al procesar la solicitud.", "red");
        });
    });
});

function leerusuario() {
    fetch('php/docente/leer.php')
        .then(response => response.text())
        .then(data => {
            document.querySelector("#tabladocente tbody").innerHTML = data;
        })
        .catch(error => {
            console.error("Error al cargar los datos:", error);
        });
}

window.addEventListener('DOMContentLoaded', leerusuario);

function mostrarMensaje(texto, color) {
    const mensaje = document.getElementById("mensaje");
    mensaje.textContent = texto;
    mensaje.style.color = color;
    mensaje.style.display = 'block';

    setTimeout(() => {
        mensaje.style.display = 'none';
    }, 3000);
}
