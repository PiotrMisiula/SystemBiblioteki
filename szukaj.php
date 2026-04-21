<?php
session_start();
// Włączanie raportowania błędów tylko do logów, nie do ekranu (zapobiega psuciu JSON)
ini_set('display_errors', 0);
error_reporting(E_ALL);

$isLoggedIn = isset($_SESSION['user_nr_karty']);
$userCardNr = $_SESSION['user_nr_karty'] ?? null;

header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Origin: *");

try {
    $pdo = new PDO(
        "mysql:host=localhost;dbname=biblioteka;charset=utf8",
        "root",
        ""
    );
    // Ustawienie trybu błędów na wyjątki
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    $q       = $_GET['q']       ?? "";
    $genre   = $_GET['genre']   ?? "";
    $format  = $_GET['format']  ?? "";
    $sort    = $_GET['sort']    ?? "alpha"; // Zmieniony domyślny na alpha
    $page    = max(1, intval($_GET['page'] ?? 1));
    $perPage = 10;

    // 1. Liczenie wszystkich wyników
    $countSql = "SELECT COUNT(*) FROM biblioteka_ksiazki WHERE 1=1";
    $countParams = [];

    if ($q !== "") {
        $countSql .= " AND (title LIKE :q OR author LIKE :q)";
        $countParams[':q'] = "%$q%";
    }
    if ($genre !== "") {
        $countSql .= " AND category = :genre";
        $countParams[':genre'] = $genre;
    }
    if ($format !== "") {
        $countSql .= " AND status = :format";
        $countParams[':format'] = $format;  
    }

    $cStmt = $pdo->prepare($countSql);
    $cStmt->execute($countParams);
    $total = $cStmt->fetchColumn();

    // 2. Pobieranie danych podzapytanie, które zwraca 1 jeśli użytkownik ma tę książkę, w przeciwnym razie 0
    $sql = "SELECT *,
            -- Sprawdzamy czy użytkownik ma ją aktualnie wypożyczoną 
            (SELECT COUNT(*) FROM wypozyczone_ksiazki
            WHERE wypozyczone_ksiazki.book_id = biblioteka_ksiazki.book_id 
            AND wypozyczone_ksiazki.nr_karty_czytel = :my_user
            AND wypozyczone_ksiazki.czy_zwrocona = 'nie') as is_rented,
            -- Sprawdzamy czy użytkownik ma ją zarezerwowaną
            (SELECT COUNT(*) FROM zarezerwowane_ksiazki
            WHERE zarezerwowane_ksiazki.book_id = biblioteka_ksiazki.book_id
            AND zarezerwowane_ksiazki.nr_karty_czytel = :my_user) as is_reserved

            FROM biblioteka_ksiazki WHERE 1=1";
    if ($q !== "") $sql .= " AND (title LIKE :q OR author LIKE :q)";
    if ($genre !== "") $sql .= " AND category = :genre";
    if ($format !== "") $sql .= " AND status = :format";

    if ($sort === "alpha") {
        $sql .= " ORDER BY title ASC";
    } elseif ($sort === "zalpha"){
        $sql .= " ORDER BY title DESC";
    } else {
        $sql .= " ORDER BY book_id ASC";
    }

    $offset = ($page - 1) * $perPage;
    $sql .= " LIMIT :offset, :limit";

    $stmt = $pdo->prepare($sql);
    
    // Bindowanie wszystkich parametrów
    if ($q !== "") $stmt->bindValue(':q', "%$q%");
    if ($genre !== "") $stmt->bindValue(':genre', $genre);
    if ($format !== "") $stmt->bindValue(':format', $format);

    $stmt->bindValue(':my_user', $userCardNr);
    
    $stmt->bindValue(":offset", $offset, PDO::PARAM_INT);
    $stmt->bindValue(":limit", $perPage, PDO::PARAM_INT);

    $stmt->execute();
    $items = $stmt->fetchAll(PDO::FETCH_ASSOC);

    echo json_encode([
        "items" => $items,
        "total" => (int)$total,
        "page" => $page,
        "pages" => ceil($total / $perPage),
        "isLoggedIn" => $isLoggedIn
    ]);

} catch (Exception $e) {
    // Jeśli wystąpi błąd, zwróć go jako JSON, a nie HTML
    http_response_code(500);
    echo json_encode([
        "error" => "Błąd serwera",
        "message" => $e->getMessage()
    ]);
}
?>