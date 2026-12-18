const modalProyecto = document.getElementById("modalProyecto");
const btnNuevoProyecto = document.querySelector(".btn_new_project");
const btnCerrarModal = document.getElementById("cerrarModal");
const btnCancelarModal = document.getElementById("cancelarModal");

function cerrarModal() {

    modalProyecto.classList.remove("activo");

    setTimeout(function() {
        modalProyecto.style.display = "none";
    }, 300);

}

if (modalProyecto && btnNuevoProyecto) {

    btnNuevoProyecto.addEventListener("click", function() {

        modalProyecto.style.display = "flex";

        requestAnimationFrame(function() {
            requestAnimationFrame(function() {
                modalProyecto.classList.add("activo");
            });
        });

    });

    btnCerrarModal.addEventListener("click", cerrarModal);
    btnCancelarModal.addEventListener("click", cerrarModal);

    modalProyecto.addEventListener("click", function(event) {

        if (event.target === modalProyecto) {
            cerrarModal();
        }

    });

}


// mdal estudio

const modalEstudio = document.getElementById("modalEstudio");
const btnNuevoEstudio = document.querySelector(".btn_nuevo_estudio");
const cerrarModalEstudio = document.getElementById("cerrarModalEstudio");
const cancelarModalEstudio = document.getElementById("cancelarModalEstudio");

function cerrarEstudio() {

    modalEstudio.classList.remove("activo");

    setTimeout(function() {
        modalEstudio.style.display = "none";
    }, 300);

}

if (modalEstudio && btnNuevoEstudio) {

    btnNuevoEstudio.addEventListener("click", function() {

        modalEstudio.style.display = "flex";

        requestAnimationFrame(function() {
            requestAnimationFrame(function() {
                modalEstudio.classList.add("activo");
            });
        });

    });

    cerrarModalEstudio.addEventListener("click", cerrarEstudio);
    cancelarModalEstudio.addEventListener("click", cerrarEstudio);

    modalEstudio.addEventListener("click", function(event) {

        if (event.target === modalEstudio) {
            cerrarEstudio();
        }

    });

}

//cerrar con esc

document.addEventListener("keydown", function(event) {

    if (event.key === "Escape") {

        if (modalProyecto && modalProyecto.classList.contains("activo")) {
            cerrarModal();
        }

        if (modalEstudio && modalEstudio.classList.contains("activo")) {
            cerrarEstudio();
        }

    }

});