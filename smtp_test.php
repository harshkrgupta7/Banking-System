<?php
// SMTP Diagnostic Tool
// Place this file in your root directory and access it directly

require 'PHPMailer-6.11.1/src/PHPMailer.php';
require 'PHPMailer-6.11.1/src/SMTP.php';
require 'PHPMailer-6.11.1/src/Exception.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

echo "<h2>SMTP Configuration Test</h2>";
echo "<hr>";

// Configuration
$config = [
    'host' => 'smtp.gmail.com',
    'username' => 'hk7682198@gmail.com',
    'password' => 'dsfrvwosgytmtjeo', // Your app password
    'port' => 587,
    'encryption' => 'tls'
];

echo "<h3>Testing Configuration:</h3>";
echo "<pre>";
echo "Host: {$config['host']}\n";
echo "Username: {$config['username']}\n";
echo "Password: " . str_repeat('*', strlen($config['password'])) . "\n";
echo "Port: {$config['port']}\n";
echo "Encryption: {$config['encryption']}\n";
echo "</pre>";

echo "<hr>";
echo "<h3>Test 1: Basic Connection Test</h3>";

$mail = new PHPMailer(true);

try {
    // Enable verbose debug output
    $mail->SMTPDebug = 3; // 0=off, 1=client, 2=client+server, 3=detailed
    $mail->Debugoutput = function($str, $level) {
        echo htmlspecialchars($str) . "<br>";
    };
    
    $mail->isSMTP();
    $mail->Host = $config['host'];
    $mail->SMTPAuth = true;
    $mail->Username = $config['username'];
    $mail->Password = $config['password'];
    $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
    $mail->Port = $config['port'];
    
    // Timeout settings
    $mail->Timeout = 30;
    $mail->SMTPKeepAlive = false;
    
    // SSL/TLS settings
    $mail->SMTPOptions = array(
        'ssl' => array(
            'verify_peer' => false,
            'verify_peer_name' => false,
            'allow_self_signed' => true
        )
    );

    // Set email content
    $mail->setFrom($config['username'], 'Hera Pheri Bank');
    $mail->addAddress($config['username']); // Send to yourself for testing
    
    $mail->isHTML(true);
    $mail->Subject = 'SMTP Test - ' . date('Y-m-d H:i:s');
    $mail->Body = '<h1>Success!</h1><p>Your SMTP configuration is working correctly.</p>';
    $mail->AltBody = 'Success! Your SMTP configuration is working correctly.';

    echo "<br><strong>Attempting to send email...</strong><br><br>";
    
    if($mail->send()) {
        echo "<br><hr>";
        echo "<h2 style='color: green;'>✓ SUCCESS!</h2>";
        echo "<p>Email sent successfully. Check your inbox at: {$config['username']}</p>";
    }

} catch (Exception $e) {
    echo "<br><hr>";
    echo "<h2 style='color: red;'>✗ FAILED</h2>";
    echo "<p><strong>Error Message:</strong> {$mail->ErrorInfo}</p>";
    echo "<p><strong>Exception:</strong> {$e->getMessage()}</p>";
    
    echo "<hr>";
    echo "<h3>Troubleshooting Tips:</h3>";
    echo "<ul>";
    
    if(strpos($mail->ErrorInfo, 'authenticate') !== false) {
        echo "<li><strong>Authentication Failed:</strong>
            <ul>
                <li>Generate a NEW App Password: <a href='https://myaccount.google.com/apppasswords' target='_blank'>Click Here</a></li>
                <li>Make sure 2-Step Verification is enabled</li>
                <li>Copy the 16-character password WITHOUT spaces</li>
                <li>Update the password in this file and otp_login.php</li>
            </ul>
        </li>";
    }
    
    if(strpos($mail->ErrorInfo, 'Connection') !== false || strpos($mail->ErrorInfo, 'connect') !== false) {
        echo "<li><strong>Connection Failed:</strong>
            <ul>
                <li>Check if your server allows outbound connections on port 587</li>
                <li>Try port 465 with SSL instead of TLS</li>
                <li>Contact your hosting provider about SMTP restrictions</li>
                <li>Check firewall settings</li>
            </ul>
        </li>";
    }
    
    if(strpos($mail->ErrorInfo, 'timed out') !== false) {
        echo "<li><strong>Timeout:</strong>
            <ul>
                <li>Your server may be blocking SMTP ports</li>
                <li>Try increasing timeout value</li>
                <li>Contact hosting provider</li>
            </ul>
        </li>";
    }
    
    echo "</ul>";
}

echo "<hr>";
echo "<h3>Test 2: Trying Alternative Configuration (Port 465/SSL)</h3>";

$mail2 = new PHPMailer(true);

try {
    $mail2->SMTPDebug = 3;
    $mail2->Debugoutput = function($str, $level) {
        echo htmlspecialchars($str) . "<br>";
    };
    
    $mail2->isSMTP();
    $mail2->Host = $config['host'];
    $mail2->SMTPAuth = true;
    $mail2->Username = $config['username'];
    $mail2->Password = $config['password'];
    $mail2->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS; // SSL instead of TLS
    $mail2->Port = 465; // SSL port
    
    $mail2->Timeout = 30;
    
    $mail2->SMTPOptions = array(
        'ssl' => array(
            'verify_peer' => false,
            'verify_peer_name' => false,
            'allow_self_signed' => true
        )
    );

    $mail2->setFrom($config['username'], 'Hera Pheri Bank');
    $mail2->addAddress($config['username']);
    
    $mail2->isHTML(true);
    $mail2->Subject = 'SMTP Test (SSL/465) - ' . date('Y-m-d H:i:s');
    $mail2->Body = '<h1>Success with SSL!</h1><p>Port 465 with SSL is working.</p>';

    echo "<br><strong>Attempting to send via SSL/465...</strong><br><br>";
    
    if($mail2->send()) {
        echo "<br><hr>";
        echo "<h2 style='color: green;'>✓ SUCCESS WITH SSL!</h2>";
        echo "<p>Email sent via port 465. Use this configuration in your otp_login.php</p>";
    }

} catch (Exception $e) {
    echo "<br><hr>";
    echo "<h2 style='color: orange;'>Port 465 also failed</h2>";
    echo "<p>Error: {$mail2->ErrorInfo}</p>";
}

echo "<hr>";
echo "<h3>PHP Environment Info:</h3>";
echo "<pre>";
echo "PHP Version: " . phpversion() . "\n";
echo "OpenSSL: " . (extension_loaded('openssl') ? 'Enabled ✓' : 'Disabled ✗') . "\n";
echo "Socket Support: " . (function_exists('fsockopen') ? 'Enabled ✓' : 'Disabled ✗') . "\n";
echo "allow_url_fopen: " . (ini_get('allow_url_fopen') ? 'Enabled ✓' : 'Disabled ✗') . "\n";
echo "</pre>";

echo "<hr>";
echo "<p><em>If both tests fail, your hosting provider may be blocking SMTP. Consider:</em></p>";
echo "<ul>";
echo "<li>Using a different SMTP service (SendGrid, Mailgun, AWS SES)</li>";
echo "<li>Enabling SMTP in your hosting control panel</li>";
echo "<li>Contacting your hosting support</li>";
echo "</ul>";
?>