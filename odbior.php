<?php
header("Content-Type: application/json; charset=UTF-8");

$host = "localhost";
$db_user = "root";
$db_pass = "";
$db_name = "biblioteka";

$conn = new mysqli($host, $db_user, $db_pass, $db_name);

if ($conn->connect_error) {
    echo json_encode([
        "status" => "error",
        "message" => "Połączenie nie udane"
    ]);
    exit;
}

if (!isset($_POST['id_ksiazki'])) {
    echo json_encode([
        "status" => "error",
        "message" => "Brak przekazanego id"
    ]);
    exit;
}

$id_ksiazki = (int) $_POST['id_ksiazki'];
$nr_czytel = (int) $_POST['numer_czytel'];
$data_wyp = $_POST['data_wypo'];
$data_zwr = $_POST['data_zwr'];

$sql = $conn->prepare("UPDATE zarezerwowane_ksiazki SET status = 'odebrane' WHERE book_id = ?");
$sql->bind_param("i", $id_ksiazki);
$sql->execute();

$stmt = $conn->prepare("UPDATE biblioteka_ksiazki SET status = 'niedostępna' WHERE book_id = ?");
$stmt->bind_param("i", $id_ksiazki);
$stmt->execute();

$stmt2 = $conn->prepare("INSERT INTO wypozyczone_ksiazki (nr_karty_czytel, book_id, data_wypoz, data_zwrotu) VALUES (?,?,?,?)");
$stmt2->bind_param("iiss", $nr_czytel, $id_ksiazki, $data_wyp, $data_zwr);
$stmt2->execute();

echo json_encode([
    "status" => "ok",
    "message" => "Udana przekazanie"
]);

$stmt->close();
$sql->close();
$stmt2->close();
$conn->close();
?>