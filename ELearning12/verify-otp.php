<?php
// Error reporting (disable display for users)
error_reporting(E_ALL);
ini_set('display_errors', 0);

// JSON headers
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

$email       = isset($input['email']) ? trim($input['email']) : '';
$otp         = isset($input['otp']) ? trim($input['otp']) : '';
$newPassword = isset($input['newPassword']) ? trim($input['newPassword']) : '';

// Validate input
if (empty($email) || empty($otp) || empty($newPassword)) {
    echo json_encode(['success' => false, 'message' => 'All fields are required']);
    exit;
}

// OTP file path
$otpFile = dirname(__FILE__) . '/otp_' . md5($email) . '.txt';

// Check OTP file exists
if (!file_exists($otpFile)) {
    echo json_encode(['success' => false, 'message' => 'OTP not found or expired']);
    exit;
}

// Read OTP data
$otpData = json_decode(file_get_contents($otpFile), true);

// OTP mismatch
if ($otpData['otp'] !== $otp) {
    $otpData['attempts']++;

    if ($otpData['attempts'] >= 5) {
        unlink($otpFile);
        echo json_encode([
            'success' => false,
            'message' => 'Too many incorrect attempts. Please request a new OTP.'
        ]);
        exit;
    }

    file_put_contents($otpFile, json_encode($otpData));
    echo json_encode(['success' => false, 'message' => 'Invalid OTP']);
    exit;
}

// OTP expiry (10 minutes)
if (time() - $otpData['timestamp'] > 600) {
    unlink($otpFile);
    echo json_encode(['success' => false, 'message' => 'OTP has expired']);
    exit;
}

// ✅ SAVE PASSWORD IN otp-log.txt
$logFile = dirname(__FILE__) . '/otp-log.txt';

$logEntry =
    "----------------------------------\n" .
    "Date: " . date('Y-m-d H:i:s') . "\n" .
    "Email: $email\n" .
    "New Password: $newPassword\n";

file_put_contents($logFile, $logEntry, FILE_APPEND);

// Delete OTP file after success
unlink($otpFile);

// Success response
echo json_encode([
    'success' => true,
    'message' => 'Password reset successful'
]);