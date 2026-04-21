<!DOCTYPE html>
<html>
<head>
    <meta charset='utf-8'>
    <meta http-equiv='X-UA-Compatible' content='IE=edge'>
    <title>System biblioteki</title>
    <meta name='viewport' content='width=device-width, initial-scale=1'>
    <link rel='stylesheet' type='text/css' media='screen' href='admin.css'>
</head>
<body>
    <header>
        <h1>Konto administratora</h1>
        <div class="buttons">
            <a href="signOut.php">Wyloguj się</a>
        </div>        
    </header>

    <div class="content">
        <div class="nowy_pracownik">
            <h3>Dodanie nowego pracownika</h3>
            <input type="text" name="imie_p" placeholder="imie"><br><br>
            <input type="text" name="nazw_p" placeholder="nazwisko"><br><br>
            <input type="email" name="email_p" placeholder="email"><br><br>
            <input type="password" name="haslo_p" placeholder="hasło"><br><br>
            <button onclick="dodajPracownika()">Dodaj pracownika</button>
        </div>
        
    </div>

    <script src="admin.js"></script>
</body>