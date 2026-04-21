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
    $user_nr_karty = $_SESSION['user_nr_karty'];

    if ($bookId <= 0) {
        throw new Exception("Nieprawidłowe ID książki.");
    }

    // LOGIKA WYPOŻYCZENIA (używa transakcji dla bezpieczeństwa)
    $conn->begin_transaction();

    // Sprawdź czy książka jest dostępna 
    $checkQuery = "SELECT status FROM biblioteka_ksiazki WHERE book_id = ? FOR UPDATE";
    $stmt = $conn->prepare($checkQuery);
    $stmt->bind_param("i", $bookId);
    $stmt->execute();
    $result = $stmt->get_result();
    $book = $result->fetch_assoc();

    if (!$book || $book['status'] === 'niedostępna') {
        throw new Exception("Brak dostępnych egzemplarzy.");
    }

    // Zmien status dostępnosc ksiażki
    $updateQuery = "UPDATE biblioteka_ksiazki SET status = 'niedostępna' WHERE book_id = ?";
    $stmt = $conn->prepare($updateQuery);
    $stmt->bind_param("i", $bookId);
    $stmt->execute();

    // Dodaj wpis do tabeli wypożyczeń
    $insertQuery = "INSERT INTO wypozyczone_ksiazki (nr_karty_czytel, book_id, data_wypoz, data_zwrotu) VALUES (?, ?, NOW(), DATE_ADD(NOW(), INTERVAL 1 MONTH))";
    $stmt = $conn->prepare($insertQuery);
    $stmt->bind_param("ii", $user_nr_karty, $bookId);
    $stmt->execute();

    $conn->commit(); // Zatwierdź zmiany
    echo json_encode(['success' => true, 'message' => 'Wypożyczono pomyślnie!']);

} catch (Exception $e) {
    if (isset($conn)) $conn->rollback(); // W razie błędu wycofaj zmiany
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
}
?>