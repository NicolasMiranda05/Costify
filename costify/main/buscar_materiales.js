const buscador = document.getElementById("buscar_material");
const resultados = document.getElementById("resultados_materiales");
const tablaMateriales = document.getElementById("tabla_materiales");

function calcularFila(fila) {

    const cantidad = fila.querySelector("cantidad_material");
    const precio = fila.querySelector("precio_material");

    const total = Number(cantidad.value) * Number(precio.value);

    const celdaTotal = fila.querySelector(".total_material");

    celdaTotal.textContent = total.toLocaleString("es-CO", {

        minimumFractionDigits: 2,
        maximumFractionDigits: 2

    });


}



tablaMateriales.addEventListener("input", function(evento) {
    
    const fila = evento.target.closest("tr");

    if(fila) {
        calcularFila(fila);
    }

});

buscador.addEventListener("input", function() {

    const texto = buscador.value.trim();

    if (texto.length < 2) {
        resultados.innerHTML = "";
        return;

    }

        fetch("../estudios/buscar_materiales.php?q=" + encodeURIComponent(texto)) 
            .then(respuesta => respuesta.json())
            .then(datos => {

                resultados.innerHTML = "";

                if(datos.length === 0) {
                    
                    const botonAgregar = document.createElement("button");

                    botonAgregar.textContent = "+ Agregar material";

                    botonAgregar.addEventListener("click", function() {

                        resultados.innerHTML = "";

                        const formulario = document.createElement("div");

                        const descripcion = document.createElement("input");
                        descripcion.type = "text";
                        descripcion.placeholder = "Descripcion del material";


                        const unidad = document.createElement("input");
                        unidad.type = "text";
                        unidad.placeholder = "Unidad de medida";

                        formulario.appendChild(descripcion);
                        formulario.appendChild(unidad);

                        const guardar = document.createElement("button");
                        guardar.textContent = "Guardar material";

                        formulario.appendChild(guardar)

                            guardar.addEventListener("click", function() {

                                const textoDescripcion = descripcion.value.trim();
                                const textoUnidad = unidad.value.trim();
                                 

                                if(textoDescripcion === "") {
                                    alert("La descripcion es obligatoria");
                                    return; 
                                }

                                if(textoUnidad === "") {
                                    alert("Debes ingresar las unidades de tu material");
                                    return;
                                }

                                const datos = new FormData();
                                datos.append("descripcion", textoDescripcion);
                                datos.append("unidad_medida", textoUnidad);
                                datos.append("id_estudio", buscador.dataset.idEstudio);

                                fetch("../estudios/agregar_material.php", {
                                        method: "POST",
                                        body: datos
                                    })
                                    .then(respuesta => {

                                        if (!respuesta.ok) {
                                            throw new Error("Error de la consulta");
                                        }

                                        return respuesta.json();

                                    })
                                    .then(resultado => {

                                        if(resultado.estado === "exito") {

                                            const fila = document.createElement("tr");

                                            const valores = [
                                                textoDescripcion,
                                                textoUnidad,
                                                "0.000",
                                                "0.00",
                                                "0.00"
                                            ];

                                            valores.forEach(valor => {

                                                const celda = document.createElement("td");

                                                celda.textContent = valor;

                                                fila.appendChild(celda);

                                            });

                                            tablaMateriales.appendChild(fila);

                                            resultados.innerHTML = "";
                                            buscador.value = "";

                                        } else {
                                            alert(resultado.mensaje);
                                        }

                                    })

                                    .catch(error => {

                                        console.error(error);

                                    });

                        

                        

                        });

                        resultados.appendChild(formulario);

                    });

                    resultados.appendChild(botonAgregar);
                    return;
                }

                datos.forEach(material => {

                    const opcion = document.createElement("div");

                    opcion.classList.add("opcion_material");
                    opcion.dataset.id = material.id_material;

                    opcion.textContent = material.descripcion
                        + " | Código: " + material.codigo
                        + " | Unidad: " + material.unidad_medida;

                    resultados.appendChild(opcion);

                    opcion.addEventListener("click", function() {

                        const idMaterial = opcion.dataset.id;
                        console.log(idMaterial);

                    });

                });

            });


});