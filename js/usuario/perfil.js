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

