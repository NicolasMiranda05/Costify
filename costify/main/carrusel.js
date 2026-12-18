let carrusel = document.getElementById("carrusel")
let track = document.querySelector(".carrusel_track");


let imagenes = [
    "assets/dinamic1.jpeg",
    "assets/dinamic2.jpg",
    "assets/dinamic3.jpeg",
    "assets/dinamic4.jpg",
    "assets/dinamic5.jpg"
];

//crear imagenes automatias

imagenes.forEach(function(ruta) {
    let imagen = document.createElement("img");

    imagen.src = ruta;
    imagen.alt = "Imagen de contrucción";

    track.appendChild(imagen);

});

track.appendChild(track.firstElementChild.cloneNode(true));

//contador de imagenes

let indiceActual = 0;

function cambiarImagen() {
    track.style.transform = `translateX(-${indiceActual * 100}%)`;
    indiceActual++;
}

function iniciarCarrusel() {
    setTimeout(function() {
        cambiarImagen();
    }, 4000);
}

track.addEventListener("transitionend", function() {

    if (indiceActual === imagenes.length + 1) {

        track.style.transition = "none";
        indiceActual = 0;
        track.style.transform = "translateX(0%)";

        track.offsetHeight;

        track.style.transition = "transform 0.8s ease-in-out";
    }

    iniciarCarrusel();
});

iniciarCarrusel();