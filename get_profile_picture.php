<?php
include 'config/database.php';

if (isset($_POST['account_id'])) {
    $accountId = $_POST['account_id'];
    $database = new Connection();
    $db = $database->connect();

    $query = "SELECT profile_picture FROM accounts_table WHERE account_id = ?";
    $stmt = $db->prepare($query);
    $stmt->execute([$accountId]);

    $row = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($row && !empty($row['profile_picture'])) {
        echo $row['profile_picture'];
    } else {
        echo '';
    }
} else {
    http_response_code(400);
    echo "ID du compte manquant.";
}
?>
