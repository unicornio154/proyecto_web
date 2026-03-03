// Función que valida el formulario de registro
function validarRegistro() {

    // Obtiene los valores de los campos
    let nombre = document.getElementById("nombre").value;
    let correo = document.getElementById("correo").value;
    let password = document.getElementById("password").value;

    // Verifica que ningún campo esté vacío
    if (nombre === "" || correo === "" || password === "") {
        alert("Todos los campos son obligatorios");
        return false; // Detiene el envío del formulario
    }

    // Valida que la contraseña tenga mínimo 6 caracteres
    if (password.length < 6) {
        alert("La contraseña debe tener mínimo 6 caracteres");
        return false;
    }

    // Valida que el correo tenga formato básico
    if (!correo.includes("@")) {
        alert("Ingresa un correo válido");
        return false;
    }

    return true; // Permite enviar el formulario
}