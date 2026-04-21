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

$sql = $conn->prepare("UPDATE wypozyczone_ksiazki SET czy_zwrocona = 'tak' WHERE book_id = ?");
$sql->bind_param("i", $id_ksiazki);
$sql->execute();

$stmt = $conn->prepare("UPDATE biblioteka_ksiazki SET status = 'dostępna' WHERE book_id = ?");
$stmt->bind_param("i", $id_ksiazki);
$stmt->execute();

echo json_encode([
    "status" => "ok",
    "message" => "Udany zwrot"
]);

$stmt->close();
$sql->close();
$conn->close();
?>