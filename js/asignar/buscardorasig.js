document.addEventListener('DOMContentLoaded', function () {
    const buscador = document.getElementById('buscador2');
    const resultados = document.getElementById('resultados2');

    buscador.addEventListener('input', function () {
        const query = buscador.value;

        if (query.length === 0) {
            resultados.innerHTML = '';
            return;
        }

        fetch(`php/asignatura/filtrarasignatura.php?query=${encodeURIComponent(query)}`)
            .then(response => response.json())
            .then(data => {
                resultados.innerHTML = '';

                if (data.length > 0) {
                    data.forEach(asignatura => {
                        const div = document.createElement('div');
                        div.classList.add('resultado-item');
                        div.innerHTML = `
                            <strong>${asignatura.nombAsig}</strong><br>
                            Codigo: ${asignatura.codAsig}<br>
                        `;

                        
                        div.addEventListener('click', () => {
                            buscador.value = asignatura.nombAsig ;
                            resultados.innerHTML = ''; 
                        });

                        resultados.appendChild(div);
                    });
                } else {
                    resultados.innerHTML = '<div class="resultado-item">No se encontraron resultados.</div>';
                }
            });
    });

    // Ocultar resultados al hacer clic fuera
    document.addEventListener('click', function (e) {
        if (!resultados.contains(e.target) && e.target !== buscador) {
            resultados.innerHTML = '';
        }
    });
});
