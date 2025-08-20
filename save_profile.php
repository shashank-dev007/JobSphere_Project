<?php
// Enable error reporting for debugging
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Database connection
$host = "localhost";
$dbname = "jobsphere_db";
$username = "jobsphere_user";
$password = "Shashank@4857A"; // Change to your DB password

try {
    $conn = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch(PDOException $e) {
    die("Database connection failed: " . $e->getMessage());
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Handle photo upload
    $photoPath = '';
    if (isset($_FILES['photo']) && $_FILES['photo']['error'] === UPLOAD_ERR_OK) {
        $photoDir = 'uploads/photos/';
        if (!file_exists($photoDir)) {
            mkdir($photoDir, 0777, true);
        }
        $photoName = uniqid() . '_' . basename($_FILES['photo']['name']);
        $photoTarget = $photoDir . $photoName;
        $photoType = strtolower(pathinfo($photoTarget, PATHINFO_EXTENSION));
        if (in_array($photoType, ['jpg', 'jpeg', 'png', 'gif'])) {
            move_uploaded_file($_FILES['photo']['tmp_name'], $photoTarget);
            $photoPath = $photoTarget;
        }
    }

    // Handle resume upload
    $resumePath = '';
    if (isset($_FILES['resume']) && $_FILES['resume']['error'] === UPLOAD_ERR_OK) {
        $resumeDir = 'uploads/resumes/';
        if (!file_exists($resumeDir)) {
            mkdir($resumeDir, 0777, true);
        }
        $resumeName = uniqid() . '_' . basename($_FILES['resume']['name']);
        $resumeTarget = $resumeDir . $resumeName;
        $resumeType = strtolower(pathinfo($resumeTarget, PATHINFO_EXTENSION));
        if (in_array($resumeType, ['pdf', 'doc', 'docx'])) {
            move_uploaded_file($_FILES['resume']['tmp_name'], $resumeTarget);
            $resumePath = $resumeTarget;
        }
    }

    // Sanitize and collect other fields
    $fullname   = htmlspecialchars($_POST['fullname']);
    $email      = filter_var($_POST['email'], FILTER_SANITIZE_EMAIL);
    $phone      = htmlspecialchars($_POST['phone']);
    $headline   = htmlspecialchars($_POST['headline']);
    $summary    = htmlspecialchars($_POST['summary']);
    $skills     = htmlspecialchars($_POST['skills']);
    $experience = htmlspecialchars($_POST['experience'] ?? '');
    $education  = htmlspecialchars($_POST['education'] ?? '');

    // Insert profile into database
    $stmt = $conn->prepare("INSERT INTO user_profiles 
        (photo_path, fullname, email, phone, headline, summary, skills, experience, education, resume_path)
        VALUES
        (:photo_path, :fullname, :email, :phone, :headline, :summary, :skills, :experience, :education, :resume_path)");

    $stmt->execute([
        ':photo_path'   => $photoPath,
        ':fullname'     => $fullname,
        ':email'        => $email,
        ':phone'        => $phone,
        ':headline'     => $headline,
        ':summary'      => $summary,
        ':skills'       => $skills,
        ':experience'   => $experience,
        ':education'    => $education,
        ':resume_path'  => $resumePath
    ]);

    // Redirect or show success message
    header("Location: profile_success.html");
    exit();
} else {
    echo "Invalid request.";
}
?>
