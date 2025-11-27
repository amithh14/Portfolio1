<?php
// contact.php
// Basic secure contact handler. Save as contact.php in same folder.
// Note: mail() needs a working MTA on your server (XAMPP, sendmail configured, or real server).
// For local testing with XAMPP, configure sendmail or use SMTP relay libraries (PHPMailer).

header('Content-Type: application/json; charset=utf-8');

function bad($msg){
    echo json_encode(['success' => false, 'error' => $msg]);
    exit;
}

// Only accept POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    bad('Invalid request method');
}

// CSRF not implemented here — for production add CSRF token verification.

// Get & sanitize
$name    = isset($_POST['name'])    ? trim($_POST['name'])    : '';
$email   = isset($_POST['email'])   ? trim($_POST['email'])   : '';
$message = isset($_POST['message']) ? trim($_POST['message']) : '';

// Basic validation
if (empty($name) || mb_strlen($name) < 2) bad('Please provide a valid name.');
if (empty($message) || mb_strlen($message) < 5) bad('Please provide a message.');
if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) bad('Please provide a valid email.');

// Prevent email header injection
$pattern = '/[\r\n]|content-type:|bcc:|cc:/i';
if (preg_match($pattern, $name) || preg_match($pattern, $email)) {
    bad('Invalid input detected.');
}

// Build email
$to = 'Amith14523@gmail.cim'; // recipient (same as provided). Replace if needed.
$subject = "Portfolio contact from {$name}";
$body = "You received a message from your portfolio contact form:\n\n";
$body .= "Name: {$name}\n";
$body .= "Email: {$email}\n\n";
$body .= "Message:\n{$message}\n\n";
$body .= "IP: " . ($_SERVER['REMOTE_ADDR'] ?? 'unknown') . "\n";
$headers = "From: portfolio-form@" . ($_SERVER['SERVER_NAME'] ?? 'localhost') . "\r\n";
$headers .= "Reply-To: {$email}\r\n";
$headers .= "Content-Type: text/plain; charset=utf-8\r\n";

// Try sending
$sent = false;
try {
    // Use mail() for simplicity
    $sent = mail($to, $subject, $body, $headers);
} catch (Exception $e) {
    // ignore
    $sent = false;
}

if ($sent) {
    echo json_encode(['success' => true]);
    exit;
} else {
    // Mail failed — useful debug message
    echo json_encode(['success' => false, 'error' => 'Unable to send email from server. Check mail server configuration.']);
    exit;
}
