<?php include "pobierz_dane_prac.php";

$host = "localhost";
$db_user = "root";
$db_pass = "";
$db_name = "biblioteka";
$conn = new mysqli($host, $db_user, $db_pass, $db_name);
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset='utf-8'>
    <meta http-equiv='X-UA-Compatible' content='IE=edge'>
    <title>System biblioteki</title>
    <meta name='viewport' content='width=device-width, initial-scale=1'>
    <link rel='stylesheet' type='text/css' media='screen' href='pracownik.css'>
</head>
<body>
    <div class="panel">
        
        <div class="naglowek">
            <h2>Panel pracownika</h2>
            <p><?php echo "$imie $nazwisko"; ?></p>
            <div class="buttons">
                <a href="signOut.php">Wyloguj się</a>
            </div>
        </div>

        <div class="section">
            <h3>Wyszukaj czytelnika</h3>
            <input type="text" id="wyszukajj" placeholder="Wpisz numer karty czytelnika" style="width:60%; padding:10px; border:1px solid #3baea0; border-radius:6px;" />
            <button onclick="szukaj_czlowieka()">Szukaj</button>
        </div>

        <div class="section" id="section-wypozycz">
            <div class="naglowek" id="naglowek"></div>
            <button id="wypozycz">Wypożycz lub zarezerwój książkę</button>
            <button id="zwrot">Przyjmij zwrot książki</button>
            <button id="rezerwacja">Odbiór rezerwacji</button>
        </div>

        <div class="section">
            <h3>Zarządzanie książkami</h3>
            <button id="nowa">Dodaj nową książkę</button>
            <button id="usun">Usuń książkę</button>
            <button id="edytuj">Edytuj informacje o książce</button>
        </div>

        <div class="section">
            <h3>Dodanie czytelnika</h3>
            <button id="dodaj">Dodaj nowego czytelnika</button>
        </div>

        <div class="section">
            <h3>Raporty i statystyki</h3>
            <ul class="list">
                <li>Informacja o wypożyczonych książkach</li>
                <li>Informacja o zarezerwowanych książkach</li>
                <li>Aktywni czytelnicy</li>
            </ul>
            <button onclick="window.location.href='generuj_raport.php'">Pobierz raport</button>
        </div>
    </div>

    <div id="popup-wypoz" class="popup">
        <div class="popup-content">
            <h3>Wypożycz książkę dla czytelnika</h3>
            <form action="szukaj.html" method="GET">
                <input type="text" name="q" placeholder="Wyszukaj książkę..." style="width:50%; padding:10px; border:1px solid #3baea0; border-radius:6px;" />
                <button type="submit">Szukaj</button>
            </form>
        </div>
        <button id="close-popup-wypoz">X</button>
    </div>

    <div id="popup-zwrot" class="popup">
        <div class="popup-content">
            <h3>Lista wypożyczonych książek czytelnika.</h3>
            <ul id="lista_ksiazek"></ul>
        </div>
        <button id="close-popup-zwrot">X</button>
    </div>

    <div id="popup-rezer" class="popup">
        <div class="popup-content">
            <h3>Zarezerwowane książki przez czytelnika.</h3>
            <ul id="lista_ksiazek_zarez"></ul>
        </div>
        <button id="close-popup-rezer">X</button>
    </div>

    <div id="popup-nowa" class="popup">
        <div class="popup-content">
            <h3>Dodaj nową książke</h3>
                <form action="dodaj_ksiazke.php" method="POST" enctype="multipart/form-data">
                    <label>Tytuł: <input type="text" name="title" /></label><br><br>
                    <label>Autor: <input type="text" name="author" /></label><br><br>
                    <label>Gatunek: <input type="text" name="gatunek" /></label><br><br>
                    <label>Okładka: <input type="file" name="okladka" accept="image/*" required/></label><br>
                    <button type="submit">Dodaj książkę</button>
                </form>
        </div>
        <button id="close-popup-nowa">X</button>
    </div>

    <div id="popup-edytuj" class="popup">
        <div class="popup-content">
            <h3>Edytuj dane książki</h3>
            <label>Wybierz książkę do edycji:</label>
            <select id="bookSelect" onchange="zaladujDane(this.value)">
                <option value="">-- Wybierz tytuł --</option>
                <?php
                $res = mysqli_query($conn, "SELECT book_id, title FROM biblioteka_ksiazki");
                while($row = mysqli_fetch_assoc($res)) {
                    echo "<option value='{$row['book_id']}'>{$row['title']}</option>";
                }
                ?>
            </select>

            <hr>

            <form id="editForm" style="display:none;">
                <input type="hidden" id="bookId">
                
                <div class="field">
                    <label>Tytuł:</label>
                    <input type="text" id="title">
                </div>
                
                <div class="field">
                    <label>Autor:</label>
                    <input type="text" id="author">
                </div>

                <button type="button" onclick="zapiszZmiany()">Zapisz zmiany</button>
            </form>
        </div>
        <button id="close-popup-edytuj">X</button>
    </div>

    <div id="popup-usun" class="popup">
        <div class="popup-content">
            <h3>Usuń wybraną książkę</h3>
            <select id="bookSelect" onchange="zaladujDane(this.value)">
                <option value="">-- Wybierz tytuł --</option>
                <?php
                $res = mysqli_query($conn, "SELECT book_id, title FROM biblioteka_ksiazki");
                while($row = mysqli_fetch_assoc($res)) {
                    echo "<option value='{$row['book_id']}'>{$row['title']}</option>";
                }
                ?>
            </select>

            <hr>

            <button type="button" onclick="usunKsiazke()">Usuń książkę</button>
        </div>
        <button id="close-popup-usun">X</button>
    </div>

    <div id="popup-dodaj" class="popup">
        <div class="popup-content">
            <h3>Dodaj nowego czytelnika</h3>
                <form action="dodaj_czytelnika.php" method="POST">
                    <label>Imię: <input type="text" name="imie" /></label><br><br>
                    <label>Nazwisko: <input type="text" name="nazwisko" /></label><br><br>
                    <label>Email: <input type="text" name="email" /></label><br><br>
                    <button type="submit">Dodaj czytelnika</button>
                </form>
        </div>
        <button id="close-popup-dodaj">X</button>
    </div>

    <script src='pracownik.js'></script>
</body>
</html>