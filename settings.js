document.querySelector('form').addEventListener('submit', function (e) {
    const newPassword = document.querySelector('input[name="new_password"]').value;
    const confirmPassword = document.querySelector('input[name="confirm_password"]').value;

    if (newPassword !== confirmPassword) {
        e.preventDefault();
        alert('Las contraseñas no coinciden');
    }
});

document.addEventListener("DOMContentLoaded", function () {
    function togglePassword(inputId) {
        const passwordInput = document.getElementById(inputId);
        if (passwordInput.type === "password") {
            passwordInput.type = "text";
        } else {
            passwordInput.type = "password";
        }
    }

    // Agregar evento a los iconos de ojo para alternar visibilidad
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
