
// ======================================
// LOGIN.JS
// Sistem Informasi AK-1
// ======================================

// ===============================
// SHOW / HIDE PASSWORD
// ===============================


const togglePassword = document.getElementById("togglePassword");
const password = document.getElementById("password");

if (togglePassword && password) {

    togglePassword.addEventListener("click", function () {

        const type =
            password.getAttribute("type") === "password"
            ? "text"
            : "password";

        password.setAttribute("type", type);

        const icon = this.querySelector("i");

        if (type === "text") {

            icon.classList.remove("fa-eye");
            icon.classList.add("fa-eye-slash");

        } else {

            icon.classList.remove("fa-eye-slash");
            icon.classList.add("fa-eye");

        }

    });

}

// ===============================
// LOADING BUTTON
// ===============================

const loginForm = document.getElementById("loginForm");
const loginButton = document.getElementById("btnLogin");

if (loginForm && loginButton) {

    loginForm.addEventListener("submit", function () {

        loginButton.disabled = true;

        loginButton.innerHTML = `
            <span class="spinner-border spinner-border-sm me-2"></span>
            Memproses...
        `;

    });

}

// ===============================
// VALIDASI EMAIL
// ===============================

const email = document.querySelector("input[name='email']");

if (email) {

    email.addEventListener("blur", function () {

        const value = email.value.trim();

        if (value !== "" && !value.includes("@")) {

            email.classList.add("is-invalid");

        } else {

            email.classList.remove("is-invalid");

        }

    });

}

// ===============================
// ENTER KEY
// ===============================

document.addEventListener("keydown", function(e){

    if(e.key === "Enter"){

        if(loginForm){

            loginForm.requestSubmit();

        }

    }

});