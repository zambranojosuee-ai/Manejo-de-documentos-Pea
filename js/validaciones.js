document.addEventListener("DOMContentLoaded", () => {
  const formularios = document.querySelectorAll("form");

  formularios.forEach(formulario => {
    const inputs = formulario.querySelectorAll("input");

    inputs.forEach(input => {
      input.addEventListener("input", () => {
        let valor = input.value;

       
        if (input.classList.contains("solo-letras")) {
          valor = valor.replace(/[^A-Za-zÁÉÍÓÚáéíóúÑñ]/g, "");
        }

       
        if (input.classList.contains("solo-letras-espacio")) {
          
          valor = valor.replace(/[^A-Za-zÁÉÍÓÚáéíóúÑñ ]/g, "");
         
          valor = valor.replace(/\s{2,}/g, " ");
         
          valor = valor.trimStart();
        }

       
        if (input.classList.contains("solo-10-numeros")) {
          valor = valor.replace(/\D/g, ""); 
          valor = valor.substring(0, 10);   
        }

        input.value = valor;
      });
    });

    formulario.addEventListener("submit", (e) => {
      let valido = true;

      inputs.forEach(input => {
        const valor = input.value.trim();

        if (input.classList.contains("solo-letras")) {
          const regex = /^[A-Za-zÁÉÍÓÚáéíóúÑñ]+$/;
          if (!regex.test(valor)) valido = false;
        }

        if (input.classList.contains("solo-letras-espacio")) {
          const regex = /^[A-Za-zÁÉÍÓÚáéíóúÑñ]+( [A-Za-zÁÉÍÓÚáéíóúÑñ]+)*$/;
          if (!regex.test(valor)) valido = false;
        }

        if (input.classList.contains("solo-10-numeros")) {
          const regex = /^\d{10}$/;
          if (!regex.test(valor)) valido = false;
        }
      });

      if (!valido) {
        e.preventDefault(); 
      }
    });
  });
});
