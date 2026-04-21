<?php
header("Content-Type: application/json; charset=UTF-8");

$host = "localhost";
$db_user = "root";
$db_pass = "";
$db_name = "biblioteka";

$conn = new mysqli($host, $db_user, $db_pass, $db_name);

$data = json_decode(file_get_contents('php://input'), true);

if (isset($data['id'])) {
    $id = intval($data['id']);

    $query = "DELETE FROM biblioteka_ksiazki WHERE book_id = $id";

    if (mysqli_query($conn, $query)) {
        echo "Książka została usunięta.";
    } else {
        echo "Błąd podczas usuwania: " . mysqli_error($conn);
    }
} else {
    echo "Nie podano ID książki.";
}
?>