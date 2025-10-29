document.addEventListener('DOMContentLoaded', function () {
    fetch('php/docente/perfilusuario.php')
        .then(response => response.json())
        .then(data => {
            if (data.id && data.nombre && data.rol && data.apellido && data.celular && data.correo && data.usuario && data.contra) {
                document.getElementById('id').value = data.id;
                document.getElementById('nombre').value = data.nombre;
                document.getElementById('apellido').value = data.apellido;
                document.getElementById('celular').value = data.celular;
                document.getElementById('correo').value = data.correo;
                document.getElementById('rol').value = data.rol;
                document.getElementById('user').value = data.usuario;
                document.getElementById('contra').value = data.contra;
            } else {
                console.error("Error en los datos:", data.error);
            }
        })
        .catch(error => {
            console.error('Error al obtener los datos:', error);
        });
});
