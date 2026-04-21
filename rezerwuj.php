<?php
session_start();
header('Content-Type: application/json'); // Informujemy przeglądarkę, że wysyłamy JSON

// Połączenie z bazą
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "biblioteka";

try {
    $conn = new mysqli($servername, $username, $password, $dbname);
    if ($conn->connect_error) throw new Exception("Błąd połączenia: " . $conn->connect_error);

    // Sprawdzenie czy użytkownik jest zalogowany
    if (!isset($_SESSION['user_nr_karty'])) {
        echo json_encode(['success' => false, 'message' => 'Musisz się zalogować!']);
        exit;
    }

    // Pobranie danych wysłanych przez JavaScript (fetch)
    $input = json_decode(file_get_contents('php://input'), true);
    $bookId = isset($input['id']) ? intval($input['id']) : 0;
    $dataPoczatek = isset($input['data_odbioru']) ? $input['data_odbioru'] : null;
    $dataKoniec = isset($input['data_zwrotu']) ? $input['data_zwrotu'] : null;
    $user_nr_karty = $_SESSION['user_nr_karty'];

    if ($bookId <= 0 || !$dataPoczatek || !$dataKoniec) {
        throw new Exception("Niekompletne dane rezerwacji.");
    }

    $conn->begin_transaction();

    // Sprawdź czy książka jest dostępna 
    $checkQuery = "SELECT status FROM biblioteka_ksiazki WHERE book_id = ? FOR UPDATE";
    $stmt = $conn->prepare($checkQuery);
    $stmt->bind_param("i", $bookId);
    $stmt->execute();
    $result = $stmt->get_result();
    $book = $result->fetch_assoc();

    if (!$book || $book['status'] === 'available') {
        throw new Exception("Brak dostępnych egzemplarzy.");
    }

    // Dodaj wpis do tabeli rezerwacji
    $insertQuery = "INSERT INTO zarezerwowane_ksiazki (nr_karty_czytel, book_id, poczatek, koniec) VALUES (?, ?, ?, ?)";
    $stmt = $conn->prepare($insertQuery);
    $stmt->bind_param("iiss", $user_nr_karty, $bookId, $dataPoczatek, $dataKoniec);
    $stmt->execute();

    $conn->commit(); // Zatwierdź zmiany
    echo json_encode(['success' => true, 'message' => 'Zarezerwowano pomyślnie!']);

} catch (Exception $e) {
    if (isset($conn)) $conn->rollback(); // W razie błędu wycofaj zmiany
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
}
?>