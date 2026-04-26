
    // Función para comentario o preguntas
document.addEventListener("DOMContentLoaded", function () {

    const listaComentarios = document.getElementById("lista-comentarios");
    const inputComentario = document.getElementById("comentario-input");
    const btnAgregar = document.getElementById("agregar-comentario");

    btnAgregar.addEventListener("click", function () {
        const textoComentario = inputComentario.value.trim();

        if (textoComentario === "") {
            Swal.fire({
                icon: 'error',
                title: 'Campo vacío',
                text: 'Debes escribir un comentario antes de agregarlo.',
                timer: 1500,
                showConfirmButton: false
            });
            return;
        }

        let nuevoComentario = document.createElement("li");
        nuevoComentario.classList.add("comentario-item", "animacion-entrada");
        nuevoComentario.innerHTML = `${textoComentario} <button class="btn-eliminar">❌</button>`;

        nuevoComentario.querySelector(".btn-eliminar").addEventListener("click", function () {
            listaComentarios.removeChild(nuevoComentario);
        });

        listaComentarios.appendChild(nuevoComentario);

        Swal.fire({
            icon: 'success',
            title: 'Comentario agregado',
            text: `"${textoComentario}" ha sido agregado exitosamente.`,
            timer: 1500,
            showConfirmButton: false
        });

        inputComentario.value = "";
    });
});

    // Función para el Carrusel
document.addEventListener("DOMContentLoaded", function () {
    const carrusel = document.querySelector(".carrusel-slide");
    const images = document.querySelectorAll(".carrusel-slide img");
    const prevBtn = document.getElementById("prev");
    const nextBtn = document.getElementById("next");

    let index = 0;
    const totalImages = images.length;
    const imageWidth = images[0].clientWidth;

    function moveCarrusel() {
        carrusel.style.transform = `translateX(${-index * imageWidth}px)`;
    }

    nextBtn.addEventListener("click", function () {
        index = (index + 1) % totalImages;
        moveCarrusel();
    });

    prevBtn.addEventListener("click", function () {
        index = (index - 1 + totalImages) % totalImages;
        moveCarrusel();
    });

    // Cambio automático cada 3 segundos
    setInterval(() => {
        index = (index + 1) % totalImages;
        moveCarrusel();
    }, 3000);
});
