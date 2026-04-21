<?php
require 'vendor/autoload.php';
use Dompdf\Dompdf;
use Dompdf\Options;

// 1. Połączenie z bazą danych
$host = 'localhost';
$db   = 'biblioteka';
$user = 'root';
$pass = '';
$pdo = new PDO("mysql:host=$host;dbname=$db;charset=utf8", $user, $pass);

// 2. Pobieranie danych (trzy zapytania)
$wypozyczone = $pdo->query("SELECT k.title, k.author, wk.data_zwrotu, wk.nr_karty_czytel FROM wypozyczone_ksiazki wk JOIN biblioteka_ksiazki k ON wk.book_id = k.book_id ")->fetchAll(PDO::FETCH_ASSOC);
$rezerwacje  = $pdo->query("SELECT k.title, k.author, zk.nr_karty_czytel, zk.poczatek, zk.koniec FROM zarezerwowane_ksiazki zk JOIN biblioteka_ksiazki k ON zk.book_id = k.book_id")->fetchAll(PDO::FETCH_ASSOC);
$czytelnicy  = $pdo->query("SELECT imie, nazwisko, nr_karty_czytel FROM biblioteka_konta")->fetchAll(PDO::FETCH_ASSOC);

// 3. Budowanie HTML-a
$html = '
<style>
    body { font-family: DejaVu Sans, sans-serif; font-size: 12px; }
    h1 { text-align: center; color: #2c3e50; }
    table { width: 100%; border-collapse: collapse; margin-bottom: 20px; }
    th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
    th { background-color: #f2f2f2; }
</style>
<h1>Raport Systemu Bibliotecznego</h1>

<h3>1. Wypożyczone książki</h3>
<table>
    <tr><th>Tytuł</th><th>Autor</th><th>Termin zwrotu</th><th>Numer karty czytelnika</th></tr>';
foreach ($wypozyczone as $w) {
    $html .= "<tr><td>{$w['title']}</td><td>{$w['author']}</td><td>{$w['data_zwrotu']}</td><td>{$w['nr_karty_czytel']}</td></tr>";
}
$html .= '</table>';

$html .= '
<h3>2. Zarezerwowane książki</h3>
<table>
    <tr><th>Tytuł</th><th>Autor</th><th>Termin zwrotu</th><th>Numer karty czytelnika</th></tr>';
foreach ($rezerwacje as $z) {
    $html .= "<tr><td>{$z['title']}</td><td>{$z['author']}</td><td>{$z['koniec']}</td><td>{$z['nr_karty_czytel']}</td></tr>";
}
$html .= '</table>';

$html .= '<h3>3. Aktywni czytelnicy</h3><ul>';
foreach ($czytelnicy as $c) {
    $html .= "<li>{$c['imie']} {$c['nazwisko']} {$c['nr_karty_czytel']}</li>";
}
$html .= '</ul>';

// 4. Konfiguracja Dompdf i generowanie
$options = new Options();
$options->set('isHtml5ParserEnabled', true);
$dompdf = new Dompdf($options);

$dompdf->loadHtml($html);
$dompdf->setPaper('A4', 'portrait');
$dompdf->render();

// Wysłanie pliku do przeglądarki
$dompdf->stream("Raport_Biblioteki.pdf", ["Attachment" => true]);
?>