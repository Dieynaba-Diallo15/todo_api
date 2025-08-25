<?php
include 'config/database.php';

if (isset($_POST['account_id']) && isset($_FILES['profile_picture'])) {
    $accountId = $_POST['account_id'];
    $database = new Connection();
    $db = $database->connect();

    // Dossier pour stocker les images
    $uploadDir = __DIR__ . "/uploads/profiles/";

    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0777, true);
    }

    // Nom unique pour l'image
    $fileName = time() . "_" . basename($_FILES['profile_picture']['name']);
    $targetFile = $uploadDir . $fileName;

    if (move_uploaded_file($_FILES['profile_picture']['tmp_name'], $targetFile)) {
        $query = "UPDATE accounts_table SET profile_picture = ? WHERE account_id = ?";
        $stmt = $db->prepare($query);
        $stmt->execute([$fileName, $accountId]);

        echo json_encode(["success" => true, "filename" => $fileName]);
    } else {
        echo json_encode(["success" => false, "message" => "Erreur lors de l'upload"]);
    }
} else {
    http_response_code(400);
    echo json_encode(["success" => false, "message" => "Paramètres manquants"]);
}
?>
