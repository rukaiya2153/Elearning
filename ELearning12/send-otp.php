<?php
// Enable error reporting
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Include database connection
require_once 'config.php'; // must create $conn

// Load PHPMailer
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;
use PHPMailer\PHPMailer\SMTP;

require 'PHPMailer/Exception.php';
require 'PHPMailer/PHPMailer.php';
require 'PHPMailer/SMTP.php';

// Headers
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST');

// Allow only POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Invalid request method']);
    exit;
}

// Read JSON input
$input = json_decode(file_get_contents('php://input'), true);
$email = isset($input['email']) ? trim($input['email']) : '';

// Validate email
if (empty($email)) {
    echo json_encode(['success' => false, 'message' => 'Email is required']);
    exit;
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    echo json_encode(['success' => false, 'message' => 'Invalid email format']);
    exit;
}

// VERIFY EMAIL FROM DATABASE (users_login)
$stmt = $conn->prepare("SELECT id FROM users_login WHERE email = ?");
$stmt->bind_param("s", $email);
$stmt->execute();
$stmt->store_result();

if ($stmt->num_rows === 0) {
    echo json_encode([
        'success' => false,
        'message' => 'No account found with that email'
    ]);
    exit;
}

$stmt->close();

// Generate 6-digit OTP
$otp = str_pad(rand(0, 999999), 6, '0', STR_PAD_LEFT);

// Store OTP in file
$otpFile = dirname(__FILE__) . '/otp_' . md5($email) . '.txt';
$otpData = [
    'email'     => $email,
    'otp'       => $otp,
    'timestamp' => time(),
    'attempts'  => 0
];
file_put_contents($otpFile, json_encode($otpData));

// Log OTP (for testing only – remove in production)
$logFile = dirname(__FILE__) . '/otp_log.txt';
$logEntry = date('Y-m-d H:i:s') . " | Email: $email | OTP: $otp\n";
file_put_contents($logFile, $logEntry, FILE_APPEND);

// Send email using PHPMailer
$mail = new PHPMailer(true);

try {
    // SMTP settings
    $mail->isSMTP();
    $mail->Host       = 'smtp.gmail.com';
    $mail->SMTPAuth   = true;
    $mail->Username   = 'r52401563@gmail.com';   // your email
    $mail->Password   = 'umzw tngh yzdz bysp';    // app password
    $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
    $mail->Port       = 587;

    // Recipients
    $mail->setFrom('r52401563@gmail.com', 'E Learn');
    $mail->addAddress($email);
    $mail->addReplyTo('r52401563@gmail.com', 'E Learn Support');

    // Content
    $mail->isHTML(true);
    $mail->Subject = 'Your OTP Code - E Learn Password Reset';

    $mail->Body = "
    <h2>E Learn - Password Reset</h2>
    <p>Your One-Time Password (OTP) is:</p>
    <h1 style='letter-spacing:6px;'>$otp</h1>
    <p>This OTP is valid for <strong>10 minutes</strong>.</p>
    <p>If you did not request this, please ignore this email.</p>
    ";

    $mail->AltBody = "Your OTP is: $otp (valid for 10 minutes)";

    $mail->send();

    echo json_encode([
        'success' => true,
        'message' => 'OTP has been sent to your email address'
    ]);

} catch (Exception $e) {

    // Log mail error
    $errorLog = dirname(__FILE__) . '/mail_error.log';
    $errorEntry = date('Y-m-d H:i:s') . " | $email | " . $mail->ErrorInfo . "\n";
    file_put_contents($errorLog, $errorEntry, FILE_APPEND);

    echo json_encode([
        'success' => false,
        'message' => 'Failed to send OTP email'
    ]);
}
?>