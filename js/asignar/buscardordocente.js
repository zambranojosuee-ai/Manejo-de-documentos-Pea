document.addEventListener('DOMContentLoaded', function () {
    const buscador = document.getElementById('buscador');
    const resultados = document.getElementById('resultados');

    buscador.addEventListener('input', function () {
        const query = buscador.value;

        if (query.length === 0) {
            resultados.innerHTML = '';
            return;
        }

        fetch(`php/docente/filtrarprofesor.php?query=${encodeURIComponent(query)}`)
            .then(response => response.json())
            .then(data => {
                resultados.innerHTML = '';

                if (data.length > 0) {
                    data.forEach(docente => {
                        const div = document.createElement('div');
                        div.classList.add('resultado-item');
                        div.innerHTML = `
                            <strong>${docente.nombPro}</strong><br>
                            Apellido: ${docente.apePro}<br>
                        `;

                        
                        div.addEventListener('click', () => {
                            buscador.value = docente.nombPro;
                            resultados.innerHTML = ''; 
                        });

                        resultados.appendChild(div);
                    });
                } else {
                    resultados.innerHTML = '<div class="resultado-item">No se encontraron resultados.</div>';
                }
            });
    });

    document.addEventListener('click', function (e) {
        if (!resultados.contains(e.target) && e.target !== buscador) {
            resultados.innerHTML = '';
        }
    });
});
