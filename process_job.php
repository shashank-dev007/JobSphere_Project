<?php
// Database configuration
$host = "localhost";
$dbname = "jobsphere_db";
$username = "jobsphere_user";
$password = "Shashank@4857A"; // Use the password you created

// Connect to database
try {
    $conn = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch(PDOException $e) {
    die("Connection failed: " . $e->getMessage());
}

// Process form data
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Sanitize and validate inputs
    $title = htmlspecialchars($_POST['title']);
    $company = htmlspecialchars($_POST['company']);
    $location = htmlspecialchars($_POST['location']);
    $job_type = $_POST['job_type'];
    $salary = htmlspecialchars($_POST['salary']);
    $description = htmlspecialchars($_POST['description']);
    $requirements = htmlspecialchars($_POST['requirements']);
    $email = filter_var($_POST['email'], FILTER_SANITIZE_EMAIL);

    // Insert into database
    try {
        $stmt = $conn->prepare("INSERT INTO jobs 
                              (title, company, location, job_type, salary, description, requirements, contact_email) 
                              VALUES 
                              (:title, :company, :location, :job_type, :salary, :description, :requirements, :email)");
        
        $stmt->bindParam(':title', $title);
        $stmt->bindParam(':company', $company);
        $stmt->bindParam(':location', $location);
        $stmt->bindParam(':job_type', $job_type);
        $stmt->bindParam(':salary', $salary);
        $stmt->bindParam(':description', $description);
        $stmt->bindParam(':requirements', $requirements);
        $stmt->bindParam(':email', $email);
        
        $stmt->execute();
        
        // Success message
        header("Location: success.html"); // Redirect to success page
        exit();
    } catch(PDOException $e) {
        echo "Error: " . $e->getMessage();
    }
}
?>