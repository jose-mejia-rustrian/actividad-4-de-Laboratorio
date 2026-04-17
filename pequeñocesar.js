const formulario = document.getElementById("formulario");


    formulario.addEventListener("submit", function (event) {


        const nombre = document.getElementById("nombre").value.trim();
        const correo = document.getElementById("correo").value.trim();
        const clave = document.getElementById("contraseña").value.trim();


        if (nombre === "" || correo === "" || clave === "") {
            event.preventDefault();
            alert("todos los campos son obligatorios")
            return false;
        } else {
            alert("formularo se envio correctos")
            return true;
        }
    });

