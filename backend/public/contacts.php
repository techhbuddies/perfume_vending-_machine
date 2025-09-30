<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;

require 'PHPMailer/Exception.php';
require 'PHPMailer/PHPMailer.php';
require 'PHPMailer/SMTP.php';

$statusMessage = ""; // store result message

if (isset($_POST['submit'])) {
    $name    = $_POST['name'];
    $email   = $_POST['email']; 
    $subject = $_POST['subject'];
    $msg     = $_POST['message'];

    $mail = new PHPMailer(true);

    try {
        //Server settings
        $mail->isSMTP();
        $mail->Host       = 'smtp.gmail.com';
        $mail->SMTPAuth   = true;
        $mail->Username   = 'dhananjaybankar55@gmail.com';   // your Gmail
        $mail->Password   = 'finj eaon ufqh oofw';           // your App Password
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;
        $mail->Port       = 465;

        //Recipients
        $mail->setFrom('bankardhananjayk80@gmail.com', 'Message From Freshify');
        $mail->addAddress('dhananjaybankar55@gmail.com', 'My Project');

        //Content
        $mail->isHTML(true);
        $mail->Subject = $subject;
        $mail->Body    = "Sender Name: $name <br> Sender Email: $email <br> Subject: $subject <br> Message: $msg";

        $mail->send();
        $statusMessage = "<div class='success'>✅ Message Has Been Sent!</div>";
    } catch (Exception $e) {
        $statusMessage = "<div class='alert'>❌ Message could not be sent. Mailer Error: {$mail->ErrorInfo}</div>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Perfume Vending Machine - Contact Us</title>
<link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;600;700&display=swap" rel="stylesheet">
<style>
* { margin:0; padding:0; box-sizing:border-box; font-family:'Montserrat',sans-serif; }
body { background:#f5f5f5; color:#333; scroll-behavior:smooth; }

nav {
    display: flex;
    justify-content: space-between; /* Logo left, menu right */
    align-items: center;
    padding: 20px 50px;
    position: fixed;
    width: 100%;
    top: 0;
    left: 0;
    z-index: 100;
    background: rgba(139, 92, 246, 0.8);
    box-shadow: 0 2px 8px rgba(0,0,0,0.3);
}

nav .logo {
    font-size: 1.8rem;
    font-weight: bold;
    color:#ff6f61;
    cursor:pointer;
}

nav .nav-links {
    display: flex;
    gap: 25px;
}

nav .nav-links a {
    text-decoration: none;
    color: #fff;
    font-weight: 500;
    transition: 0.3s;
}

nav .nav-links a:hover {
    color: #fcd34d;
}

footer {
    text-align: center;
    padding: 20px;
    background: rgba(176, 185, 191, 0.7);
    font-size: 0.9rem;
}
header {
    background-image: url('images/perfume_bg.png');
    background-position: center;
    background-size: cover;
    background-repeat: no-repeat;
    background-attachment: fixed;
    height: 400px;
    color: #fff;
    text-align: center;
    display: flex;
    flex-direction: column;
    justify-content: center;
    align-items: center;
    padding: 0 20px;
}
header h1 { font-size:3rem; text-shadow:2px 2px 8px rgba(0,0,0,0.5); margin-bottom:10px; }
header p { font-size:1.2rem; text-shadow:1px 1px 6px rgba(0,0,0,0.5); }

.container { max-width:800px; margin:100px auto 40px auto; padding:0 20px; }

.section { background:#fff; border-radius:12px; padding:30px 20px; margin-bottom:40px; box-shadow:0 8px 20px rgba(0,0,0,0.08); opacity:0; transform: translateY(50px); transition: all 0.8s ease-out; }
.section.active { opacity:1; transform: translateY(0); }
.section h2 { color:#8b5cf6; margin-bottom:20px; font-size:2rem; text-align:center; }
.section p, .section li { font-size:1rem; margin-bottom:10px; text-align:center; }

form { display:flex; flex-direction:column; gap:15px; }
form input, form textarea { padding:10px; border-radius:6px; border:1px solid #ccc; font-size:1rem; width:100%; }
form textarea { resize: vertical; min-height:120px; }
form button { background:#8b5cf6; color:#fff; border:none; padding:12px; font-size:1rem; border-radius:6px; cursor:pointer; transition:0.3s; }
form button:hover { background:#6d28d9; }

.alert,
.success
{
    width: 400px;
    text-align: center;
    margin: 20px auto;
    color: whitesmoke;
    padding: 8px 0;
    border-radius: 6px;
}
.alert{background-color: rgb(252,59,59);}
.success{background-color: rgb(44,158,24);}


@media(max-width:600px) {
    header h1 { font-size:2rem; }
    nav a { margin:0 10px; font-size:0.9rem; }
}
</style>
</head>
<body>

<nav>
    <div class="logo" onclick="window.location.href='index.html'">Freshify</div>
    <div class="nav-links"> 
    <a href="index.html">Home</a>
  
    </div>
</nav>

<header>
    <h1>Contact Us</h1>
    <p>Get in touch with the Perfume Vending Machine team</p>
</header>

<div class="container">

    <!-- Show status message here -->
    <?php if(!empty($statusMessage)) echo $statusMessage; ?>

    <div class="section">
        <h2>Send Us a Message</h2>
        <form action="contacts.php" method="POST">
            <input type="text" name="name" placeholder="Your Name" required>
            <input type="email" name="email" placeholder="Your Email" required>
            <input type="text" name="subject" placeholder="Subject" required>
            <textarea name="message" placeholder="Your Message" required></textarea>
            <button type="submit" name="submit">Send Message</button>
        </form>
    </div>

    <div class="section">
        <h2>Our Contact Details</h2>
        <p><strong>Email:</strong> info@perfumevending.com</p>
        <p><strong>Phone:</strong> +91 1234567890</p>
        <p><strong>Address:</strong> 123 Perfume Street, Pune, India</p>
    </div>
</div>

<footer>
    &copy; 2025 Perfume Vending Machine Project
</footer>

<script>
// Scroll-triggered fade-in animation
const sections = document.querySelectorAll('.section');

function reveal() {
    let windowBottom = window.innerHeight;
    sections.forEach(section => {
        const sectionTop = section.getBoundingClientRect().top;
        if(sectionTop < windowBottom - 100) section.classList.add('active');
    });
}

window.addEventListener('scroll', reveal);
window.addEventListener('load', reveal);
</script>

</body>
</html>
