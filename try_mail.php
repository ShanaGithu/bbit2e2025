<?php
require 'ClassAutoLoad.php';
require 'vendor/autoload.php'; // Make sure Composer autoload is included

// Import PHPMailer classes into the global namespace
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $userEmail = $_POST['email'] ?? '';
    $userName = $_POST['name'] ?? 'User';

    // Validate email
    if (!filter_var($userEmail, FILTER_VALIDATE_EMAIL)) {
        echo "Invalid email format!";
        exit;
    }

    // Prepare and send email
    $mail = new PHPMailer(true);

    try {
        // Server settings
        $mail->isSMTP();
        $mail->Host       = 'smtp.gmail.com';
        $mail->SMTPAuth   = true;
        $mail->Username   = 'shana.githu@strathmore.edu'; 
        $mail->Password   = 'lnxf nadz dnrx mlib'; 
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;
        $mail->Port       = 465;

        // Recipients
        $mail->setFrom('shana.githu@strathmore.edu', 'BBIT Enterprise');
        $mail->addAddress($userEmail, $userName);

        // Content
        $mail->isHTML(true);
        $mail->Subject = "Welcome, $userName!";
        $mail->Body    = "Hello <b>$userName</b>,<br> Welcome to {$conf['site_name']}!";

        $mail->send();
        echo "Message sent successfully to $userEmail";
    } catch (Exception $e) {
        echo "Message could not be sent. Error: {$mail->ErrorInfo}";
    }
} else {
    echo "Invalid request!";
}
