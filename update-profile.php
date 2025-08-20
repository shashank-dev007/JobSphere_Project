<?php
session_start();
require_once 'db_connection.php';

// Check if form was submitted
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: edit-profile.php");
    exit();
}

try {
    // Handle profile photo upload
    $photoPath = null;
    if (!empty($_FILES['photo']['name'])) {
        $targetDir = "uploads/profiles/";
        // Create directory if it doesn't exist
        if (!file_exists($targetDir)) {
            mkdir($targetDir, 0755, true);
        }
        $fileExtension = pathinfo($_FILES['photo']['name'], PATHINFO_EXTENSION);
        $newFilename = uniqid() . '.' . $fileExtension;
        $targetFile = $targetDir . $newFilename;
        
        if (move_uploaded_file($_FILES["photo"]["tmp_name"], $targetFile)) {
            $photoPath = $targetFile;
        }
    }

    // Handle resume upload
    $resumePath = null;
    if (!empty($_FILES['resume']['name'])) {
        $targetDir = "uploads/resumes/";
        // Create directory if it doesn't exist
        if (!file_exists($targetDir)) {
            mkdir($targetDir, 0755, true);
        }
        
        // Validate file type
        $allowedTypes = ['pdf', 'doc', 'docx'];
        $fileExtension = strtolower(pathinfo($_FILES['resume']['name'], PATHINFO_EXTENSION));
        
        if (in_array($fileExtension, $allowedTypes)) {
            $newFilename = uniqid() . '.' . $fileExtension;
            $targetFile = $targetDir . $newFilename;
            
            if (move_uploaded_file($_FILES["resume"]["tmp_name"], $targetFile)) {
                $resumePath = $targetFile;
            }
        }
    }

    // Determine which profile to update
    $userId = $_SESSION['user_id'] ?? null;
    
    if ($userId) {
        // Update specific user's profile
        $stmt = $conn->prepare("UPDATE user_profiles SET 
            fullname = ?, 
            email = ?, 
            phone = ?, 
            headline = ?, 
            summary = ?, 
            skills = ?, 
            experience = ?, 
            education = ?,
            photo_path = COALESCE(?, photo_path),
            resume_path = COALESCE(?, resume_path)
            WHERE user_id = ?");
            
        $stmt->execute([
            $_POST['fullname'],
            $_POST['email'],
            $_POST['phone'],
            $_POST['headline'],
            $_POST['summary'],
            $_POST['skills'],
            $_POST['experience'],
            $_POST['education'],
            $photoPath,
            $resumePath,
            $userId
        ]);
    } else {
        // Update the most recent profile (fallback)
        $stmt = $conn->prepare("UPDATE user_profiles SET 
            fullname = ?, 
            email = ?, 
            phone = ?, 
            headline = ?, 
            summary = ?, 
            skills = ?, 
            experience = ?, 
            education = ?,
            photo_path = COALESCE(?, photo_path),
            resume_path = COALESCE(?, resume_path)
            ORDER BY id DESC LIMIT 1");
            
        $stmt->execute([
            $_POST['fullname'],
            $_POST['email'],
            $_POST['phone'],
            $_POST['headline'],
            $_POST['summary'],
            $_POST['skills'],
            $_POST['experience'],
            $_POST['education'],
            $photoPath,
            $resumePath
        ]);
    }

    // Redirect back to view profile
    header("Location: view-profile.php");
    exit();

} catch(PDOException $e) {
    die("Database error: " . $e->getMessage());
}