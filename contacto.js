// Este código es propiedad de Erika Anays Morales Flores
document.addEventListener("DOMContentLoaded", function () {
  const form = document.getElementById("contactoForm");
  const nombre = document.getElementById("nombre");
  const email = document.getElementById("email");
  const mensaje = document.getElementById("mensaje");
  const nombreError = document.getElementById("nombreError");
  const emailError = document.getElementById("emailError");
  const mensajeError = document.getElementById("mensajeError");
  const contadorCaracteres = document.getElementById("contadorCaracteres");
  const btnEnviar = document.getElementById("btnEnviar");

  // Validación en tiempo real
  nombre.addEventListener("input", () => {
    const regex = /^[a-zA-ZÁÉÍÓÚáéíóúñÑ ]+$/;
    nombreError.style.opacity = regex.test(nombre.value.trim()) ? "0" : "1";
  });

  email.addEventListener("input", () => {
    const regex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    emailError.style.opacity = regex.test(email.value.trim()) ? "0" : "1";
  });

  mensaje.addEventListener("input", () => {
    mensajeError.style.opacity = mensaje.value.trim() === "" ? "1" : "0";
    const restantes = 200 - mensaje.value.length;
    contadorCaracteres.textContent = `${restantes} caracteres restantes`;
    contadorCaracteres.style.color = restantes < 0 ? "red" : "black";
  });

  form.addEventListener("submit", function (event) {
    btnEnviar.disabled = true;
    btnEnviar.textContent = "Enviando...";

    if (!validarNombre() || !validarEmail() || !validarMensaje()) {
      event.preventDefault();
      btnEnviar.disabled = false;
      btnEnviar.textContent = "Enviar Mensaje";
      Swal.fire({
        icon: 'error',
        title: 'Error en el formulario',
        text: 'Revisa los campos antes de continuar.'
      });
    }
  });

  function validarNombre() {
    const regex = /^[a-zA-ZÁÉÍÓÚáéíóúñÑ ]+$/;
    return regex.test(nombre.value.trim());
  }

  function validarEmail() {
    const regex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    return regex.test(email.value.trim());
  }

  function validarMensaje() {
    return mensaje.value.trim() !== "" && mensaje.value.length <= 200;
  }
});

// 🔐 Cifrado del mensaje antes de envío
document.addEventListener("DOMContentLoaded", function () {
  const form = document.getElementById("contactoForm");
  const btnEnviar = document.getElementById("btnEnviar");

  form.addEventListener("submit", function (event) {
    event.preventDefault();

    btnEnviar.disabled = true;
    btnEnviar.textContent = "Enviando...";

    const claveSecreta = "joyeria-erika-123";
    const mensaje = document.getElementById("mensaje");
    const mensajeOriginal = mensaje.value.trim();
    const mensajeCifrado = CryptoJS.AES.encrypt(mensajeOriginal, claveSecreta).toString();
    mensaje.value = mensajeCifrado;

    const formData = new FormData(form);

    fetch("procesarcon.php", {
      method: "POST",
      body: formData
    })
      .then(response => response.json())
      .then(data => {
        if (data.status === "success") {
          Swal.fire({
            icon: 'success',
            title: 'Mensaje Enviado',
            text: data.message,
            confirmButtonText: 'Aceptar'
          }).then(() => {
            window.location.href = 'index.php';
          });
        } else {
          Swal.fire({
            icon: 'error',
            title: 'Error',
            text: data.message
          });
        }
      })
      .catch(() => {
        Swal.fire({
          icon: 'error',
          title: 'Error',
          text: 'Hubo un problema al enviar el mensaje.'
        });
      })
      .finally(() => {
        btnEnviar.disabled = false;
        btnEnviar.textContent = "Enviar Mensaje";
      });
  });
});

// 🔐 Cifrado y Descifrado de Archivos con Web Crypto API (descarga directa)
document.addEventListener("DOMContentLoaded", function () {
  const archivoForm = document.getElementById("archivoForm");
  const archivoInput = document.getElementById("archivo");
  const descifrarBtn = document.getElementById("descifrarBtn");
  const archivoCifradoInput = document.getElementById("archivoCifrado");

  const claveSecreta = "joyeria-erika-key";
  const encoder = new TextEncoder();

  async function generarClave() {
    const hash = await crypto.subtle.digest("SHA-256", encoder.encode(claveSecreta));
    return crypto.subtle.importKey("raw", hash, "AES-GCM", false, ["encrypt", "decrypt"]);
  }

  archivoForm.addEventListener("submit", async (e) => {
    e.preventDefault();
    const archivo = archivoInput.files[0];
    if (!archivo) {
      Swal.fire("Oops!", "Primero selecciona un archivo", "warning");
      return;
    }

    const clave = await generarClave();
    const iv = crypto.getRandomValues(new Uint8Array(12));
    const contenido = await archivo.arrayBuffer();

    const cifrado = await crypto.subtle.encrypt({ name: "AES-GCM", iv }, clave, contenido);
    const combinado = new Uint8Array(iv.byteLength + cifrado.byteLength);
    combinado.set(iv, 0);
    combinado.set(new Uint8Array(cifrado), iv.byteLength);

    const blob = new Blob([combinado]);
    const url = URL.createObjectURL(blob);
    const a = document.createElement("a");
    a.style.display = "none";
    a.href = url;
    a.download = archivo.name + ".bin";
    document.body.appendChild(a);
    a.click();
    document.body.removeChild(a);
    URL.revokeObjectURL(url);

    Swal.fire("¡Éxito!", "El archivo fue cifrado y descargado", "success");
  });

  descifrarBtn.addEventListener("click", async () => {
    const archivo = archivoCifradoInput.files[0];
    if (!archivo) {
      Swal.fire("Oops!", "Selecciona un archivo cifrado", "warning");
      return;
    }

    try {
      const clave = await generarClave();
      const contenido = await archivo.arrayBuffer();

      const iv = contenido.slice(0, 12);
      const datosCifrados = contenido.slice(12);

      const descifrado = await crypto.subtle.decrypt(
        { name: "AES-GCM", iv },
        clave,
        datosCifrados
      );

      let nombreOriginal = archivo.name.replace(/\.bin$/, "").replace(/\.txt$/, "");
      if (!nombreOriginal || nombreOriginal === archivo.name) {
        nombreOriginal = "archivo_descifrado";
      }

      const blob = new Blob([descifrado]);
      const url = URL.createObjectURL(blob);
      const a = document.createElement("a");
      a.style.display = "none";
      a.href = url;
      a.download = nombreOriginal;
      document.body.appendChild(a);
      a.click();
      document.body.removeChild(a);
      URL.revokeObjectURL(url);
    } catch (err) {
      Swal.fire("Error", "No se pudo descifrar el archivo. Clave incorrecta o archivo dañado.", "error");
    }
  });
});

// 🆕 Cifrado y subida de archivo al servidor (para prueba de integridad)
document.addEventListener("DOMContentLoaded", function () {
  const formUpload = document.getElementById("archivoForm");
  const archivoInput = document.getElementById("archivo");
  const claveSecreta = "joyeria-erika-key";
  const encoder = new TextEncoder();

  // Función para generar clave
  async function generarClave() {
    const hash = await crypto.subtle.digest("SHA-256", encoder.encode(claveSecreta));
    return crypto.subtle.importKey("raw", hash, "AES-GCM", false, ["encrypt", "decrypt"]);
  }

  formUpload.addEventListener("submit", async (e) => {
    e.preventDefault();
    const archivo = archivoInput.files[0];
    if (!archivo) {
      Swal.fire("Oops!", "Selecciona un archivo", "warning");
      return;
    }

    const clave = await generarClave();
    const iv = crypto.getRandomValues(new Uint8Array(12));
    const contenido = await archivo.arrayBuffer();

    // Cifrado del archivo
    const cifrado = await crypto.subtle.encrypt({ name: "AES-GCM", iv }, clave, contenido);
    const combinado = new Uint8Array(iv.byteLength + cifrado.byteLength);
    combinado.set(iv, 0);
    combinado.set(new Uint8Array(cifrado), iv.byteLength);

    // Crear el archivo cifrado como un Blob
    const blob = new Blob([combinado]);

    // Crear un FormData y añadir el archivo cifrado
    const formData = new FormData();
    formData.append("archivo", blob, archivo.name + ".bin");

    // Enviar el archivo cifrado al servidor
    fetch("subir_cifrado.php", {
      method: "POST",
      body: formData
    })
      .then(res => res.json())
      .then(data => {
        if (data.status === "success") {
          Swal.fire("¡Listo!", data.message, "success");
        } else {
          Swal.fire("Error", data.message, "error");
        }
      })
      .catch(() => {
        Swal.fire("Error", "Fallo al subir el archivo", "error");
      });
  });
});

document.addEventListener("DOMContentLoaded", function () {
  const listaContenedor = document.getElementById("lista-archivos");
  const claveSecreta = "joyeria-erika-key";
  const encoder = new TextEncoder();

  async function generarClave() {
    const hash = await crypto.subtle.digest("SHA-256", encoder.encode(claveSecreta));
    return crypto.subtle.importKey("raw", hash, "AES-GCM", false, ["encrypt", "decrypt"]);
  }

  async function cargarArchivos() {
    const res = await fetch("listar_archivos.php");
    const archivos = await res.json();

    if (!archivos.length) {
      listaContenedor.innerHTML = "<p>No hay archivos disponibles.</p>";
      return;
    }

    listaContenedor.innerHTML = archivos.map(nombre => `
      <div style="margin-bottom: 10px;">
        <span>📄 ${nombre}</span>
        <button class="btn-black" style="margin-left: 10px;" onclick="descargarYDescifrar('${nombre}')">Descargar y descifrar</button>
      </div>
    `).join("");
  }

  window.descargarYDescifrar = async function(nombreArchivo) {
    const respuesta = await fetch("archivos_cifrados/" + nombreArchivo);
    const contenido = await respuesta.arrayBuffer();

    const iv = contenido.slice(0, 12);
    const datosCifrados = contenido.slice(12);

    try {
      const clave = await generarClave();
      const descifrado = await crypto.subtle.decrypt({ name: "AES-GCM", iv }, clave, datosCifrados);

      let nombreDescifrado = nombreArchivo.replace(/\.bin$/, "");
      if (nombreDescifrado === nombreArchivo) nombreDescifrado = "archivo_descifrado";

      const blob = new Blob([descifrado]);
      const url = URL.createObjectURL(blob);
      const a = document.createElement("a");
      a.style.display = "none";
      a.href = url;
      a.download = nombreDescifrado;
      document.body.appendChild(a);
      a.click();
      document.body.removeChild(a);
      URL.revokeObjectURL(url);
    } catch (e) {
      Swal.fire("Error", "No se pudo descifrar el archivo", "error");
    }
  };

  cargarArchivos();
});
