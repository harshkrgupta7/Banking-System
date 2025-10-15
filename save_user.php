<?php
require_once 'conn.php'; // Ensures DB connection is included only once

// Handle POST request
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Sanitize and collect form data
    $fullName       = trim($_POST['full_name']);
    $email          = trim($_POST['email']);
    $phone          = trim($_POST['phone']);
    $address        = trim($_POST['address']);
    $accountType    = trim($_POST['account_type']);
    $accountNumber  = trim($_POST['account_number']);
    $password       = $_POST['password']; // Raw password

    // Hash password securely
    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

    try {
        // Prepare SQL query
        $sql = "INSERT INTO user_details 
                (full_name, email, phone, address, account_type, account_number, password) 
                VALUES 
                (:full_name, :email, :phone, :address, :account_type, :account_number, :password)";
        
        $stmt = $pdo->prepare($sql);

        // Bind and execute
        $stmt->execute([
            ':full_name'      => $fullName,
            ':email'          => $email,
            ':phone'          => $phone,
            ':address'        => $address,
            ':account_type'   => $accountType,
            ':account_number' => $accountNumber,
            ':password'       => $hashedPassword
        ]);

        // Respond with success (for AJAX)
        echo json_encode(['success' => true, 'message' => 'User registered successfully!']);
        exit;

    } catch (PDOException $e) {
        // Duplicate entry (email or account number)
        if ($e->getCode() == 23000) {
            echo json_encode(['success' => false, 'message' => 'Email or account number already exists.']);
        } else {
            echo json_encode(['success' => false, 'message' => 'Error: ' . $e->getMessage()]);
        }
        exit;
    }
} else {
    // Invalid request method
    echo json_encode(['success' => false, 'message' => 'Invalid request']);
    exit;
}
?>
