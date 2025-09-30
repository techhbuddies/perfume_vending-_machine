<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'PHPMailer/Exception.php';
require 'PHPMailer/PHPMailer.php';
require 'PHPMailer/SMTP.php';

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name    = $_POST['name'] ?? '';
    $email   = $_POST['email'] ?? '';
    $message = $_POST['message'] ?? '';
    $rating  = $_POST['rating'] ?? '';

    if(empty($name) || empty($email) || empty($message) || empty($rating)){
        echo json_encode(['success'=>false, 'error'=>'All fields are required']);
        exit;
    }

    $mail = new PHPMailer(true);

    try {
        // Server settings
        $mail->isSMTP();
        $mail->Host       = 'smtp.gmail.com';
        $mail->SMTPAuth   = true;
        $mail->Username   = 'dhananjaybankar55@gmail.com'; // your Gmail
        $mail->Password   = 'finj eaon ufqh oofw';    // Gmail App Password
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;
        $mail->Port       = 465;

        // Recipients
         $mail->setFrom('bankardhananjayk80@gmail.com', 'Customer Review From Freshify');
        $mail->addAddress('dhananjaybankar55@gmail.com', 'My Project');

        // Content
        $mail->isHTML(true);
        $mail->Subject = "New Customer Review from $name";
        $mail->Body    = "
            <h3>New Customer Review</h3>
            <p><strong>Name:</strong> $name</p>
            <p><strong>Email:</strong> $email</p>
            <p><strong>Rating:</strong> $rating / 5</p>
            <p><strong>Message:</strong><br>$message</p>
        ";

        $mail->send();
        echo json_encode(['success'=>true]);

    } catch (Exception $e) {
        echo json_encode(['success'=>false,'error'=>$mail->ErrorInfo]);
    }

} else {
    echo json_encode(['success'=>false,'error'=>'Invalid request method']);
}
?>
