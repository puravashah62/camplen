<?php include("config/db.php"); ?>
<!DOCTYPE html>
<html>
<head>
    <title>Complaint & Feedback System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="assets/css/style.css" rel="stylesheet">
</head>
<body class="bg-light">

<nav class="navbar navbar-expand-lg navbar-dark bg-primary">
    <div class="container">
        <a class="navbar-brand fw-bold" href="#">Complaint System</a>
        <div>
            <a href="login.php" class="btn btn-light me-2">Login</a>
            <a href="register.php" class="btn btn-outline-light">Register</a>
        </div>
    </div>
</nav>

<div class="container text-center mt-5">
    <div class="card shadow-lg p-5">
        <h2 class="fw-bold text-primary">Personal Complaint & Feedback Management System</h2>
        <p class="mt-3">Submit complaints easily and track their progress online.</p>
        <a href="register.php" class="btn btn-primary btn-lg mt-3">Get Started</a>
    </div>
</div>

<script src="assets/js/script.js"></script>
</body>
</html>
