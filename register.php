<?php
include("config/db.php");

if(isset($_POST['register'])){

    $name = $_POST['name'];
    $email = $_POST['email'];
    $password = $_POST['password'];

    $stmt = $conn->prepare("INSERT INTO users (name,email,password,created_at) VALUES (?,?,?,NOW())");
    $stmt->bind_param("sss",$name,$email,$password);

    if($stmt->execute()){
        $success = "Registration Successful!";
    } else {
        $error = "Something went wrong!";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
<title>Register</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="assets/css/style.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">
<div class="card p-4 shadow">
<h3 class="text-center text-primary">User Registration</h3>

<?php if(isset($success)) echo "<div class='alert alert-success auto-close'>$success</div>"; ?>
<?php if(isset($error)) echo "<div class='alert alert-danger'>$error</div>"; ?>

<form method="POST" onsubmit="return validateRegister()">
    <input type="text" name="name" class="form-control mb-3" placeholder="Full Name">
    <input type="email" name="email" class="form-control mb-3" placeholder="Email">
    <input type="password" name="password" class="form-control mb-3" placeholder="Password">
    <button type="submit" name="register" class="btn btn-primary w-100">Register</button>
</form>

<p class="mt-3 text-center">
Already have account? <a href="login.php">Login</a>
</p>

</div>
</div>

<script src="assets/js/script.js"></script>
</body>
</html>
