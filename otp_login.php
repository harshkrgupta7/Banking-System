<?php
session_start();
header('Content-Type: application/json; charset=utf-8');

require_once "conn.php";
require 'PHPMailer-6.11.1/src/PHPMailer.php';
require 'PHPMailer-6.11.1/src/SMTP.php';
require 'PHPMailer-6.11.1/src/Exception.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

function send_json($data){ 
    echo json_encode($data); 
    exit; 
}

$action = $_POST['action'] ?? '';

if($action === 'send_otp'){

    $input = trim($_POST['email_or_account'] ?? '');
    $password = $_POST['password'] ?? '';
    
    if(!$input || !$password) {
        send_json(['success'=>false, 'message'=>'Missing fields.']);
    }

    try{
        $stmt = $pdo->prepare("SELECT id, full_name, email, account_number, password 
                               FROM user_details 
                               WHERE email=:email OR account_number=:account LIMIT 1");
        $stmt->execute(['email'=>$input, 'account'=>$input]);
        $user = $stmt->fetch();
        
        if(!$user) {
            send_json(['success'=>false, 'message'=>'User not found.']);
        }
        
        if(!password_verify($password, $user['password'])) {
            send_json(['success'=>false, 'message'=>'Incorrect password.']);
        }

        // Generate OTP
        $otp = rand(100000, 999999);
        $_SESSION['otp'] = $otp;
        $_SESSION['otp_time'] = time();
        $_SESSION['email_or_account'] = $input;

        // PHPMailer Configuration
        $mail = new PHPMailer(true);
        
        try {
            // CRITICAL FIX: Log debug output to file instead of stdout
            $mail->SMTPDebug = 2;
            $mail->Debugoutput = function($str, $level) {
                error_log("SMTP Debug: " . $str);
            };
            
            $mail->isSMTP();
            $mail->Host       = 'smtp.gmail.com';
            $mail->SMTPAuth   = true;
            
            // VERIFY THIS EMAIL MATCHES YOUR WORKING TEST!
            $mail->Username   = 'hk7682198@gmail.com';  // Check: is it 7682198 or 7692198?
            $mail->Password   = 'dsfrvwosgytmtjeo';
            
            $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
            $mail->Port       = 587;
            
            $mail->SMTPOptions = array(
                'ssl' => array(
                    'verify_peer' => false,
                    'verify_peer_name' => false,
                    'allow_self_signed' => true
                )
            );
            
            $mail->Timeout = 30;

            // Recipients
            $mail->setFrom('hk7682198@gmail.com', 'Hera Pheri Bank');
            $mail->addAddress($user['email'], $user['full_name']);
            $mail->addReplyTo('hk7682198@gmail.com', 'Support');

            // Content
            $mail->isHTML(true);
            $mail->Subject = 'Your OTP Code - Hera Pheri Bank';
            $mail->CharSet = 'UTF-8';
            $mail->Body    = "
                <html>
                <body style='font-family: Arial, sans-serif;'>
                    <h2 style='color: #16a34a;'>Hera Pheri Bank</h2>
                    <p>Hello <strong>{$user['full_name']}</strong>,</p>
                    <p>Your OTP for login is:</p>
                    <h1 style='color: #16a34a; letter-spacing: 5px;'>{$otp}</h1>
                    <p>This OTP is valid for 5 minutes.</p>
                    <p style='color: #666; font-size: 12px;'>If you didn't request this, please ignore this email.</p>
                </body>
                </html>
            ";
            $mail->AltBody = "Your OTP for Hera Pheri Bank login is: {$otp}\n\nThis OTP is valid for 5 minutes.";

            $mail->send();
            send_json(['success'=>true, 'message'=>'OTP sent to your email.']);

        } catch (Exception $e) {
            $errorMsg = $mail->ErrorInfo;
            error_log("PHPMailer Error: " . $errorMsg);
            
            // More specific error messages
            if(strpos($errorMsg, 'authenticate') !== false) {
                send_json(['success'=>false, 'message'=>'Email authentication failed. Check credentials.']);
            } elseif(strpos($errorMsg, 'connect') !== false) {
                send_json(['success'=>false, 'message'=>'Cannot connect to email server.']);
            } else {
                send_json(['success'=>false, 'message'=>'Failed to send OTP: ' . $errorMsg]);
            }
        }

    } catch(PDOException $e){
        error_log("Database Error: " . $e->getMessage());
        send_json(['success'=>false, 'message'=>'Database error occurred.']);
    }

} elseif($action === 'verify_otp'){

    $otp = trim($_POST['otp'] ?? '');
    $input = trim($_POST['email_or_account'] ?? '');
    
    if(!isset($_SESSION['otp'], $_SESSION['email_or_account'])) {
        send_json(['success'=>false, 'message'=>'No OTP session. Please login again.']);
    }

    // Check OTP expiry (5 minutes)
    if(isset($_SESSION['otp_time']) && (time() - $_SESSION['otp_time']) > 300) {
        unset($_SESSION['otp'], $_SESSION['otp_time'], $_SESSION['email_or_account']);
        send_json(['success'=>false, 'message'=>'OTP expired. Please request a new one.']);
    }

    if($otp != $_SESSION['otp'] || $input != $_SESSION['email_or_account']) {
        send_json(['success'=>false, 'message'=>'Invalid OTP.']);
    }

    // OTP correct → login
    try {
        $stmt = $pdo->prepare("SELECT id, full_name, email, account_number, balance 
                               FROM user_details 
                               WHERE email=:email OR account_number=:account LIMIT 1");
        $stmt->execute(['email'=>$input, 'account'=>$input]);
        $user = $stmt->fetch();
        
        if(!$user) {
            send_json(['success'=>false, 'message'=>'User not found.']);
        }

        $_SESSION['user'] = $user;
        unset($_SESSION['otp'], $_SESSION['otp_time'], $_SESSION['email_or_account']);
        send_json(['success'=>true, 'message'=>'OTP verified. Login successful.']);

    } catch(PDOException $e){
        error_log("Database Error: " . $e->getMessage());
        send_json(['success'=>false, 'message'=>'Database error occurred.']);
    }

} else {
    send_json(['success'=>false, 'message'=>'Invalid action.']);
}
?>