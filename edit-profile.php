<?php
session_start();
require_once 'db_connection.php';

try {
    if (isset($_SESSION['user_id'])) {
        $stmt = $conn->prepare("SELECT * FROM user_profiles WHERE user_id = ?");
        $stmt->execute([$_SESSION['user_id']]);
        $profile = $stmt->fetch(PDO::FETCH_ASSOC);
    }

    if (empty($profile)) {
        $stmt = $conn->query("SELECT * FROM user_profiles ORDER BY id DESC LIMIT 1");
        $profile = $stmt->fetch(PDO::FETCH_ASSOC);
    }

    if (!$profile) {
        header("Location: create-profile.html");
        exit();
    }
} catch (PDOException $e) {
    die("Database error: " . $e->getMessage());
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Profile | JobSphere</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --primary: #4361ee;
            --primary-light: #eef2ff;
            --secondary: #3f37c9;
            --dark: #1e1e24;
            --light: #f8f9fa;
            --success: #4BB543;
            --shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
            --transition: all 0.3s cubic-bezier(0.25, 0.8, 0.25, 1);
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg, #f8faff 0%, #e6edff 100%);
            color: var(--dark);
            min-height: 100vh;
            overflow-x: hidden;
            position: relative;
            line-height: 1.6;
        }

        /* Floating Background Elements */
        .bg-elements {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            z-index: -1;
            overflow: hidden;
        }

        .bg-element {
            position: absolute;
            border-radius: 50%;
            background: rgba(77, 105, 231, 0.62);
            animation: float 15s linear infinite;
        }

        @keyframes float {
            0% {
                transform: translateY(0) rotate(0deg);
                opacity: 0;
            }
            50% {
                opacity: 0.1;
            }
            100% {
                transform: translateY(-100vh) rotate(360deg);
                opacity: 0;
            }
        }

        /* Main Container */
        .profile-container {
            position: relative;
            z-index: 1;
            background: rgba(255, 255, 255, 0.98);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            max-width: 800px;
            margin: 3rem auto;
            padding: 2.5rem;
            border-radius: 16px;
            box-shadow: var(--shadow);
            border: 1px solid rgba(255, 255, 255, 0.2);
            transform-style: preserve-3d;
            transform: perspective(1000px);
            animation: fadeIn 0.6s ease-out forwards;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }

        h2 {
            color: var(--secondary);
            margin-bottom: 2.5rem;
            text-align: center;
            font-size: 2rem;
            font-weight: 700;
            position: relative;
            padding-bottom: 1rem;
        }

        h2::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 50%;
            transform: translateX(-50%);
            width: 80px;
            height: 4px;
            background: linear-gradient(to right, var(--primary), var(--secondary));
            border-radius: 2px;
        }

        /* Form Group Styling */
        .form-group {
            margin-bottom: 2rem;
            position: relative;
            animation: slideUp 0.5s ease-out forwards;
            opacity: 0;
        }

        @keyframes slideUp {
            from { transform: translateY(10px); opacity: 0; }
            to { transform: translateY(0); opacity: 1; }
        }

        label {
            display: block;
            margin-bottom: 0.8rem;
            font-weight: 600;
            color: var(--secondary);
            font-size: 0.95rem;
            letter-spacing: 0.3px;
        }

        label.required::after {
            content: " *";
            color: #ff4757;
        }

        /* Input Fields */
        .input-wrapper {
            position: relative;
        }

        input, textarea, select {
            width: 100%;
            padding: 1rem 1.2rem;
            border: 2px solid #e6e9f0;
            border-radius: 10px;
            font-size: 1rem;
            font-family: 'Poppins', sans-serif;
            transition: var(--transition);
            background-color: #f8f9ff;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.03);
        }

        input:focus, textarea:focus, select:focus {
            outline: none;
            border-color: var(--primary);
            background-color: white;
            box-shadow: 0 5px 15px rgba(67, 97, 238, 0.1);
        }

        textarea {
            min-height: 140px;
            resize: vertical;
            line-height: 1.6;
        }

        /* File Upload Section */
        .file-upload-container {
            margin-top: 1rem;
        }

        .file-upload-wrapper {
            position: relative;
            border: 2px dashed rgba(67, 97, 238, 0.3);
            border-radius: 12px;
            padding: 2.5rem 1.5rem;
            text-align: center;
            transition: var(--transition);
            background-color: rgba(67, 97, 238, 0.02);
            cursor: pointer;
            overflow: hidden;
        }

        .file-upload-wrapper:hover {
            border-color: var(--primary);
            background-color: rgba(67, 97, 238, 0.05);
        }

        .file-upload-icon {
            font-size: 2.2rem;
            color: var(--primary);
            margin-bottom: 1rem;
            transition: var(--transition);
        }

        .file-upload-text {
            font-size: 1rem;
            color: var(--dark);
            margin-bottom: 0.5rem;
            font-weight: 500;
        }

        .file-upload-info {
            font-size: 0.85rem;
            color: #777;
        }

        .file-input {
            position: absolute;
            width: 100%;
            height: 100%;
            top: 0;
            left: 0;
            opacity: 0;
            cursor: pointer;
        }

        .file-preview {
            margin-top: 1.5rem;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .current-photo {
            width: 120px;
            height: 120px;
            border-radius: 50%;
            object-fit: cover;
            border: 4px solid white;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.1);
            transition: var(--transition);
        }

        .current-photo:hover {
            transform: scale(1.05);
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.15);
        }

        /* Resume Preview */
        .resume-preview {
            margin-top: 1.5rem;
            padding: 1rem;
            background-color: var(--primary-light);
            border-radius: 8px;
            display: flex;
            align-items: center;
            gap: 1rem;
        }

        .resume-icon {
            font-size: 2rem;
            color: var(--primary);
        }

        .resume-info {
            flex: 1;
        }

        .resume-name {
            font-weight: 600;
            margin-bottom: 0.3rem;
        }

        .resume-download {
            color: var(--primary);
            text-decoration: none;
            font-size: 0.9rem;
            display: inline-flex;
            align-items: center;
            gap: 0.3rem;
        }

        .resume-download:hover {
            text-decoration: underline;
        }

        /* Submit Button */
        .submit-btn {
            background: linear-gradient(135deg, var(--primary) 0%, var(--secondary) 100%);
            color: white;
            border: none;
            padding: 1.1rem;
            border-radius: 10px;
            font-size: 1.05rem;
            font-weight: 600;
            cursor: pointer;
            width: 100%;
            margin-top: 1.5rem;
            transition: var(--transition);
            box-shadow: 0 4px 15px rgba(67, 97, 238, 0.3);
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
        }

        .submit-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(67, 97, 238, 0.4);
        }

        /* Responsive Design */
        @media (max-width: 768px) {
            .profile-container {
                margin: 1.5rem;
                padding: 1.8rem;
            }
            
            h2 {
                font-size: 1.6rem;
                margin-bottom: 2rem;
            }
            
            .current-photo {
                width: 100px;
                height: 100px;
            }
        }
    </style>
</head>
<body>
    <!-- Background Elements -->
    <div class="bg-elements" id="bgElements"></div>

    <!-- Profile Form Container -->
    <div class="profile-container">
        <h2><i class="fas fa-user-edit" style="margin-right: 0.5rem;"></i> Edit Your Profile</h2>

        <form action="update-profile.php" method="POST" enctype="multipart/form-data">
            <!-- Profile Photo Upload -->
            <div class="form-group" style="animation-delay: 0.1s">
                <label for="profile-photo">Profile Photo</label>
                <div class="file-upload-container">
                    <?php if (!empty($profile['photo_path'])): ?>
                        <div class="file-preview">
                            <img src="<?= htmlspecialchars($profile['photo_path']) ?>" class="current-photo" alt="Profile Photo">
                        </div>
                    <?php endif; ?>
                    <div class="file-upload-wrapper">
                        <div class="file-upload-icon">
                            <i class="fas fa-cloud-upload-alt"></i>
                        </div>
                        <div class="file-upload-text">Click to upload or drag and drop</div>
                        <div class="file-upload-info">JPG, PNG (Max. 5MB)</div>
                        <input type="file" id="profile-photo" name="photo" class="file-input" accept="image/*">
                    </div>
                </div>
            </div>

            <!-- Resume Upload -->
            <div class="form-group" style="animation-delay: 0.15s">
                <label for="resume">Resume</label>
                <div class="file-upload-container">
                    <?php if (!empty($profile['resume_path'])): ?>
                        <div class="resume-preview">
                            <div class="resume-icon">
                                <i class="fas fa-file-pdf"></i>
                            </div>
                            <div class="resume-info">
                                <div class="resume-name">Current Resume</div>
                                <a href="<?= htmlspecialchars($profile['resume_path']) ?>" class="resume-download" target="_blank">
                                    <i class="fas fa-download"></i> Download
                                </a>
                            </div>
                        </div>
                    <?php endif; ?>
                    <div class="file-upload-wrapper">
                        <div class="file-upload-icon">
                            <i class="fas fa-file-upload"></i>
                        </div>
                        <div class="file-upload-text">Click to upload or drag and drop</div>
                        <div class="file-upload-info">PDF, DOC, DOCX (Max. 10MB)</div>
                        <input type="file" id="resume" name="resume" class="file-input" accept=".pdf,.doc,.docx">
                    </div>
                </div>
            </div>

            <!-- Personal Information -->
            <div class="form-group" style="animation-delay: 0.2s">
                <label for="fullname" class="required">Full Name</label>
                <div class="input-wrapper">
                    <input type="text" id="fullname" name="fullname" value="<?= htmlspecialchars($profile['fullname'] ?? '') ?>" required>
                </div>
            </div>

            <div class="form-group" style="animation-delay: 0.3s">
                <label for="email" class="required">Email</label>
                <div class="input-wrapper">
                    <input type="email" id="email" name="email" value="<?= htmlspecialchars($profile['email'] ?? '') ?>" required>
                </div>
            </div>

            <div class="form-group" style="animation-delay: 0.4s">
                <label for="phone" class="required">Phone</label>
                <div class="input-wrapper">
                    <input type="tel" id="phone" name="phone" value="<?= htmlspecialchars($profile['phone'] ?? '') ?>" required>
                </div>
            </div>

            <!-- Professional Information -->
            <div class="form-group" style="animation-delay: 0.5s">
                <label for="headline">Professional Headline</label>
                <div class="input-wrapper">
                    <input type="text" id="headline" name="headline" value="<?= htmlspecialchars($profile['headline'] ?? '') ?>" placeholder="E.g. Senior Graphic Designer">
                </div>
            </div>

            <div class="form-group" style="animation-delay: 0.6s">
                <label for="summary">About Me / Summary</label>
                <div class="input-wrapper">
                    <textarea id="summary" name="summary" placeholder="Tell us about yourself..."><?= htmlspecialchars($profile['summary'] ?? '') ?></textarea>
                </div>
            </div>

            <div class="form-group" style="animation-delay: 0.7s">
                <label for="skills">Skills (comma separated)</label>
                <div class="input-wrapper">
                    <input type="text" id="skills" name="skills" value="<?= htmlspecialchars($profile['skills'] ?? '') ?>" placeholder="E.g. Photoshop, Illustrator, UI/UX Design">
                </div>
            </div>

            <div class="form-group" style="animation-delay: 0.8s">
                <label for="experience">Work Experience</label>
                <div class="input-wrapper">
                    <textarea id="experience" name="experience" placeholder="Describe your work experience..."><?= htmlspecialchars($profile['experience'] ?? '') ?></textarea>
                </div>
            </div>

            <div class="form-group" style="animation-delay: 0.9s">
                <label for="education">Education</label>
                <div class="input-wrapper">
                    <textarea id="education" name="education" placeholder="List your educational background..."><?= htmlspecialchars($profile['education'] ?? '') ?></textarea>
                </div>
            </div>

            <button type="submit" class="submit-btn" style="animation-delay: 1s">
                <i class="fas fa-save"></i> Update Profile
            </button>
        </form>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Create floating background elements
            const bgContainer = document.getElementById('bgElements');
            for (let i = 0; i < 15; i++) {
                const element = document.createElement('div');
                element.classList.add('bg-element');
                
                const size = Math.random() * 200 + 50;
                const posX = Math.random() * 100;
                const posY = Math.random() * 100;
                const delay = Math.random() * 15;
                const duration = Math.random() * 20 + 10;
                
                element.style.width = `${size}px`;
                element.style.height = `${size}px`;
                element.style.left = `${posX}%`;
                element.style.top = `${posY}%`;
                element.style.animationDelay = `${delay}s`;
                element.style.animationDuration = `${duration}s`;
                
                bgContainer.appendChild(element);
            }

            // Stagger animations for form groups
            document.querySelectorAll('.form-group').forEach((group, index) => {
                group.style.animationDelay = `${0.1 + (index * 0.1)}s`;
            });

            // File upload interaction for both photo and resume
            const fileInputs = document.querySelectorAll('.file-input');
            
            fileInputs.forEach(input => {
                const uploadWrapper = input.closest('.file-upload-wrapper');
                
                input.addEventListener('change', function() {
                    if (this.files && this.files[0]) {
                        uploadWrapper.style.borderColor = 'var(--primary)';
                        const textElement = uploadWrapper.querySelector('.file-upload-text');
                        if (textElement) {
                            textElement.textContent = this.files[0].name;
                        }
                    }
                });
                
                uploadWrapper.addEventListener('dragover', function(e) {
                    e.preventDefault();
                    this.style.borderColor = 'var(--primary)';
                    this.style.backgroundColor = 'rgba(67, 97, 238, 0.1)';
                });
                
                uploadWrapper.addEventListener('dragleave', function() {
                    this.style.borderColor = 'rgba(67, 97, 238, 0.3)';
                    this.style.backgroundColor = 'rgba(67, 97, 238, 0.02)';
                });
                
                uploadWrapper.addEventListener('drop', function(e) {
                    e.preventDefault();
                    this.style.borderColor = 'rgba(67, 97, 238, 0.3)';
                    this.style.backgroundColor = 'rgba(67, 97, 238, 0.02)';
                    if (e.dataTransfer.files.length) {
                        const fileInput = this.querySelector('.file-input');
                        fileInput.files = e.dataTransfer.files;
                        const textElement = this.querySelector('.file-upload-text');
                        if (textElement) {
                            textElement.textContent = e.dataTransfer.files[0].name;
                        }
                    }
                });
            });
        });
    </script>
</body>
</html>