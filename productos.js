document.addEventListener("DOMContentLoaded", function () { 
    const productos = document.querySelectorAll(".producto");
    const botonesFiltro = document.querySelectorAll(".categoria-btn");
    const modal = document.getElementById("modal-info");
    const modalTitle = document.getElementById("modal-title");
    const modalMaterial = document.getElementById("modal-material");
    const modalUbicacion = document.getElementById("modal-ubicacion");
    const modalDescripcion = document.getElementById("modal-descripcion");
    const closeModal = document.querySelector(".close");

    // 🔹 Filtros de categorías con botones
    botonesFiltro.forEach(boton => {
        boton.addEventListener("click", function () {
            botonesFiltro.forEach(btn => btn.classList.remove("active"));
            this.classList.add("active");

            const categoriaSeleccionada = this.getAttribute("data-categoria");

            productos.forEach(producto => {
                if (categoriaSeleccionada === "todos" || producto.getAttribute("data-categoria") === categoriaSeleccionada) {
                    producto.style.display = "block";
                } else {
                    producto.style.display = "none";
                }
            });
        });
    });

    // 🔹 Modal de Información
    const botonesInfo = document.querySelectorAll(".info-btn");
    botonesInfo.forEach(btn => {
        btn.addEventListener("click", function () {
            const producto = this.closest('.producto'); // Encontrar el contenedor del producto
            
            // Obtener los datos del producto desde los atributos 'data-*'
            modalTitle.textContent = producto.getAttribute("data-nombre");
            modalMaterial.textContent = producto.getAttribute("data-material");
            modalUbicacion.textContent = producto.getAttribute("data-ubicacion");
            modalDescripcion.textContent = producto.getAttribute("data-descripcion");

            // Mostrar el modal
            modal.classList.remove("oculto");
        });
    });

    // Cerrar el modal cuando se haga clic en la "X"
    closeModal.addEventListener("click", function () {
        modal.classList.add("oculto");
    });

    // Cerrar el modal si se hace clic fuera de él
    window.addEventListener("click", function (e) {
        if (e.target === modal) {
            modal.classList.add("oculto");
        }
    });

    // 🔹 Cambio de color y opacidad al hacer scroll
    window.onscroll = function () {
        let scrollY = window.scrollY;
        if (scrollY > 150) {
            document.body.classList.add("scroll-activo");
        } else {
            document.body.classList.remove("scroll-activo");
        }
    };
});
