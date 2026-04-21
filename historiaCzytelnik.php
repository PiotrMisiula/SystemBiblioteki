<?php 
include "pobierz_dane_czytel.php"; 

// Sprawdzamy, co użytkownik chce zobaczyć. Jeśli nic nie kliknął, pokazujemy 'aktualne'.
$widok = isset($_GET['widok']) ? $_GET['widok'] : 'aktualne';
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset='utf-8'>
    <meta http-equiv='X-UA-Compatible' content='IE=edge'>
    <title>System biblioteki - czytelnik</title>
    <meta name='viewport' content='width=device-width, initial-scale=1'>
    <link rel='stylesheet' type='text/css' media='screen' href='czytelnik.css'>
    <link rel="stylesheet" href="historiaCzytelnik.css">

</head>
<body>
    <header>
        <h1>Biblioteka Miejska</h1>
        <div class="user-info">
            <p><?php echo "$imie $nazwisko nr karty: $nr_karty"; ?></p>
        </div>
        
        <nav class="menu-czytelnika">
            <a href="historiaCzytelnik.php?widok=historia" class="<?php echo $widok == 'historia' ? 'active' : ''; ?>">Historia wypożyczeń</a>
            <a href="historiaCzytelnik.php?widok=aktualne" class="<?php echo $widok == 'aktualne' ? 'active' : ''; ?>">Aktualnie wypożyczone</a>
            <a href="historiaCzytelnik.php?widok=zarezerwowane" class="<?php echo $widok == 'zarezerwowane' ? 'active' : ''; ?>">Zarezerwowane</a>
        </nav>

        <div class="buttons">
            <a href="signOut.php">Wyloguj się</a>
        </div>
    </header>

    <main class="content">
        <?php
        // Logika wyświetlania odpowiedniej treści
        switch ($widok) {
            case 'aktualne':
                echo "<h2>Twoje aktualne wypożyczenia</h2>";
                // Tutaj wstawisz kod PHP/SQL do wyświetlenia tabeli z aktualnymi książkami
                include "widok_aktualne.php";
                break;

            case 'historia':
                echo "<h2>Historia Twoich wypożyczeń</h2>";
                // Tutaj kod do wyświetlenia historii
                include "widok_historia.php";
                break;

            case 'zarezerwowane':
                echo "<h2>Książki zarezerwowane</h2>";
                // Tutaj kod do wyświetlenia rezerwacji
                include "widok_zarezerwowane.php";
                break;

            default:
                echo "<h2>Strona nie istnieje</h2>";
                break;
        }
        ?>
    </main>

    <footer>
        © 2025 Biblioteka Miejska — Wszystkie prawa zastrzeżone
    </footer>
    
    <script src=""></script>
</body>
</html>