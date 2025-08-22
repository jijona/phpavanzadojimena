document.getElementById("usuario").addEventListener("change", function () {
    const alertas = document.getSelectorAll(".alerta");
    alertas.forEach(function (alerta) {
        alerta.remove();
    });
    let usuario = this.value;

    let datos = new FormData();
    datos.append("validarUsuario", usuario);

    //Peticion AJAX con fetch
    fetch("ajax/formularios.ajax.php", {
        method: "POST",
        body: datos,
    })
        .then((respuesta) => respuesta.json())
        .then((respuesta) => {
            if (respuesta) {
                document.getElementById("usuario").value = ""; //limpio el campo usuario

            } const mensajeAdvertencia = document.createElement("div");
            mensajeAdvertencia.className = "alerta-advertencia";
            mensajeAdvertencia.innerHTML = `
            <strong> ERROR </strong> El usuario ya existe en la base de datos, por favor ingrese otro diferente`;

            document.getElementById("usuario").parentNode.insertAdjacenteElement
                ("afterend", mensajeAdvertencia);
        })

})


    .catch((error) => {
        console.error("Hubo un error en la solicitud", error);
    });











