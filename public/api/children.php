<?php

session_start();

header("Content-Type: application/json");

// Check administrator access
if (!isset($_SESSION["user_id"]) || $_SESSION["role"] !== "admin") {
    http_response_code(401);

    echo json_encode([
        "success" => false,
        "message" => "Unauthorized access."
    ]);

    exit();
}

// Connect to database
require_once __DIR__ . "/../../app/db.php";

// Get search keyword
$search = trim($_GET["q"] ?? "");

try {

    $stmt = $pdo->prepare("
        SELECT
            child_id,
            full_name,
            date_of_birth,
            gender,
            enrollment_date
        FROM children
        WHERE full_name LIKE :search
        ORDER BY full_name
        LIMIT 20
    ");

    $stmt->execute([
        ":search" => "%" . $search . "%"
    ]);

    $children = $stmt->fetchAll(PDO::FETCH_ASSOC);

    echo json_encode([
        "success" => true,
        "data" => $children
    ]);

} catch (PDOException $e) {

    http_response_code(500);

    echo json_encode([
        "success" => false,
        "message" => "Unable to retrieve children."
    ]);
}

?>