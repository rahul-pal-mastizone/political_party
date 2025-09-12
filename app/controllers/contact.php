<?php
// Anti-spam: start timer on GET
if ($_SERVER['REQUEST_METHOD'] === 'GET') {
  $_SESSION['form_started'] = time();
  $seo = ['title' => 'Contact'];
  require __DIR__ . '/../views/contact.php';
  return;
}

check_csrf();

$name    = trim($_POST['name'] ?? '');
$email   = trim($_POST['email'] ?? '');
$phone   = trim($_POST['phone'] ?? '');
$message = trim($_POST['message'] ?? '');
$honey   = $_POST['website'] ?? ''; // honeypot (must be empty)

$errors = [];
if ($name === '')    $errors['name'] = 'Name is required';
if ($message === '') $errors['message'] = 'Message is required';
if ($email !== '' && !filter_var($email, FILTER_VALIDATE_EMAIL)) $errors['email'] = 'Invalid email';

// Anti-spam checks
$tooFast = (time() - (int)($_SESSION['form_started'] ?? time())) < 3;
if ($honey !== '') $errors['spam'] = 'Spam detected';
if ($tooFast)      $errors['spam'] = 'Too fast';

if ($errors) {
  $seo = ['title' => 'Contact'];
  require __DIR__ . '/../views/contact.php';
  return;
}

// Save
$st = $pdo->prepare("INSERT INTO form_submissions (form_type,name,email,phone,message) VALUES ('contact',?,?,?,?,?)");
$st->execute([$name,$email,$phone,$message]);

flash('ok','Thanks! Your message has been sent.');
redirect('?v=contact');
