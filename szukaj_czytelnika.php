<?php
session_start();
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

if (!isset($_POST['numer'])) {
    echo json_encode([
        "status" => "error",
        "message" => "Brak numeru karty"
    ]);
    exit;
}

$numer = (int) $_POST['numer'];

$stmt = $conn->prepare("SELECT imie, nazwisko FROM biblioteka_konta WHERE nr_karty_czytel = ?");
$stmt->bind_param("i", $numer);
$stmt->execute();
$result = $stmt->get_result();
$czytelnik = $result->fetch_assoc();

if (!$czytelnik) {
    echo json_encode([
        "status" => "error",
        "message" => "Czytelnik nie istnieje"
    ]);
    exit;
}

$_SESSION['user_nr_karty'] = $numer;
$czy_zwrocona = "nie";

$stmt = $conn->prepare("SELECT wk.book_id, bk.title, wk.data_wypoz, wk.data_zwrotu FROM wypozyczone_ksiazki wk JOIN biblioteka_ksiazki bk ON wk.book_id = bk.book_id WHERE wk.nr_karty_czytel = ? AND wk.czy_zwrocona = ?");
$stmt->bind_param("is", $numer, $czy_zwrocona);
$stmt->execute();
$result = $stmt->get_result();

$ksiazki = [];

while($row = $result->fetch_assoc()) {
    $ksiazki[] = $row;
}

$status = "oczekujace";

$stmt = $conn->prepare("SELECT zk.book_id, bk.title, zk.poczatek, zk.koniec FROM zarezerwowane_ksiazki zk JOIN biblioteka_ksiazki bk ON zk.book_id = bk.book_id WHERE zk.nr_karty_czytel = ? AND zk.status = ?");
$stmt->bind_param("is", $numer, $status);
$stmt->execute();
$result = $stmt->get_result();

$zarezerwowane_ksiazki =[];

while($row = $result->fetch_assoc()) {
    $zarezerwowane_ksiazki[] = $row;
}

echo json_encode([
    "status" => "ok",
    "czytelnik" => $czytelnik,
    "ksiazki" => $ksiazki,
    "zarezerwowane_ksiazki" => $zarezerwowane_ksiazki
]);

$stmt->close();
$conn->close();
?>