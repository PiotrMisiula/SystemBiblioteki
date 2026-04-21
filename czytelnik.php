<?php
include "pobierz_dane_czytel.php"; 
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset='utf-8'>
    <meta http-equiv='X-UA-Compatible' content='IE=edge'>
    <title>System biblioteki - czytelnik</title>
    <meta name='viewport' content='width=device-width, initial-scale=1'>
    <link rel='stylesheet' type='text/css' media='screen' href='czytelnik.css'>
</head>
<body>
    <header>
        <h1>Biblioteka Miejska</h1>
        <p><?php echo "$imie $nazwisko nr karty: $nr_karty"; ?></p>
        <div class="buttons">
            <a href="signOut.php">Wyloguj się</a>
        </div>
    </header>

    <section class="hero">
        <h2>Wyszukaj książki po tytule, autorze lub kategorii.</h2>
        <div class="search-box">
            <form action="szukaj.html" method="GET">
            <input type="text" name="q" placeholder="Wyszukaj książkę..." />
            <button type="submit">Szukaj</button>
            </form>
        </div><br><br><br>
        <a href="szukaj.html">Przejrzyj wszystkie książki</a>
    </section>

    <section class="cards">
        <div class="card">
            <p class="p_tytul">Historia wypożyczeń</p>
            <p>Ostatnie 3 wypożyczeń</p>
            <ul class="list">
                    <?php if (!empty($wszystkie_tytuly)): ?>
                        <?php foreach (array_slice($wszystkie_tytuly, 0, 3) as $ksiazka): ?>
                            <li><?php echo htmlspecialchars($ksiazka); ?></li>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <li>Brak historii wypożyczenia.</li>
                    <?php endif; ?>
            </ul>
            <a href="historiaCzytelnik.php?widok=historia">Więcej</a>
        </div>
        <div class="card">
            <p class="p_tytul">Moje wypożyczone książki</p>
            <p>Aktualnie wypożyczone:</p>
            <ul class="list">
                    <?php if (!empty($nie_zwrocone)): ?>
                        <?php foreach (array_slice($nie_zwrocone, 0, 3) as $ksiazka): ?>
                            <li><?php echo htmlspecialchars($ksiazka); ?></li>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <li>Wszystkie książki zostały zwrócone!</li>
                    <?php endif; ?>
            </ul>
            <a href="historiaCzytelnik.php?widok=aktualne">Więcej</a>
        </div>
        <div class="card">
            <p class="p_tytul">Zarezerwowane książki</p>
            <p>Aktualnie zarezerwowane:</p>
            <ul class="list">
                <?php if (!empty($zarezerwowane)): ?>
                    <?php foreach (array_slice($zarezerwowane, 0, 3) as $ksiazka): ?>
                        <li><?php echo htmlspecialchars($ksiazka); ?></li>
                    <?php endforeach; ?>
                <?php else: ?>
                    <li>Brak zarezerwowanych książek!</li>
                <?php endif; ?>
            </ul>
            <a href="historiaCzytelnik.php?widok=zarezerwowane">Więcej</a>
        </div>
        <div class="card">
            <p class="p_tytul">Kontakt</p>
            <p>Adres: ul.Polna 2 Zamiastowo<br></p>
            <P>Telefon: 987 654 321<br></P>
            <p>Godziy otwarcia:<br> Pon-Pt: 8:00 - 18:00<br> Sobota: 9:00 - 14:00<br> Niedziela: nieczynne</p>
        </div>

    </section>

    <footer>
        © 2025 Biblioteka Miejska — Wszystkie prawa zastrzeżone
    </footer>
    
    <script src='czytelnik.js'></script>
</body>
</html>