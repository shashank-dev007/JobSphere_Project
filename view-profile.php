<?php
session_start();
require_once 'db_connection.php';

try {
    if (isset($_SESSION['user_id'])) {
        $stmt = $conn->prepare("SELECT * FROM user_profiles WHERE user_id = ?");
        $stmt->execute([$_SESSION['user_id']]);
    } else {
        $stmt = $conn->query("SELECT * FROM user_profiles ORDER BY id DESC LIMIT 1");
    }

    $profile = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$profile) {
        die("<p style='text-align:center;margin-top:40px;'>No profile found. <a href='create-profile.html'>Create your profile</a></p>");
    }
} catch (PDOException $e) {
    die("Database error: Please try again later.");
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title><?= htmlspecialchars($profile['fullname']) ?> | JobSphere</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap"
        rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --primary: #4361ee;
            --primary-light: #eef2ff;
            --secondary: #3f37c9;
            --success: #4BB543;
            --dark: #1e1e24;
            --light: #f8f9fa;
            --shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            --transition: all 0.3s ease;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg, #e0f2ff 0%, #c3d9ff 100%);
            color: var(--dark);
            line-height: 1.6;
            min-height: 100vh;
            overflow-x: hidden;
            position: relative;
        }

        /* Modern Geometric Background */
        .background-shapes {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            z-index: -1;
            overflow: hidden;
        }

        .shape {
            position: absolute;
            opacity: 0.50;
            filter: blur(30px);
            animation: float 25s linear infinite;
        }

        .shape-1 {
            width: 300px;
            height: 300px;
            background: linear-gradient(45deg, var(--primary) 0%, #6a11cb 100%);
            border-radius: 30% 70% 70% 30% / 30% 30% 70% 70%;
            top: 20%;
            left: 10%;
            animation-delay: 0s;
        }

        .shape-2 {
            width: 400px;
            height: 400px;
            background: linear-gradient(45deg, #3f37c9 0%, #4cc9f0 100%);
            border-radius: 60% 40% 30% 70% / 60% 30% 70% 40%;
            top: 60%;
            left: 60%;
            animation-delay: 5s;
        }

        .shape-3 {
            width: 250px;
            height: 250px;
            background: linear-gradient(45deg, #4895ef 0%, #b5179e 100%);
            border-radius: 40% 60% 60% 40% / 70% 50% 50% 30%;
            top: 30%;
            left: 70%;
            animation-delay: 10s;
        }

        .shape-4 {
            width: 350px;
            height: 350px;
            background: linear-gradient(45deg, #560bad 0%, #4361ee 100%);
            border-radius: 50% 50% 20% 80% / 25% 80% 20% 75%;
            top: 70%;
            left: 20%;
            animation-delay: 15s;
        }

        @keyframes float {
            0% {
                transform: translate(0, 0) rotate(0deg);
            }

            25% {
                transform: translate(50px, 50px) rotate(5deg);
            }

            50% {
                transform: translate(100px, 0) rotate(0deg);
            }

            75% {
                transform: translate(50px, -50px) rotate(-5deg);
            }

            100% {
                transform: translate(0, 0) rotate(0deg);
            }
        }

        /* Floating Bubbles */
        .bubbles {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            z-index: -1;
            overflow: hidden;
        }

        .bubble {
            position: absolute;
            bottom: -100px;
            background: #3f37c9;
            border-radius: 50%;
            animation: rise 1s infinite ease-in;
            /* Faster rise (3s) */
            animation-delay: 0s !important;
            /* Force no delay */
        }

        @keyframes rise {
            0% {
                bottom: -100px;
                transform: translateX(0);
                opacity: 0;
            }

            20% {
                opacity: 0.4;
                /* Quick fade-in */
            }

            100% {
                bottom: 100vh;
                transform: translateX(200px);
                opacity: 0;
            }
        }

        /* Glassmorphism Card */
        .profile-card {
            position: relative;
            z-index: 1;
            background: rgb(255, 255, 255);
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
            max-width: 600px;
            margin: 4rem auto;
            padding: 2.5rem;
            border-radius: 20px;
            box-shadow: 0 8px 32px rgba(31, 38, 135, 0.15);
            border: 1px solid rgba(255, 255, 255, 0.18);
            transform-style: preserve-3d;
            transform: perspective(1000px);
            animation: cardEntrance 1s cubic-bezier(0.22, 1, 0.36, 1) forwards;
        }

        @keyframes cardEntrance {
            from {
                opacity: 0;
                transform: perspective(1000px) translateY(50px) rotateX(-10deg);
            }

            to {
                opacity: 1;
                transform: perspective(1000px) translateY(0) rotateX(0);
            }
        }

        /* Profile Header */
        .profile-header {
            display: flex;
            align-items: center;
            margin-bottom: 2rem;
            gap: 1.5rem;
        }

        .profile-pic-container {
            position: relative;
            width: 100px;
            height: 100px;
        }

        .profile-pic-glow {
            position: absolute;
            width: 110%;
            height: 110%;
            top: -5%;
            left: -5%;
            background: radial-gradient(circle, var(--primary) 0%, transparent 70%);
            border-radius: 50%;
            opacity: 0.3;
            filter: blur(10px);
            animation: glow-pulse 2s infinite alternate;
        }

        @keyframes glow-pulse {
            0% {
                opacity: 0.2;
                transform: scale(0.95);
            }

            100% {
                opacity: 0.4;
                transform: scale(1.05);
            }
        }

        .profile-pic {
            width: 100px;
            height: 100px;
            border-radius: 50%;
            object-fit: cover;
            border: 3px solid var(--primary);
            position: relative;
            z-index: 1;
            transition: var(--transition);
        }

        .profile-pic:hover {
            transform: scale(1.05) rotate(5deg);
        }

        .profile-info {
            flex: 1;
        }

        .profile-name {
            font-size: 1.8rem;
            font-weight: 700;
            color: var(--secondary);
            margin-bottom: 0.3rem;
            line-height: 1.2;
        }

        .profile-title {
            font-size: 1.1rem;
            color: var(--primary);
            font-weight: 500;
            margin-bottom: 0.5rem;
        }

        .profile-contact {
            display: flex;
            align-items: center;
            gap: 1rem;
            font-size: 0.95rem;
            color: var(--dark);
            opacity: 0.8;
        }

        .profile-contact i {
            color: var(--primary);
        }

        /* Sections */
        .section {
            margin-bottom: 1.8rem;
            padding-bottom: 1.8rem;
            border-bottom: 1px solid rgba(0, 0, 0, 0.05);
            animation: fadeInUp 0.8s cubic-bezier(0.22, 1, 0.36, 1) forwards;
            opacity: 0;
        }

        @keyframes fadeInUp {
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .section:last-child {
            border-bottom: none;
        }

        .section-title {
            font-size: 1.2rem;
            font-weight: 600;
            color: var(--secondary);
            margin-bottom: 1rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .section-title i {
            color: var(--primary);
        }

        .section-content {
            line-height: 1.7;
            color: var(--dark);
            opacity: 0.9;
        }

        /* Skills */
        .skills {
            display: flex;
            flex-wrap: wrap;
            gap: 0.5rem;
        }

        .skill-tag {
            background: linear-gradient(135deg, var(--primary-light) 0%, #e6f7ff 100%);
            color: var(--primary);
            padding: 0.5rem 1rem;
            border-radius: 50px;
            font-size: 0.9rem;
            font-weight: 500;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.05);
            transition: var(--transition);
            animation: popIn 0.5s cubic-bezier(0.22, 1, 0.36, 1) forwards;
            opacity: 0;
        }

        @keyframes popIn {
            0% {
                opacity: 0;
                transform: scale(0.8);
            }

            100% {
                opacity: 1;
                transform: scale(1);
            }
        }

        .skill-tag:hover {
            transform: translateY(-3px);
            box-shadow: 0 5px 15px rgba(67, 97, 238, 0.1);
        }

        /* Buttons */
        .actions {
            display: flex;
            gap: 1rem;
            margin-top: 2rem;
            justify-content: center;
        }

        .btn {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            padding: 0.8rem 1.8rem;
            border-radius: 50px;
            font-weight: 600;
            text-decoration: none;
            transition: var(--transition);
            animation: fadeIn 1s cubic-bezier(0.22, 1, 0.36, 1) forwards;
            opacity: 0;
        }

        @keyframes fadeIn {
            to {
                opacity: 1;
            }
        }

        .btn-primary {
            background: linear-gradient(135deg, var(--primary) 0%, var(--secondary) 100%);
            color: white;
            box-shadow: 0 4px 15px rgba(67, 97, 238, 0.3);
        }

        .btn-primary:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 25px rgba(67, 97, 238, 0.4);
        }

        .btn-outline {
            border: 2px solid var(--primary);
            color: var(--primary);
        }

        .btn-outline:hover {
            background: var(--primary-light);
        }

        /* Responsive */
        @media (max-width: 768px) {
            .profile-card {
                margin: 2rem 1rem;
                padding: 1.5rem;
            }

            .profile-header {
                flex-direction: column;
                text-align: center;
            }

            .profile-contact {
                justify-content: center;
            }

            .actions {
                flex-direction: column;
            }
        }
    </style>
</head>

<body>
    <!-- Modern Geometric Background -->
    <div class="background-shapes">
        <div class="shape shape-1"></div>
        <div class="shape shape-2"></div>
        <div class="shape shape-3"></div>
        <div class="shape shape-4"></div>
    </div>

    <!-- Floating Bubbles Background -->
    <div class="bubbles" id="bubbles-container"></div>

    <!-- Profile Card -->
    <div class="profile-card">
        <div class="profile-header">
            <div class="profile-pic-container">
                <div class="profile-pic-glow"></div>
                <img src="<?= $profile['photo_path'] ? htmlspecialchars($profile['photo_path']) : 'https://i.ibb.co/0VsDLYV5/default-profile-png.png' ?>"
                    class="profile-pic" alt="Profile Picture">
            </div>
            <div class="profile-info">
                <h1 class="profile-name"><?= htmlspecialchars($profile['fullname']) ?></h1>
                <p class="profile-title"><?= htmlspecialchars($profile['headline']) ?></p>
                <div class="profile-contact">
                    <span><i class="fas fa-envelope"></i> <?= htmlspecialchars($profile['email']) ?></span>
                    <span><i class="fas fa-phone"></i> <?= htmlspecialchars($profile['phone']) ?></span>
                </div>
            </div>
        </div>

        <!-- About Section -->
        <div class="section" style="animation-delay: 0.2s">
            <h3 class="section-title"><i class="fas fa-user"></i> About Me</h3>
            <div class="section-content">
                <?= nl2br(htmlspecialchars($profile['summary'] ?? 'Not specified')) ?>
            </div>
        </div>

        <!-- Skills Section -->
        <div class="section" style="animation-delay: 0.3s">
            <h3 class="section-title"><i class="fas fa-code"></i> Skills</h3>
            <div class="skills">
                <?php
                $skills = isset($profile['skills']) ? explode(',', $profile['skills']) : ['None listed'];
                foreach ($skills as $index => $skill):
                    ?>
                    <span class="skill-tag" style="animation-delay: <?= 0.4 + ($index * 0.1) ?>s">
                        <?= htmlspecialchars(trim($skill)) ?>
                    </span>
                <?php endforeach; ?>
            </div>
        </div>

        <!-- Experience Section -->
        <?php if (!empty($profile['experience'])): ?>
            <div class="section" style="animation-delay: 0.5s">
                <h3 class="section-title"><i class="fas fa-briefcase"></i> Experience</h3>
                <div class="section-content">
                    <?= nl2br(htmlspecialchars($profile['experience'])) ?>
                </div>
            </div>
        <?php endif; ?>

        <!-- Education Section -->
        <?php if (!empty($profile['education'])): ?>
            <div class="section" style="animation-delay: 0.6s">
                <h3 class="section-title"><i class="fas fa-graduation-cap"></i> Education</h3>
                <div class="section-content">
                    <?= nl2br(htmlspecialchars($profile['education'])) ?>
                </div>
            </div>
        <?php endif; ?>

        <!-- Resume Section -->
        <?php if (!empty($profile['resume_path'])): ?>
            <div class="section" style="animation-delay: 0.7s">
                <h3 class="section-title"><i class="fas fa-file-alt"></i> Resume</h3>
                <div class="section-content">
                    <a href="<?= htmlspecialchars($profile['resume_path']) ?>" class="btn btn-primary" target="_blank">
                        <i class="fas fa-download"></i> Download Resume
                    </a>
                </div>
            </div>
        <?php endif; ?>

        <!-- Actions -->
        <div class="actions">
            <a href="edit-profile.php" class="btn btn-primary" style="animation-delay: 0.8s">
                <i class="fas fa-edit"></i> Edit Profile
            </a>
            <a href="header.php" class="btn btn-outline" style="animation-delay: 0.9s">
                <i class="fas fa-home"></i> Home
            </a>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            // Create floating bubbles
            const bubblesContainer = document.getElementById('bubbles-container');
            const bubbleCount = 20;

            for (let i = 0; i < bubbleCount; i++) {
                const bubble = document.createElement('div');
                bubble.classList.add('bubble');

                // Random properties
                const size = Math.random() * 100 + 50;
                const posX = Math.random() * 100;
                const delay = Math.random() * 15;
                const duration = Math.random() * 10 + 10;

                bubble.style.width = `${size}px`;
                bubble.style.height = `${size}px`;
                bubble.style.left = `${posX}%`;
                bubble.style.animationDelay = `${delay}s`;
                bubble.style.animationDuration = `${duration}s`;

                bubblesContainer.appendChild(bubble);
            }

            // Stagger animations
            document.querySelectorAll('.section').forEach((section, index) => {
                section.style.animationDelay = `${0.2 + (index * 0.1)}s`;
            });
        });
    </script>
</body>

</html>