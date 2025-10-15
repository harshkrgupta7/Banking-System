<?php
ini_set('display_errors', 0);
ini_set('log_errors', 1);
ini_set('error_log', __DIR__ . '/php-error.log');

session_start();
header('Content-Type: application/json; charset=utf-8');

require_once "conn.php"; // provides $pdo

$input    = trim($_POST['email_or_account'] ?? '');
$password = $_POST['password'] ?? '';

if (!$input || !$password) {
    echo json_encode(['success' => false, 'message' => 'Missing fields.']);
    exit;
}

try {
    $sql = "SELECT id, full_name, email, account_number, password 
            FROM user_details 
            WHERE email = :email OR account_number = :account 
            LIMIT 1";

    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        'email'   => $input,
        'account' => $input
    ]);

    $user = $stmt->fetch();

    if ($user) {
        if (password_verify($password, $user['password'])) {
            unset($user['password']); // don't store password in session
            $_SESSION['user'] = $user;
            echo json_encode(['success' => true, 'message' => 'Login successful.']);
        } else {
            echo json_encode(['success' => false, 'message' => 'Incorrect password.']);
        }
    } else {
        echo json_encode(['success' => false, 'message' => 'User not found.']);
    }

} catch (PDOException $e) {
    error_log("Login error: " . $e->getMessage());
    echo json_encode(['success' => false, 'message' => 'Database error.']);
}
