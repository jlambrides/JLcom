<?php
// Minimal, hardened contact handler. The only server-side code on the site.
declare(strict_types=1);

function finish(string $path, int $code = 303): never {
    header('Location: ' . $path, true, $code);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    finish('/#contact');
}

$configFile = __DIR__ . '/contact-config.php';
if (!is_file($configFile)) {
    http_response_code(503);
    exit('Contact form is not configured.');
}
$config = require $configFile;

// Same-origin only: reject posts sent from other websites.
$origin = $_SERVER['HTTP_ORIGIN'] ?? '';
if ($origin !== '' && parse_url($origin, PHP_URL_HOST) !== ($_SERVER['HTTP_HOST'] ?? '')) {
    http_response_code(403);
    exit('Forbidden.');
}

// Honeypot: real visitors never see or fill this field. Pretend success to bots.
if (trim((string)($_POST['website'] ?? '')) !== '') {
    finish('/thanks/');
}

$name    = trim((string)($_POST['name'] ?? ''));
$email   = trim((string)($_POST['email'] ?? ''));
$company = trim((string)($_POST['company'] ?? ''));
$message = trim((string)($_POST['message'] ?? ''));

$valid = $name !== '' && mb_strlen($name) <= 100
    && mb_strlen($email) <= 200 && filter_var($email, FILTER_VALIDATE_EMAIL) !== false
    && mb_strlen($company) <= 150
    && $message !== '' && mb_strlen($message) <= 5000
    // No line breaks in anything that goes into a mail header (header injection).
    && !preg_match('/[\r\n]/', $name . $email . $company);

if (!$valid) {
    http_response_code(400);
    exit('Please go back and check the form: name, a valid email and a message are required.');
}

$subject = 'Website message from ' . $name;
$body    = "Name: $name\nEmail: $email\nCompany: $company\n\n$message\n";
$headers = [
    'From'         => $config['site'] . ' <' . $config['from'] . '>',
    'Reply-To'     => $email,
    'Content-Type' => 'text/plain; charset=UTF-8',
];

$sent = mail($config['to'], mb_encode_mimeheader($subject, 'UTF-8'), $body, $headers);
if (!$sent) {
    http_response_code(500);
    exit('Sorry, the message could not be sent. Please try again later.');
}
finish('/thanks/');
