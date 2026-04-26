document.addEventListener("DOMContentLoaded", function () {
    const loginForm = document.getElementById("loginForm");
    const mfaSection = document.getElementById("mfa-section");
    const qrCodeImg = document.getElementById("qr-code");

    if (loginForm) {
        loginForm.addEventListener("submit", async function (event) {
            event.preventDefault();

            const email = document.getElementById("email").value.trim();
            const password = document.getElementById("password").value.trim();

            fetch("login.php", {
                method: "POST",
                headers: { "Content-Type": "application/x-www-form-urlencoded" },
                body: new URLSearchParams({ email, password })
            })
            .then(response => response.json())
            .then(data => {
                console.log("Respuesta del servidor:", data);

                if (data.status === "success") {
                    // Mostrar mensaje de bienvenida con SweetAlert
                    Swal.fire({
                        title: `Bienvenido, ${data.nombre}!`,
                        text: data.mensaje,
                        icon: "success",
                        confirmButtonText: "Aceptar"
                    }).then(() => {
                        // Al confirmar, proceder a la siguiente acción
                        if (data.mfa_enabled) {
                            document.getElementById("login-section").style.display = "none";
                            mfaSection.style.display = "block";

                            if (data.qr_code_url) {
                                qrCodeImg.src = data.qr_code_url;
                            } else {
                                qrCodeImg.alt = "No se pudo generar el código QR.";
                            }

                            localStorage.setItem('jwt_token', data.token);
                        } else {
                            localStorage.setItem('jwt_token', data.token);
                            window.location.href = "index.php";
                        }
                    });
                } else {
                    Swal.fire("Error", data.mensaje, "error");
                }
            })
            .catch(error => {
                console.error("Error en el inicio de sesión:", error);
                Swal.fire("Error", "Hubo un problema al procesar la solicitud.", "error");
            });
        });
    }

    // Manejar la verificación del código MFA
    const mfaForm = document.getElementById("mfaForm");
    if (mfaForm) {
        mfaForm.addEventListener("submit", function (e) {
            e.preventDefault();
            const codigo = document.getElementById("codigo").value;

            fetch("verificar_codigo.php", {
                method: "POST",
                headers: { "Content-Type": "application/x-www-form-urlencoded" },
                body: new URLSearchParams({ codigo })
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    Swal.fire("Éxito", "Código verificado correctamente.", "success").then(() => {
                        window.location.href = "index.php";
                    });
                } else {
                    Swal.fire("Error", "Código incorrecto, intenta de nuevo.", "error");
                }
            })
            .catch(error => {
                console.error("Error en la verificación del código:", error);
                Swal.fire("Error", "Hubo un problema al procesar la solicitud.", "error");
            });
        });
    }

    // Función para alternar la visibilidad de la contraseña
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
