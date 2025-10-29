
document.addEventListener('DOMContentLoaded', function () {
    fetch('php/docente/datosprofesor.php')
        .then(response => response.json())
        .then(data => {
            if (data.nombre && data.rol) {
                document.getElementById('nombre1').textContent = data.nombre;
                document.getElementById('nombre2').textContent = data.rol;
            } else {
                console.error(data.error);
            }
        })
        .catch(error => {
            console.error('Error al obtener el nombre:', error);
        });
});

