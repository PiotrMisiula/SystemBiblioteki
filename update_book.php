<?php
$host = "localhost";
$db_user = "root";
$db_pass = "";
$db_name = "biblioteka";
$conn = new mysqli($host, $db_user, $db_pass, $db_name);

$data = json_decode(file_get_contents('php://input'), true);

if ($data) {
    $id = intval($data['id']);
    $tytul = mysqli_real_escape_string($conn, $data['tytul']);
    $autor = mysqli_real_escape_string($conn, $data['autor']);

    $query = "UPDATE biblioteka_ksiazki SET title = '$tytul', author = '$autor' WHERE book_id = $id";

    if (mysqli_query($conn, $query)) {
        echo "Dane zaktualizowane pomyślnie!";
    } else {
        echo "Błąd bazy danych: " . mysqli_error($conn);
    }
}
?>