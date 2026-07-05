<?php
require_once 'config/db.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Student Assignment System</title>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
<link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<nav class="landing-navbar">
    <div class="landing-logo">
        <div class="logo-icon"><i class="fa-solid fa-graduation-cap"></i></div>
        <div>
            Student<br>
            <span style="font-size:11px; color:var(--text-gray); font-weight:400;">Assignment System</span>
        </div>
    </div>
    <div class="landing-nav-links">
        <a href="index.php">Home</a>
        <a href="#how-it-works">How It Works</a>
        <a href="#features">Features</a>
        <a href="#contact">Contact</a>
    </div>
    <div class="landing-nav-actions">
        <a href="login.php" class="btn-outline">Login</a>
        <a href="register.php" class="btn-solid-green">Register</a>
    </div>
</nav>

<!-- Hero Section -->
<section class="hero-section">
    <div class="hero-content">
        <h1>Simplifying Assignments,<br>Empowering <span class="highlight">Education</span></h1>
        <p>A smart way for teachers to create assignments and students to submit and track their work online.</p>
        <div class="hero-buttons">
            <a href="register.php" class="btn-hero-primary">Get Started</a>
            <a href="#how-it-works" class="btn-hero-secondary">Learn More</a>
        </div>
    </div>

    <div class="hero-illustration">
        <img src="assets/images/hero-illustration.svg" alt="Assignment illustration" style="width:100%; max-width:500px;">
    </div>
</section>

<!-- Feature Badges -->
<div class="feature-badges">
    <div class="feature-badge"><i class="fa-solid fa-wand-magic-sparkles"></i> Modern UI/UX</div>
    <div class="feature-badge"><i class="fa-solid fa-shield-halved"></i> Secure &amp; Reliable</div>
    <div class="feature-badge"><i class="fa-solid fa-bolt"></i> Fast &amp; Responsive</div>
    <div class="feature-badge"><i class="fa-solid fa-circle-check"></i> Easy to Use</div>
</div>

<!-- How It Works -->
<section class="how-it-works" id="how-it-works">
    <div class="section-heading">
        <span class="section-tag">HOW IT WORKS</span>
        <h2>Simple Steps to Get Started</h2>
        <p>Understand how the system connects teachers and students in a smooth workflow.</p>
    </div>

    <div class="steps-row">
        <div class="step-card">
            <div class="step-number">1</div>
            <div class="step-icon"><i class="fa-solid fa-user-plus"></i></div>
            <h3>Create an Account</h3>
            <p>Register as a Teacher or Student and log in to your personalized dashboard.</p>
        </div>

        <div class="step-card">
            <div class="step-number">2</div>
            <div class="step-icon"><i class="fa-solid fa-file-circle-plus"></i></div>
            <h3>Assignment Created</h3>
            <p>Teachers create assignments with subject, description, and due date.</p>
        </div>

        <div class="step-card">
            <div class="step-number">3</div>
            <div class="step-icon"><i class="fa-solid fa-cloud-arrow-up"></i></div>
            <h3>Student Submits</h3>
            <p>Students view assignments and upload their work before the deadline.</p>
        </div>

        <div class="step-card">
            <div class="step-number">4</div>
            <div class="step-icon"><i class="fa-solid fa-award"></i></div>
            <h3>Review &amp; Grade</h3>
            <p>Teachers review submissions and assign grades visible to students instantly.</p>
        </div>
    </div>
</section>

<!-- For Teachers / For Students -->
<section class="roles-section" id="features">
    <div class="section-heading">
        <span class="section-tag">FOR EVERYONE</span>
        <h2>Built for Teachers &amp; Students</h2>
        <p>Each role gets a dedicated dashboard designed around what they need to do.</p>
    </div>

    <div class="roles-grid">
        <div class="role-card teacher-card">
            <div class="role-card-header">
                <div class="role-icon blue-bg"><i class="fa-solid fa-chalkboard-user"></i></div>
                <div>
                    <h3>For Teachers</h3>
                    <span>Manage assignments with ease</span>
                </div>
            </div>
            <ul class="role-list">
                <li><i class="fa-solid fa-circle-check"></i> Create assignments with title, subject, description &amp; due date</li>
                <li><i class="fa-solid fa-circle-check"></i> View all submissions from your students in one place</li>
                <li><i class="fa-solid fa-circle-check"></i> Grade submissions and release results instantly</li>
                <li><i class="fa-solid fa-circle-check"></i> Track submission stats from your dashboard</li>
                <li><i class="fa-solid fa-circle-check"></i> Update your profile and manage your account securely</li>
            </ul>
        </div>

        <div class="role-card student-card">
            <div class="role-card-header">
                <div class="role-icon green-bg"><i class="fa-solid fa-user-graduate"></i></div>
                <div>
                    <h3>For Students</h3>
                    <span>Stay on top of your assignments</span>
                </div>
            </div>
            <ul class="role-list">
                <li><i class="fa-solid fa-circle-check"></i> View all assignments with due dates and status</li>
                <li><i class="fa-solid fa-circle-check"></i> Submit work directly with file upload (PDF, DOC, ZIP)</li>
                <li><i class="fa-solid fa-circle-check"></i> Track submission status: Pending, Submitted, Graded</li>
                <li><i class="fa-solid fa-circle-check"></i> See grades and feedback as soon as they're released</li>
                <li><i class="fa-solid fa-circle-check"></i> Never miss a deadline with the built-in calendar view</li>
            </ul>
        </div>
    </div>
</section>

<!-- Footer -->
<footer class="site-footer" id="contact">
    <div class="footer-grid">
        <div class="footer-brand">
            <div class="landing-logo">
                <div class="logo-icon"><i class="fa-solid fa-graduation-cap"></i></div>
                <div>
                    Student<br>
                    <span style="font-size:11px; color:var(--text-gray); font-weight:400;">Assignment System</span>
                </div>
            </div>
            <p>A modern, web-based assignment management platform connecting teachers and students in one simple workflow.</p>
            <div class="footer-socials">
                <a href="#"><i class="fa-brands fa-facebook-f"></i></a>
                <a href="#"><i class="fa-brands fa-twitter"></i></a>
                <a href="#"><i class="fa-brands fa-linkedin-in"></i></a>
                <a href="#"><i class="fa-brands fa-instagram"></i></a>
            </div>
        </div>

        <div class="footer-col">
            <h4>Quick Links</h4>
            <ul>
                <li><a href="index.php">Home</a></li>
                <li><a href="#how-it-works">How It Works</a></li>
                <li><a href="#features">Features</a></li>
                <li><a href="login.php">Login</a></li>
                <li><a href="register.php">Register</a></li>
            </ul>
        </div>

        <div class="footer-col">
            <h4>Resources</h4>
            <ul>
                <li><a href="#">Help Center</a></li>
                <li><a href="#">FAQs</a></li>
                <li><a href="#">Privacy Policy</a></li>
                <li><a href="#">Terms of Service</a></li>
            </ul>
        </div>

        <div class="footer-col">
            <h4>Contact Us</h4>
            <ul class="footer-contact">
                <li><i class="fa-solid fa-envelope"></i> support@studentassignment.com</li>
                <li><i class="fa-solid fa-phone"></i> +92 300 1234567</li>
                <li><i class="fa-solid fa-location-dot"></i> QUEST, Nawabshah, Sindh, Pakistan</li>
            </ul>
        </div>
    </div>

    <div class="footer-bottom">
        <span>&copy; <?= date('Y') ?> Student Assignment System. All rights reserved.</span>
        <span>Built with PHP, MySQL &amp; care.</span>
    </div>
</footer>

</body>
</html>