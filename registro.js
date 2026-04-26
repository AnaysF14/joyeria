document.addEventListener("DOMContentLoaded", function () { 
    const form = document.getElementById("registroForm");
    const nombreInput = document.getElementById("nombre");
    const emailInput = document.getElementById("email");
    const passwordInput = document.getElementById("password");
    const confirmPasswordInput = document.getElementById("confirmPassword");
    const preguntaInput = document.getElementById("pregunta");

    if (!form) {
        console.error("Error: No se encontró el formulario con ID 'registroForm'");
        return;
    }

    // Agregar iconos a los inputs
    function agregarIcono(input, iconURL) {
        const container = document.createElement("div");
        container.classList.add("input-container");
        const icon = document.createElement("img");
        icon.src = iconURL;
        icon.classList.add("icon");
        input.parentNode.insertBefore(container, input);
        container.appendChild(icon);
        container.appendChild(input);
    }

    agregarIcono(nombreInput, "https://cdn-icons-png.flaticon.com/512/1077/1077114.png");
    agregarIcono(emailInput, "https://cdn-icons-png.flaticon.com/512/732/732200.png");
    agregarIcono(passwordInput, "https://cdn-icons-png.flaticon.com/512/2889/2889676.png");
    agregarIcono(confirmPasswordInput, "https://cdn-icons-png.flaticon.com/512/2889/2889676.png");

    // ** Validación en tiempo real con mensajes **
    const nombreInfo = document.createElement("span");
    nombreInput.parentNode.appendChild(nombreInfo);

    const emailError = document.createElement("span");
    emailInput.parentNode.appendChild(emailError);

    const passwordError = document.createElement("span");
    passwordInput.parentNode.appendChild(passwordError);

    const confirmPasswordError = document.createElement("span");
    confirmPasswordInput.parentNode.appendChild(confirmPasswordError);

    const preguntaError = document.createElement("span");
    preguntaInput.parentNode.appendChild(preguntaError);

    let abortController;

    // 🔹 **Validación del nombre en tiempo real**
    nombreInput.addEventListener("input", function () {
        const nombre = nombreInput.value.trim();

        if (nombre.length < 3) {
            nombreInfo.textContent = "❌ Debe tener al menos 3 caracteres.";
            nombreInfo.style.color = "red";
            return;
        } else {
            nombreInfo.textContent = "⌛ Verificando...";
            nombreInfo.style.color = "blue";
        }

        if (abortController) {  
            abortController.abort();
        }

        abortController = new AbortController();
        const signal = abortController.signal;

        fetch(`api.php?nombre=${nombre}`, { signal })
            .then(response => response.json())
            .then(data => {
                nombreInfo.textContent = data.mensaje;
                nombreInfo.style.color = data.disponible ? "green" : "red";
            })
            .catch(error => {
                if (error.name !== "AbortError") {
                    console.error("Error en la verificación del nombre:", error);
                    nombreInfo.textContent = "⚠️ Error al verificar";
                    nombreInfo.style.color = "orange";
                }
            });
    });

    // 🔹 **Validación del email en tiempo real**
    emailInput.addEventListener("input", function () {
        const regex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        emailError.textContent = regex.test(emailInput.value.trim()) ? "✅ Formato correcto" : "❌ Ingrese un correo válido.";
        emailError.style.color = regex.test(emailInput.value.trim()) ? "green" : "red";
    });

    // 🔹 **Validación de la contraseña en tiempo real**
    passwordInput.addEventListener("input", function () {
        const regex = /^(?=.*[a-z])(?=.*[A-Z])(?=.*\d).{8,}$/;
        passwordError.textContent = regex.test(passwordInput.value) ? "✅ Contraseña segura" : "❌ Debe tener mínimo 8 caracteres, una mayúscula, una minúscula y un número.";
        passwordError.style.color = regex.test(passwordInput.value) ? "green" : "red";
    });

    // 🔹 **Validación de confirmación de contraseña en tiempo real**
    confirmPasswordInput.addEventListener("input", function () {
        confirmPasswordError.textContent = confirmPasswordInput.value === passwordInput.value ? "✅ Coinciden" : "❌ Las contraseñas no coinciden.";
        confirmPasswordError.style.color = confirmPasswordInput.value === passwordInput.value ? "green" : "red";
    });

    // 🔹 **Validación de la pregunta de seguridad en tiempo real**
    preguntaInput.addEventListener("input", function () {
        preguntaError.textContent = preguntaInput.value.trim() === "7" ? "✅ Respuesta correcta" : "❌ Respuesta incorrecta.";
        preguntaError.style.color = preguntaInput.value.trim() === "7" ? "green" : "red";
    });

    // 🔹 **Envío del formulario con validaciones y reCAPTCHA**
    form.addEventListener("submit", function (event) {
        event.preventDefault();

        if (nombreInfo.textContent.includes("❌") || 
            emailError.textContent.includes("❌") || 
            passwordError.textContent.includes("❌") || 
            confirmPasswordError.textContent.includes("❌") || 
            preguntaError.textContent.includes("❌")) {
            
            Swal.fire("Error", "Corrige los errores antes de continuar.", "error");
            return;
        }

        // 🔹 Verificar si el CAPTCHA fue completado
        const recaptchaResponse = grecaptcha.getResponse();
        if (!recaptchaResponse) {
            Swal.fire("Error", "Debes completar el CAPTCHA.", "error");
            return;
        }

        // 🔹 Obtener datos del formulario
        const formData = new FormData(form);
        formData.append("g-recaptcha-response", recaptchaResponse);

        // 🔹 Enviar datos al backend
        fetch("registro.php", {
            method: "POST",
            body: formData
        })
        .then(response => response.json())
        .then(data => {
            Swal.fire({
                icon: data.status === "success" ? "success" : "error",
                title: data.status === "success" ? "Registro Exitoso" : "Error",
                text: data.mensaje
            }).then(() => {
                if (data.status === "success") {
                    window.location.href = "login.html";
                }
            });
        })
        .catch(error => {
            console.error("Error en el registro:", error);
            Swal.fire("Error", "Hubo un problema al procesar la solicitud.", "error");
        });
    });

    // 🔹 Mostrar/Ocultar contraseña
    document.querySelectorAll(".toggle-password").forEach(icon => {
        icon.addEventListener("click", function () {
            const input = this.previousElementSibling;
            if (input.type === "password") {
                input.type = "text";
                this.src = "https://cdn-icons-png.flaticon.com/512/709/709612.png"; // Ojo abierto
            } else {
                input.type = "password";
                this.src = "https://cdn-icons-png.flaticon.com/512/2767/2767146.png"; // Ojo cerrado
            }
        });
    });
});
