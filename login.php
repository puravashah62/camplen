<?php
include("config/db.php");

if(isset($_POST['login'])){

    $email = $_POST['email'];
    $password = $_POST['password'];

    $stmt = $conn->prepare("SELECT * FROM users WHERE email=? AND password=?");
    $stmt->bind_param("ss",$email,$password);
    $stmt->execute();
    $result = $stmt->get_result();

    if($result->num_rows > 0){
        $user = $result->fetch_assoc();

        $_SESSION['user_id'] = $user['id'];
        $_SESSION['role'] = $user['role'];
        $_SESSION['name'] = $user['name'];

        if($user['role'] == 'admin'){
            header("Location: admin/dashboard.php");
        } else {
            header("Location: user/dashboard.php");
        }
        exit();
    } else {
        $error = "Invalid Login Credentials!";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
<title>Login</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="assets/css/style.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">
<div class="card p-4 shadow-lg">
<h3 class="text-center text-primary">Login</h3>

<?php if(isset($error)) echo "<div class='alert alert-danger auto-close'>$error</div>"; ?>

<form method="POST" onsubmit="return validateLogin()">
    <input type="email" name="email" id="email" class="form-control mb-3" placeholder="Email">
    <input type="password" name="password" id="password" class="form-control mb-3" placeholder="Password">
    <button type="submit" name="login" class="btn btn-primary w-100">Login</button>
</form>

<p class="mt-3 text-center">
Don't have account? <a href="register.php">Register</a>
</p>
</div>
</div>

<script src="assets/js/script.js"></script>
</body>
</html>
