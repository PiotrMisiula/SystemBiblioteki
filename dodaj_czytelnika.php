<?php
header("Content-Type: application/json; charset=UTF-8");

$host = "localhost";
$db_user = "root";
$db_pass = "";
$db_name = "biblioteka";

$imie = $_POST['imie'] ?? '';
$nazwisko = $_POST['nazwisko'] ?? '';
$email = $_POST['email'] ?? '';

try{
    $conn = new mysqli($host, $db_user, $db_pass, $db_name);
    if ($conn->connect_errno!=0) {
        throw new Exception(mysqli_connect_errno());
    }else{
        $rezultat = $conn->prepare("SELECT id_konta FROM biblioteka_konta WHERE email=?");
        $rezultat->bind_param("s",$email);
        $rezultat->execute();
        $rezultat->store_result();
        $ile_takich_maili = $rezultat->num_rows;
        if($ile_takich_maili>0){
            echo "Email już istnieje";
            exit();
        }
        
        function generujNrKarty(){
            return random_int(100000, 999999);
        }

        do {
            $nr_karty = generujNrKarty();
            $nr_karty = (int)$nr_karty;
            $sprawdz = $conn->prepare("SELECT id_konta FROM biblioteka_konta WHERE nr_karty_czytel=?");
            $sprawdz->bind_param("i", $nr_karty);
            $sprawdz->execute();
            $sprawdz->store_result();
        }while($sprawdz->num_rows > 0);

        $haslo = $nazwisko . $nr_karty;

        $haslo_hash = password_hash($haslo, PASSWORD_DEFAULT);

        $rezultat = $conn->prepare("INSERT INTO biblioteka_konta (imie, nazwisko, haslo, email, nr_karty_czytel) VALUES (?,?,?,?,?)");
        $rezultat->bind_param("ssssi", $imie, $nazwisko, $haslo_hash, $email, $nr_karty);
        if($rezultat->execute()){
            echo "sukces numer karty: {$nr_karty}";
            exit();
        }else{
            throw new Exception($conn->error);
        }

    }
}catch(Exception $e){
    echo "Błąd serwera: ".$e;
    exit();
}

?>