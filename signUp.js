const form = document.querySelector("form"),
    user_name_Field = form.querySelector(".user-name-field"),
    user_name_Input = user_name_Field.querySelector(".imie"),
    user_surname_Field = form.querySelector(".user-surname-field"),
    user_surname_Input = user_surname_Field.querySelector(".nazwisko"),
    emailField = form.querySelector(".email-field"),
    emailInput = emailField.querySelector(".email"),
    passField = form.querySelector(".create-password"),
    passInput = passField.querySelector(".password"),
    cPassField = form.querySelector(".confirm-password"),
    cPassInput = cPassField.querySelector(".cPassword");

// Name Validation
function checkUserName () {
    const userWzor = /^[A-Z][a-z]+$/;
    if (!user_name_Input.value.match(userWzor)) {
        user_name_Field.classList.add("invalid");
        return false;
    }
    user_name_Field.classList.remove("invalid");
    return true;
}

// Surname Validation
function checkUserSurname () {
    const userWzor = /^[A-Z][a-z]+$/;
    if (!user_surname_Input.value.match(userWzor)) {
        user_surname_Field.classList.add("invalid");
        return false;
    }
    user_surname_Field.classList.remove("invalid");
    return true;
}

// E-mail Validation
function checkEmail () {
    const emailWzor = /^[^ ]+@[^ ]+\.[a-z]{2,3}$/;
    if (!emailInput.value.match(emailWzor)) {
        emailField.classList.add("invalid");
        return false;
    }
    emailField.classList.remove("invalid");
    return true;
} 

// Ukryj i pokaż hasło
const eyeIcons = document.querySelectorAll(".show-hide");
eyeIcons.forEach((eyeIcon) => {
    eyeIcon.addEventListener("click", () => {
        const pInput = eyeIcon.parentElement.querySelector("input");
        if (pInput.type === "password"){
           eyeIcon.classList.replace("bx-hide", "bx-show");
           return pInput.type = "text"; 
        }
        eyeIcon.classList.replace("bx-show", "bx-hide");
        pInput.type = "password";
    });
});

// Password Validation
function createPass () {
    const passWzor = /^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)[A-Za-z\d]{8,}$/;
    if (!passInput.value.match(passWzor)) {
        passField.classList.add("invalid");
        return false;
    }
    passField.classList.remove("invalid");
    return true;
}

// Confirm Password Validation
function confirmPass () {
    if (passInput.value !== cPassInput.value || cPassInput.value === "") {
        cPassField.classList.add("invalid");
        return false;
    }
    cPassField.classList.remove("invalid")
    return true;
}

// ===== Obsługa dynamicznej walidacji (na bieżąco) =====
user_name_Input.addEventListener("keyup", checkUserName);
user_surname_Input.addEventListener("keyup", checkUserSurname);
emailInput.addEventListener("keyup", checkEmail);
passInput.addEventListener("keyup", createPass);
cPassInput.addEventListener("keyup", confirmPass);

// ===== Obsługa wysyłki formularza =====
form.addEventListener("submit", (e) => {
    e.preventDefault();

    const isNameValid = checkUserName();
    const isSurnameValid = checkUserSurname();
    const isEmailValid = checkEmail();
    const isPassValid = createPass();
    const isCPassValid = confirmPass();

    if (isNameValid && isSurnameValid && isEmailValid && isPassValid && isCPassValid) {
        const formData = new FormData(form);

        fetch("signUp.php", {
            method: "POST",
            body: formData
        })
        .then(response => response.text())
        .then(data => {
            console.log("Odpowiedź serwera:", data);

            if (data.includes("sukces")) {
                alert("Rejestracja zakończona sukcesem!");
                window.location.href = "login.html";
            } else {
                alert("Błąd: " + data);
            }
        })
        .catch(error => {
            console.error("Błąd:", error);
            alert("Wystąpił błąd sieci.");
        });
    } else {
        alert("Popraw błędy w formularzu.");
    }
});