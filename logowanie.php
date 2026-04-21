<?php
session_start();

// Dane połączenia z bazą
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "biblioteka";

// Pobranie danych z formularza
$email = $_POST['email'];
$haslo = $_POST['haslo'];

// Sprawdzenie, czy pola nie są puste
if (empty($email) || empty($haslo)) {
    echo "Proszę wypełnić wszystkie pola.";
    exit();
}

try {
    $conn = new mysqli($servername, $username, $password, $dbname);

    if ($conn->connect_errno) {
        throw new Exception($conn->connect_error);
    }

    // Bezpieczne przygotowanie zapytania
    $email = mysqli_real_escape_string($conn, $email);
    $sql = "SELECT imie, nazwisko, haslo, nr_karty_czytel, typ_konta 
            FROM biblioteka_konta 
            WHERE email='$email'";

    $result = $conn->query($sql);

    if ($result && $result->num_rows === 1) {
        $user = $result->fetch_assoc();

        // Weryfikacja hasła (hash w bazie)
        if (password_verify($haslo, $user['haslo'])) {
            $_SESSION['user_nr_karty'] = $user['nr_karty_czytel'];
            $_SESSION['user_name'] = $user['imie'];
            $_SESSION['user_surname'] = $user['nazwisko'];
            if ($user['typ_konta'] === 'pracownik'){
                echo "pracownik";
                exit();
            }else if ($user['typ_konta'] === 'czytelnik'){
                echo "czytelnik";
                exit();
            }else if ($user['typ_konta'] === 'admin'){
                echo "admin";
                exit();
            }


        } else {
            echo "Nieprawidłowy email lub hasło";
            exit();
        }
    } else {
        echo "Nieprawidłowy email lub hasło";
        exit();
    }

} catch (Exception $e) {
    echo "Błąd serwera: " . $e->getMessage();
    exit();
}
?>
