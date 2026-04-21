<?php
session_start();

if (!isset($_SESSION['user_name']) || !isset($_SESSION['user_surname']) || !isset($_SESSION['user_nr_karty'])) {
    header("Location: main.html");
    exit();
}

// Zmienne użytkownika
$imie = htmlspecialchars($_SESSION['user_name']);
$nazwisko = htmlspecialchars($_SESSION['user_surname']);
$nr_karty = htmlspecialchars($_SESSION['user_nr_karty']);

// --- POBIERANIE KSIĄŻEK ---

// 1. Połączenie z bazą
$host = "localhost";
$db_user = "root";
$db_pass = "";
$db_name = "biblioteka";

$conn = new mysqli($host, $db_user, $db_pass, $db_name);

// Sprawdzenie połączenia
if ($conn->connect_error) {
    die("Połączenie nieudane: " . $conn->connect_error);
}

// 2. Zapytanie do bazy
$sql = "SELECT k.title, k.author, wk.data_wypoz, wk.data_zwrotu, wk.czy_zwrocona
        FROM wypozyczone_ksiazki wk
        JOIN biblioteka_ksiazki k ON wk.book_id = k.book_id 
        WHERE wk.nr_karty_czytel = ? 
        ORDER BY wk.data_wypoz DESC";

$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $nr_karty);
$stmt->execute();
$result = $stmt->get_result();

$wszystkie_tytuly = [];
$nie_zwrocone = [];
$zwrocone = [];
$wypozyczenia = [];

while ($row = $result->fetch_assoc()) {
    $tytul = $row['title'];
    $autor = $row['author'];
    $status = $row['czy_zwrocona']; // przechowuje 'tak' lub 'nie'
    $wypozyczona = $row['data_wypoz'];
    $zwrocona = $row['data_zwrotu'];

    $wszystkie_tytuly[] = $tytul;
    $wypozyczenia[] = [
        'tytul' => $tytul,
        'autor' => $autor,
        'data_wypoz' => $wypozyczona,
        'data_zwrotu' => $zwrocona,
        'czy_zwrocona' => $status
    ];

    if ($status === 'nie') {
        $nie_zwrocone[] = $tytul;
    } elseif ($status === 'tak') {
        $zwrocone[] = $tytul;
    }
}

$sql2 = "SELECT k.title, k.author, z.poczatek, z.koniec, z.status FROM zarezerwowane_ksiazki z 
        JOIN biblioteka_ksiazki k ON z.book_id = k.book_id
        WHERE z.nr_karty_czytel = ?
        ORDER BY z.poczatek ASC";

$stmt2 = $conn->prepare($sql2);
$stmt2->bind_param("s", $nr_karty);
$stmt2->execute();
$result2 = $stmt2->get_result();

$wszystkie2 = [];
$zarezerwowane = [];
$rezerwacje = [];

while ($row2 = $result2->fetch_assoc()) {
    $tytuly = $row2['title'];
    $status2 = $row2['status'];
    
    $wszystkie2[] = $tytuly;
    $rezerwacje[] = [
        'tytul' => $tytuly,
        'autor' => $row2['author'],
        'poczatek' => $row2['poczatek'],
        'koniec' => $row2['koniec'],
        'status' => $status2
    ];

    if ($status2 === 'oczekujace') {
        $zarezerwowane[] = $tytuly;
    }
}


$stmt->close();
$stmt2->close();
$conn->close();
?>