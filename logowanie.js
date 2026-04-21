// Pobranie elementów formularza
const form = document.querySelector("#loginForm"),
      eField = form.querySelector(".field.email"),
      eInput = eField.querySelector("input"),
      pField = form.querySelector(".field.password"),
      pInput = pField.querySelector("input");

// Funkcja walidacji email
function checkEmail() {
    if (eInput.value.trim() === "") {
        eField.classList.add("invalid");
        return false;
    } else {
        eField.classList.remove("invalid");
        return true;
    }
}

// Funkcja walidacji hasła
function checkPassword() {
    if (pInput.value.trim() === "") {
        pField.classList.add("invalid");
        return false;
    } else {
        pField.classList.remove("invalid");
        return true;
    }
}

// Pokaz/ukryj hasło
const eyeIcons = document.querySelectorAll(".show-hide");
eyeIcons.forEach((eyeIcon) => {
    eyeIcon.addEventListener("click", () => {
        const input = eyeIcon.parentElement.querySelector("input");
        if (input.type === "password") {
            input.type = "text";
            eyeIcon.classList.replace("bx-hide", "bx-show");
        } else {
            input.type = "password";
            eyeIcon.classList.replace("bx-show", "bx-hide");
        }
    });
});

// ===== Obsługa wysyłki formularza logowania =====
form.addEventListener("submit", (e) => {
    e.preventDefault();

    const isEmailValid = checkEmail();
    const isPassValid = checkPassword();

    if (isEmailValid && isPassValid) {
        const formData = new FormData(form);

        fetch("/SystemBiblioteki/logowanie.php", {
            method: "POST",
            body: formData
        })
        .then(response => response.text())
        .then(data => {
            console.log("Odpowiedź serwera:", data);

            if (data.includes("czytelnik")) {
                alert("Logowanie udane!");
                window.location.href = "czytelnik.php";
            } else if (data.includes("pracownik")){
                alert("Logowanie udane!");
                window.location.href = "pracownik.php";                
            } else if (data.includes("admin")) {
                window.location.href = "admin.php";
            } else {
                alert("Błąd logowania: " + data);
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

