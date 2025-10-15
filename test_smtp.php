<?php
require 'PHPMailer-6.11.1/src/PHPMailer.php';
require 'PHPMailer-6.11.1/src/SMTP.php';
require 'PHPMailer-6.11.1/src/Exception.php';

use PHPMailer\PHPMailer\PHPMailer;

$mail = new PHPMailer(true);
$mail->SMTPDebug = 2; // Show all debug info
$mail->isSMTP();
$mail->Host = 'smtp.gmail.com';
$mail->SMTPAuth = true;
$mail->Username = 'hk7692198@gmail.com';
$mail->Password = 'gdoquqysnsmpvggu'; // New app password no spaces
$mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
$mail->Port = 587;

try {
    $mail->setFrom('hk7692198@gmail.com', 'Test');
    $mail->addAddress('hk7692198@gmail.com'); // Send to yourself
    $mail->Subject = 'Test Email';
    $mail->Body = 'If you receive this, SMTP works!';
    $mail->send();
    echo 'SUCCESS! Email sent.';
} catch (Exception $e) {
    echo 'FAILED: ' . $mail->ErrorInfo;
}
?>