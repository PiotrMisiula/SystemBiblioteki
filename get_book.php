<?php
$host = "localhost";
$db_user = "root";
$db_pass = "";
$db_name = "biblioteka";
$conn = new mysqli($host, $db_user, $db_pass, $db_name);

$id = intval($_GET['id']);
$sql = "SELECT book_id, title, author FROM biblioteka_ksiazki WHERE book_id = $id";
$result = mysqli_query($conn, $sql);
$book = mysqli_fetch_assoc($result);

header('Content-Type: application/json');
echo json_encode($book);
?>