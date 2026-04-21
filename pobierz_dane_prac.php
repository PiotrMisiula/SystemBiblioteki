<?php
session_start();

if (!isset($_SESSION['user_name']) || !isset($_SESSION['user_surname'])) {
    header("Location: main.html");
    exit();
}

// Zmienne użytkownika
$imie = htmlspecialchars($_SESSION['user_name']);
$nazwisko = htmlspecialchars($_SESSION['user_surname']);
?>