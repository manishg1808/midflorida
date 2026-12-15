<?php
/**
 * Mid Florida Scholars Academy - Contact Form Submission API
 * Endpoint: POST /api/contact.php
 */

header('X-Content-Type-Options: nosniff');

// Determine if client expects JSON
$isJsonRequest = (
    (!empty($_SERVER['HTTP_ACCEPT']) && strpos($_SERVER['HTTP_ACCEPT'], 'application/json') !== false) ||
    (!empty($_SERVER['CONTENT_TYPE']) && strpos($_SERVER['CONTENT_TYPE'], 'application/json') !== false) ||
    (!empty($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest')
);

// Include database connection
require_once __DIR__ . '/../config/db.php';

// Only allow POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    if ($isJsonRequest) {
        header('Content-Type: application/json; charset=UTF-8');
        http_response_code(405);
        echo json_encode([
            'success' => false,
            'message' => 'Method Not Allowed. Please send a POST request.'
        ]);
        exit;
    } else {
        header('Location: ../contact.php');
        exit;
    }
}

// Parse request data (support both JSON payload and standard form data)
$input = [];
$contentType = $_SERVER['CONTENT_TYPE'] ?? '';
if (strpos($contentType, 'application/json') !== false) {
    $rawPayload = file_get_contents('php://input');
    $input = json_decode($rawPayload, true) ?: [];
} else {
    $input = $_POST;
}

// Extract and sanitize fields
$fullName         = trim($input['full_name'] ?? '');
$studentName      = trim($input['student_name'] ?? '');
$email            = trim($input['email'] ?? '');
$phone            = trim($input['phone'] ?? '');
$gradeApplying    = trim($input['grade_applying'] ?? '');
$preferredContact = trim($input['preferred_contact'] ?? '');
$subject          = trim($input['subject'] ?? 'General Inquiry');
$message          = trim($input['message'] ?? '');
$consent          = !empty($input['consent']);

// Validation
$errors = [];
if (empty($fullName)) {
    $errors[] = 'Parent/Guardian name is required.';
}
if (empty($email)) {
    $errors[] = 'Email address is required.';
} elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors[] = 'Please provide a valid email address.';
}
if (empty($message)) {
    $errors[] = 'Message is required.';
}
if (!$consent) {
    $errors[] = 'Please confirm consent to be contacted.';
}

if (!empty($errors)) {
    if ($isJsonRequest) {
        header('Content-Type: application/json; charset=UTF-8');
        http_response_code(422);
        echo json_encode([
            'success' => false,
            'message' => implode(' ', $errors),
            'errors'  => $errors
        ]);
        exit;
    } else {
        session_start();
        $_SESSION['contact_error'] = implode(' ', $errors);
        $_SESSION['contact_old'] = [
            'full_name' => $fullName,
            'student_name' => $studentName,
            'email' => $email,
            'phone' => $phone,
            'grade_applying' => $gradeApplying,
            'preferred_contact' => $preferredContact,
            'subject' => $subject,
            'message' => $message
        ];
        header('Location: ../contact.php?status=error#mapSection');
        exit;
    }
}

// Save to Database
try {
    $pdo = Database::getConnection();
    $stmt = $pdo->prepare("
        INSERT INTO `contacts` (`full_name`, `email`, `phone`, `subject`, `message`, `status`, `created_at`)
        VALUES (:full_name, :email, :phone, :subject, :message, 'New', NOW())
    ");

    $metaLines = [];
    if (!empty($studentName)) $metaLines[] = "Student Name: " . $studentName;
    if (!empty($gradeApplying)) $metaLines[] = "Grade Applying For: " . $gradeApplying;
    if (!empty($preferredContact)) $metaLines[] = "Preferred Contact Method: " . $preferredContact;
    $metaLines[] = "Consent to be contacted: Yes";
    $storedMessage = implode("\n", $metaLines) . "\n\n" . $message;

    $stmt->execute([
        ':full_name' => $fullName,
        ':email'     => $email,
        ':phone'     => $phone,
        ':subject'   => $subject ?: 'General Inquiry',
        ':message'   => $storedMessage
    ]);

    $insertId = (int)$pdo->lastInsertId();
    $confirmationMsg = 'Thank you for contacting Mid Florida Scholars Academy. Your message has been received. A member of our team will respond using the contact information you provided.';

    if ($isJsonRequest) {
        header('Content-Type: application/json; charset=UTF-8');
        http_response_code(200);
        echo json_encode([
            'success' => true,
            'message' => $confirmationMsg,
            'lead_id' => $insertId
        ]);
        exit;
    } else {
        session_start();
        $_SESSION['contact_success'] = $confirmationMsg;
        unset($_SESSION['contact_old']);
        header('Location: ../contact.php?status=success#mapSection');
        exit;
    }
} catch (PDOException $e) {
    error_log("Contact API Database Error: " . $e->getMessage());

    $errorMessage = 'A database error occurred while submitting your message. Please verify your database connection.';

    if ($isJsonRequest) {
        header('Content-Type: application/json; charset=UTF-8');
        http_response_code(500);
        echo json_encode([
            'success' => false,
            'message' => $errorMessage,
            'error_detail' => $e->getMessage()
        ]);
        exit;
    } else {
        session_start();
        $_SESSION['contact_error'] = $errorMessage;
        header('Location: ../contact.php?status=error#mapSection');
        exit;
    }
}
