<?php
// /public_html/send.php

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
  http_response_code(405);
  exit('Method Not Allowed');
}

// Honeypot spam protection
if (!empty($_POST['website'] ?? '')) {
  http_response_code(200);
  exit('OK');
}

function clean_one_line($v) {
  $v = trim((string)$v);
  $v = str_replace(["\r", "\n"], " ", $v); // Prevent header injection
  return $v;
}

$name    = clean_one_line($_POST['name'] ?? '');
$contact = clean_one_line($_POST['contact'] ?? '');
$service = clean_one_line($_POST['service'] ?? '');
$notes   = trim((string)($_POST['notes'] ?? ''));

if ($name === '' || $contact === '' || $service === '') {
  http_response_code(400);
  exit('Missing required fields.');
}

// Destination email
$to = 'arturo@spotlessslv.com';

$subject = 'New Quick Quote Request - Spotless SLV';

$message =
  "New Quick Quote Request\n\n" .
  "Name: {$name}\n" .
  "Phone/Email: {$contact}\n" .
  "Service: {$service}\n\n" .
  "Notes:\n{$notes}\n\n" .
  "----\nSent from spotlessslv.com\n";

// Use your domain as sender (helps deliverability)
$fromEmail = 'arturo@spotlessslv.com';
$fromName  = 'Spotless SLV';

// If they entered an email, allow direct reply
$replyTo = '';
if (filter_var($contact, FILTER_VALIDATE_EMAIL)) {
  $replyTo = "Reply-To: {$name} <{$contact}>\r\n";
}

$headers =
  "From: {$fromName} <{$fromEmail}>\r\n" .
  $replyTo .
  "MIME-Version: 1.0\r\n" .
  "Content-Type: text/plain; charset=UTF-8\r\n";

$ok = @mail($to, $subject, $message, $headers);

if (!$ok) {
  http_response_code(500);
  exit('Failed to send. Please call or text us at (702) 218-0058.');
}

// Redirect after success
header('Location: thank-you.html');
exit;