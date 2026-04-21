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

$tytul = $_POST['title'] ?? '';
$autor = $_POST['author'] ?? '';
$gatunek = $_POST['gatunek'] ?? '';
$okladka = $_FILES['okladka'];
$status = "dostępna";

$folder = "okladki/";
$docelowyPlik = $folder . basename($okladka['name']);

if (move_uploaded_file($okladka['tmp_name'], $docelowyPlik)) {
    echo "Plik został przesłany";
}else {
    echo "Błąd podczas przesyłania";
}

$stmt = $conn->prepare("INSERT INTO biblioteka_ksiazki (title, author, category, status, okladka) VALUES (?,?,?,?,?)");
$stmt->bind_param("sssss", $tytul, $autor, $gatunek, $status, $docelowyPlik);
$stmt->execute();

header("Location: pracownik.php");

$stmt->close();
?>