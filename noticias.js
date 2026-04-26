// Este código es propiedad de Erika Anays Morales Flores

// Función para la API
document.addEventListener("DOMContentLoaded", function () {
    const API_KEY = "2e8d4472cf574248ab6f489baeb7ccf1"; // Clave de NewsAPI
    const URL = `https://newsapi.org/v2/everything?q=joyeria&language=es&sortBy=publishedAt&apiKey=${API_KEY}`;
    const noticiasContainer = document.getElementById("noticias-container");

    fetch(URL)
        .then(response => response.json())
        .then(data => {
            noticiasContainer.innerHTML = ""; // Elimina el texto "Cargando noticias..."

            if (data.articles.length === 0) {
                noticiasContainer.innerHTML = "<p>No hay noticias recientes.</p>";
                return;
            }

            data.articles.slice(0, 5).forEach(article => {
                let noticia = document.createElement("div");
                noticia.classList.add("noticia");

                noticia.innerHTML = `
                    <img src="${article.urlToImage || 'https://via.placeholder.com/300'}" alt="Imagen de noticia">
                    <h3>${article.title}</h3>
                    <p>${article.description || "Sin descripción disponible."}</p>
                    <a href="${article.url}" target="_blank">Leer más</a>
                    <span class="fecha">${new Date(article.publishedAt).toLocaleDateString()}</span>
                `;

                noticiasContainer.appendChild(noticia);
            });
        })
        .catch(error => {
            console.error("Error al obtener noticias:", error);
            noticiasContainer.innerHTML = "<p>Error al cargar noticias.</p>";
        });
});
