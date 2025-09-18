<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;

require __DIR__ . '/../../vendor/autoload.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name  = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');

    // ✅ Step 2: Validate email before sending
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        echo "Invalid email address. Please try again.";
        exit;
    }

    $mail = new PHPMailer(true);

    try {
        //Server settings
        $mail->SMTPDebug = SMTP::DEBUG_SERVER;
        $mail->isSMTP();
        $mail->Host       = 'smtp.gmail.com';
        $mail->SMTPAuth   = true;
        $mail->Username   = 'kimberly.lumumba@strathmore.edu';
        $mail->Password   = 'tgyp uadi hfvy iqit';   // Gmail app password
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;
        $mail->Port       = 465;

        //Recipients
        $mail->setFrom('kimberly.lumumba@strathmore.edu', 'Kimberly Lumumba');
        $mail->addAddress($email, $name ?: 'User');   // dynamic recipient

        //Content
        $mail->isHTML(true);
        $mail->Subject = 'Welcome to NextWave Thrifts';
        $mail->Body    = "Welcome to <b>NextWave Thrifts</b>, {$name}!<br>We are excited to see you in our store!";

        $mail->send();
        echo "Welcome email sent to {$email}";
    } catch (Exception $e) {
        echo "Message could not be sent. Mailer Error: {$mail->ErrorInfo}";
    }
}
