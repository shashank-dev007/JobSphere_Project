<?php
// Enable error reporting
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Set JSON response header
header('Content-Type: application/json');

// Database configuration
$host = "localhost";
$dbname = "jobsphere_db";
$username = "jobsphere_user";
$password = "Shashank@4857A";

// Create response array
$response = ['success' => false, 'message' => ''];

try {
    // Validate request method
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        throw new Exception('Only POST requests allowed');
    }

    // Validate required fields
    $requiredFields = ['job_id', 'full_name', 'email', 'phone'];
    foreach ($requiredFields as $field) {
        if (empty($_POST[$field])) {
            throw new Exception("Missing required field: $field");
        }
    }

    // Validate email format
    if (!filter_var($_POST['email'], FILTER_VALIDATE_EMAIL)) {
        throw new Exception('Invalid email format');
    }

    // Database connection
    $conn = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Prepare and execute SQL - USING YOUR ACTUAL COLUMN NAMES
    $stmt = $conn->prepare("INSERT INTO applications 
                          (job_id, applicant_name, applicant_email, phone, cover_letter, applied_at) 
                          VALUES 
                          (:job_id, :applicant_name, :applicant_email, :phone, :cover_letter, NOW())");

    // Sanitize and bind parameters - MATCHING YOUR COLUMN NAMES
    $stmt->bindValue(':job_id', (int)$_POST['job_id'], PDO::PARAM_INT);
    $stmt->bindValue(':applicant_name', trim($_POST['full_name']), PDO::PARAM_STR);
    $stmt->bindValue(':applicant_email', filter_var($_POST['email'], FILTER_SANITIZE_EMAIL), PDO::PARAM_STR);
    $stmt->bindValue(':phone', preg_replace('/[^0-9]/', '', $_POST['phone']), PDO::PARAM_STR);
    $stmt->bindValue(':cover_letter', trim($_POST['cover_letter'] ?? ''), PDO::PARAM_STR);

    if ($stmt->execute()) {
        $response = [
            'success' => true,
            'message' => 'Application submitted successfully. Please email your resume to jobsphere.2025@gmail.com with the Job ID in the subject.'
        ];
    } else {
        throw new Exception('Failed to save application to database');
    }

} catch (Exception $e) {
    $response['message'] = $e->getMessage();
}

// Send JSON response
echo json_encode($response);
?>