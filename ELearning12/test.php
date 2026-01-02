<?php
// test_email.php
if (mail('your-email@gmail.com', 'Test Email', 'This is a test email from XAMPP')) {
    echo "Email sent successfully!";
} else {
    echo "Email failed. Check your XAMPP mail configuration.";
}
?>