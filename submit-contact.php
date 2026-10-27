<?php
declare(strict_types=1);
require_once __DIR__ . '/includes/functions.php';
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: contact.php'); exit;
}
$first = trim((string)($_POST['first_name'] ?? ''));
$last = trim((string)($_POST['last_name'] ?? ''));
$email = trim((string)($_POST['email'] ?? ''));
$interest = trim((string)($_POST['interest'] ?? ''));
$message = trim((string)($_POST['message'] ?? ''));
$consent = isset($_POST['consent']) ? 1 : 0;
$allowed = ['Booking a private viewing','A specific vehicle','Selling or trading my car','General enquiry'];
$errors = [];
if ($first === '' || mb_strlen($first) > 100) $errors[] = 'Please enter a valid first name.';
if ($last === '' || mb_strlen($last) > 100) $errors[] = 'Please enter a valid last name.';
if (!filter_var($email, FILTER_VALIDATE_EMAIL) || mb_strlen($email) > 190) $errors[] = 'Please enter a valid email address.';
if (!in_array($interest, $allowed, true)) $errors[] = 'Please select an enquiry type.';
if (mb_strlen($message) > 5000) $errors[] = 'Your message is too long.';
if (!$consent) $errors[] = 'Please confirm that we may contact you.';
if ($errors) {
    http_response_code(422);
    $errorMessage = implode(' ', $errors);
} else {
    try {
        require_once __DIR__ . '/includes/db.php';
        $stmt = $pdo->prepare('INSERT INTO inquiries (first_name,last_name,email,interest,message,consent) VALUES (:first,:last,:email,:interest,:message,:consent)');
        $stmt->execute(['first'=>$first,'last'=>$last,'email'=>$email,'interest'=>$interest,'message'=>$message,'consent'=>$consent]);
        header('Location: contact.php?sent=1'); exit;
    } catch (Throwable $e) {
        error_log('Aurum contact submission failed: ' . $e->getMessage());
        http_response_code(500);
        $errorMessage = 'We could not save your enquiry right now. Please try again later.';
    }
}
?><!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Enquiry status | Aurum Motors</title><link rel="stylesheet" href="style.css"></head><body><main class="container" style="padding:100px 0;max-width:760px"><div class="eyebrow"><span class="eyebrow-line"></span> AURUM MOTORS</div><h1 style="font-size:48px;margin:25px 0 15px">Let's get this <em>right.</em></h1><p style="margin-bottom:25px"><?= e($errorMessage ?? 'Something went wrong.') ?></p><a class="btn btn-dark" href="contact.php">Back to contact <span>↗</span></a></main></body></html>
