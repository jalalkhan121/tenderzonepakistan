<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>PHPMailer</title>
</head>

<body>
<?php
<?php
// SMTP Settings
$smtp_host = "mail.tenderzonepakistan.com"; // From cPanel → Connect Devices
$smtp_port = 465; // 465 for SSL, 587 for STARTTLS
$smtp_user = "noreply@tenderzonepakistan.com"; // Full email address
$smtp_pass = "YourEmailPassword"; // Exact password

echo "Connecting to SMTP server...\n";

// Use SSL if port is 465
$transport = ($smtp_port == 465) ? "ssl://" : "";
$fp = @fsockopen($transport . $smtp_host, $smtp_port, $errno, $errstr, 10);

if (!$fp) {
    exit("❌ Connection failed: $errstr ($errno)\n");
}

echo "✅ Connected to $smtp_host:$smtp_port\n";

// Read server greeting
echo fgets($fp, 512);

// Send EHLO
fputs($fp, "EHLO test\r\n");
echo fgets($fp, 512);

// Start TLS if using port 587
if ($smtp_port == 587) {
    fputs($fp, "STARTTLS\r\n");
    echo fgets($fp, 512);
    stream_socket_enable_crypto($fp, true, STREAM_CRYPTO_METHOD_TLS_CLIENT);
    fputs($fp, "EHLO test\r\n");
    echo fgets($fp, 512);
}

// AUTH LOGIN
fputs($fp, "AUTH LOGIN\r\n");
echo fgets($fp, 512);

// Send username (base64)
fputs($fp, base64_encode($smtp_user) . "\r\n");
echo fgets($fp, 512);

// Send password (base64)
fputs($fp, base64_encode($smtp_pass) . "\r\n");
$response = fgets($fp, 512);
echo $response;

// Quit
fputs($fp, "QUIT\r\n");
fclose($fp);

// Check if authentication passed
if (strpos($response, "235") !== false) {
    echo "✅ SMTP login successful!\n";
} elseif (strpos($response, "535") !== false) {
    echo "❌ Authentication failed — username or password is wrong, or host is incorrect.\n";
} else {
    echo "⚠️ Unexpected response: $response\n";
}
   
?>
</body>
</html>