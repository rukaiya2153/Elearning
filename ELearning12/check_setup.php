<?php
echo "<h2>Email Setup Check for rukaiyams5253@gmail.com</h2>";

// Check PHPMailer
echo "<h3>1. PHPMailer Check:</h3>";
if (file_exists('PHPMailer/PHPMailer.php')) {
    echo "✅ PHPMailer found<br>";
} else {
    echo "❌ PHPMailer NOT found - Download from: https://github.com/PHPMailer/PHPMailer<br>";
}

// Check Gmail credentials
echo "<h3>2. Gmail Account Check:</h3>";
echo "Sender Email: r52401563@gmail.com<br>";
echo "Recipient Email: rukaiyams5253@gmail.com<br>";

// Check if port 587 is open
echo "<h3>3. Port Check:</h3>";
$host = 'smtp.gmail.com';
$port = 587;
$timeout = 5;

$fp = @fsockopen($host, $port, $errno, $errstr, $timeout);
if ($fp) {
    echo "✅ Port 587 is open for smtp.gmail.com<br>";
    fclose($fp);
} else {
    echo "❌ Cannot connect to smtp.gmail.com:587<br>";
    echo "Error: $errstr ($errno)<br>";
}

// Quick OTP test
echo "<h3>4. Quick OTP Test:</h3>";
echo "<form method='post'>";
echo "<input type='hidden' name='test_email' value='rukaiyams5253@gmail.com'>";
echo "<input type='submit' name='send_test' value='Send Test OTP'>";
echo "</form>";

if (isset($_POST['send_test'])) {
    $otp = rand(100000, 999999);
    echo "<p>Generated OTP: <strong>$otp</strong></p>";
    
    // Save OTP
    $email = 'rukaiyams5253@gmail.com';
    file_put_contents('otp_test.txt', json_encode([
        'email' => $email,
        'otp' => $otp,
        'time' => time()
    ]));
    
    echo "<p>OTP saved to otp_test.txt</p>";
    echo "<p>You can use this OTP in the reset form: <strong>$otp</strong></p>";
}
?>