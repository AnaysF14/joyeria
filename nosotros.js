// ** Este código es propiedad de Erika Anays Morales Flores**
    // ** Función para  el botón Historia**
document.addEventListener("DOMContentLoaded", function () {
    const btnCargarHistoria = document.getElementById("cargar-historia");
    const historiaContainer = document.getElementById("historia");

    // ** Función para obtener la información de historia.txt**
    btnCargarHistoria.addEventListener("click", function () {
        let xhr = new XMLHttpRequest();
        xhr.open("GET", "historia.txt", true);
        xhr.onreadystatechange = function () {
            if (xhr.readyState == 4 && xhr.status == 200) {
                historiaContainer.innerHTML = `<p>${xhr.responseText}</p>`;
                historiaContainer.classList.add("animacion-historia");
            }
        };
        xhr.send();
    });

    document.getElementById("cargar-historia").addEventListener("click", function () {
        fetch("historia.txt")
            .then(response => response.text())
            .then(data => {
                const historiaContainer = document.getElementById("historia");
                historiaContainer.innerHTML = `<p>${data.replace(/\n/g, '<br>')}</p>`;
                historiaContainer.classList.add("animacion-historia");
            })
            .catch(error => console.error("Error al cargar la historia:", error));
    });
    
});

// Este código es propiedad de Erika Anays Morales Flores

document.addEventListener("DOMContentLoaded", function () {
    const btnToggleHistoria = document.getElementById("toggle-historia");
    const historiaContainer = document.getElementById("historia");

    // 1️⃣ Detectar clic en el botón y alternar visibilidad
    btnToggleHistoria.addEventListener("click", function () {
        if (historiaContainer.classList.contains("oculto")) {
            // 2️⃣ Aplicar animación de fade-in al mostrar
            historiaContainer.classList.remove("oculto");
            historiaContainer.classList.add("visible");
            btnToggleHistoria.innerHTML = "❌ Ocultar Historia";
        } else {
            // 3️⃣ Aplicar animación de fade-out al ocultar
            historiaContainer.classList.remove("visible");
            historiaContainer.classList.add("oculto");
            btnToggleHistoria.innerHTML = "📖 Mostrar Historia";
        }
    });
});

