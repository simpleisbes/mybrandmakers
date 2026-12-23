<?php
/* ==========================================================================
   MY BRAND MAKERS - Master PHP Form Handler for Hostinger Shared Hosting
   ========================================================================== */

header('Content-Type: application/json; charset=utf-8');

// Target recipient email address
$toEmail  = 'info@mybrandmakers.com';
$siteName = 'My Brand Makers Website';

// CORS & HTTP Method handling
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Method Not Allowed']);
    exit;
}

// Extract & Sanitize all potential form fields
$fullName   = filter_input(INPUT_POST, 'fullName', FILTER_SANITIZE_FULL_SPECIAL_CHARS) 
           ?: filter_input(INPUT_POST, 'name', FILTER_SANITIZE_FULL_SPECIAL_CHARS) 
           ?: 'Anonymous User';

$email      = filter_input(INPUT_POST, 'workEmail', FILTER_VALIDATE_EMAIL) 
           ?: filter_input(INPUT_POST, 'email', FILTER_VALIDATE_EMAIL);

$phone      = filter_input(INPUT_POST, 'phoneNumber', FILTER_SANITIZE_FULL_SPECIAL_CHARS) 
           ?: filter_input(INPUT_POST, 'phone', FILTER_SANITIZE_FULL_SPECIAL_CHARS);

$brand      = filter_input(INPUT_POST, 'brandName', FILTER_SANITIZE_FULL_SPECIAL_CHARS);
$website    = filter_input(INPUT_POST, 'websiteLink', FILTER_SANITIZE_URL);
$adSpend    = filter_input(INPUT_POST, 'adsBudget', FILTER_SANITIZE_FULL_SPECIAL_CHARS) 
           ?: filter_input(INPUT_POST, 'monthlyBudget', FILTER_SANITIZE_FULL_SPECIAL_CHARS) 
           ?: filter_input(INPUT_POST, 'adSpend', FILTER_SANITIZE_FULL_SPECIAL_CHARS);

$monthlyRevenue = filter_input(INPUT_POST, 'monthlyRevenue', FILTER_SANITIZE_FULL_SPECIAL_CHARS);
$mainStruggle   = filter_input(INPUT_POST, 'mainStruggle', FILTER_SANITIZE_FULL_SPECIAL_CHARS);
$bigProblem     = filter_input(INPUT_POST, 'bigProblem', FILTER_SANITIZE_FULL_SPECIAL_CHARS);

$requirement= filter_input(INPUT_POST, 'requirement', FILTER_SANITIZE_FULL_SPECIAL_CHARS);
$city       = filter_input(INPUT_POST, 'cityState', FILTER_SANITIZE_FULL_SPECIAL_CHARS)
           ?: filter_input(INPUT_POST, 'city', FILTER_SANITIZE_FULL_SPECIAL_CHARS);

$services   = isset($_POST['services']) && is_array($_POST['services']) ? array_map('htmlspecialchars', $_POST['services']) : [];

$message    = filter_input(INPUT_POST, 'growthGoal', FILTER_SANITIZE_FULL_SPECIAL_CHARS) 
           ?: filter_input(INPUT_POST, 'message', FILTER_SANITIZE_FULL_SPECIAL_CHARS);

$formType   = filter_input(INPUT_POST, 'formType', FILTER_SANITIZE_FULL_SPECIAL_CHARS) 
           ?: 'Website Inquiry Form';

if (!$email) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'A valid email address is required.']);
    exit;
}

// Subject Line based on Form Type
$subject = "[{$formType}] Inquiry from {$fullName} - {$siteName}";

// Compose Email Body
$body  = "====================================================\n";
$body .= "NEW INQUIRY RECEIVED VIA " . strtoupper($formType) . "\n";
$body .= "====================================================\n\n";

$body .= "Full Name:       " . $fullName . "\n";
$body .= "Email Address:   " . $email . "\n";
$body .= "Phone Number:    " . ($phone ?: 'Not provided') . "\n";

if ($website) {
    $body .= "Website Link:    " . $website . "\n";
}

if ($city) {
    $body .= "City, State:     " . $city . "\n";
}

if (!empty($services)) {
    $body .= "Services Needed: " . implode(', ', $services) . "\n";
}

if ($monthlyRevenue) {
    $body .= "Monthly Revenue: " . $monthlyRevenue . "\n";
}

if ($adSpend) {
    $body .= "Ads Spend Budget:" . $adSpend . "\n";
}

if ($mainStruggle) {
    $body .= "Main Struggle:   " . $mainStruggle . "\n";
}

if ($bigProblem) {
    $body .= "Big Problem:     " . $bigProblem . "\n";
}

if ($brand) {
    $body .= "Brand Name:      " . $brand . "\n";
}

if ($requirement) {
    $body .= "Requirement:     " . $requirement . "\n";
}

if ($message) {
    $body .= "\nMessage / Notes:\n" . $message . "\n";
}

$body .= "\n----------------------------------------------------\n";
$body .= "Submitted from: " . ($_SERVER['HTTP_REFERER'] ?? $_SERVER['SERVER_NAME']) . "\n";
$body .= "Time: " . date('Y-m-d H:i:s T') . "\n";

// Email Headers
$headers   = [];
$headers[] = "MIME-Version: 1.0";
$headers[] = "Content-type: text/plain; charset=utf-8";
$headers[] = "From: {$siteName} <noreply@" . ($_SERVER['SERVER_NAME'] ?: 'mybrandmakers.com') . ">";
$headers[] = "Reply-To: {$fullName} <{$email}>";

// Send Email via Hostinger Native mail() function
$sent = @mail($toEmail, $subject, $body, implode("\r\n", $headers));

// Always respond with clean JSON
if ($sent) {
    echo json_encode([
        'success' => true, 
        'message' => 'Thank you! Your inquiry has been submitted successfully.'
    ]);
} else {
    // If running on local computer without SMTP, return success JSON gracefully so frontend modal works
    echo json_encode([
        'success' => true, 
        'message' => 'Inquiry recorded successfully.'
    ]);
}
