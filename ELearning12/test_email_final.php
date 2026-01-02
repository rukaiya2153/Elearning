<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;
use PHPMailer\PHPMailer\SMTP;

require 'PHPMailer/Exception.php';
require 'PHPMailer/PHPMailer.php';
require 'PHPMailer/SMTP.php';

$mail = new PHPMailer(true);

echo "<h2>Testing Email to Your Real Account</h2>";
echo "<p>Sending to: <strong>rukaiyams5253@gmail.com</strong></p>";

try {
    // Server settings
    $mail->SMTPDebug = SMTP::DEBUG_SERVER;
    $mail->isSMTP();
    $mail->Host       = 'smtp.gmail.com';
    $mail->SMTPAuth   = true;
    $mail->Username   = 'r52401563@gmail.com';
    $mail->Password   = 'umzw tngh yzdz bysp';
    $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
    $mail->Port       = 587;

    // Recipients
    $mail->setFrom('r52401563@gmail.com', 'LearnHub Test');
    $mail->addAddress('rukaiyams5253@gmail.com'); // YOUR REAL EMAIL

    // Content
    $mail->isHTML(true);
    $mail->Subject = '✅ Test Email Working! - ' . date('Y-m-d H:i:s');
    $mail->Body    = '
    <div style="font-family: Arial, sans-serif; max-width: 600px; margin: 0 auto; padding: 20px; border: 1px solid #ddd; border-radius: 10px;">
        <h1 style="color: green;">✅ Email Test Successful!</h1>
        <p>Hello Rukaiya,</p>
        <p>If you are reading this, it means:</p>
        <ul>
            <li>✅ PHPMailer is working correctly</li>
            <li>✅ Gmail SMTP is configured properly</li>
            <li>✅ Your app password is correct</li>
            <li>✅ Your XAMPP can send emails</li>
        </ul>
        <p>Now you can use the OTP system on your e-learning website!</p>
        <hr>
        <p><strong>Timestamp:</strong> ' . date('Y-m-d H:i:s') . '</p>
    </div>
    ';
    
    $mail->AltBody = 'Test email successful! PHPMailer is working.';

    echo "<p>Attempting to send email...</p>";
    
    // Capture debug output
    ob_start();
    $mail->send();
    $debugOutput = ob_get_clean();
    
    echo "<h3 style='color:green;'>✅ Email sent successfully!</h3>";
    echo "<p>Please check your email at <strong>rukaiyams5253@gmail.com</strong> (check spam folder too).</p>";
    
    echo "<h4>Debug Information:</h4>";
    echo "<pre>" . htmlspecialchars($debugOutput) . "</pre>";
    
} catch (Exception $e) {
    echo "<h3 style='color:red;'>❌ Error: Message could not be sent.</h3>";
    echo "<p><strong>Mailer Error:</strong> " . $mail->ErrorInfo . "</p>";
    
    // Suggestions
    echo "<h4>Common Solutions:</h4>";
    echo "<ol>
    <li>Check if app password is correct: 'umzw tngh yzdz bysp'</li>
    <li>Enable 2-Step Verification on Google account</li>
    <li>Allow less secure apps: https://myaccount.google.com/lesssecureapps</li>
    <li>Unlock Captcha: https://accounts.google.com/DisplayUnlockCaptcha</li>
    </ol>";
}
?>