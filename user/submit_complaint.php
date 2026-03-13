<?php
include("../config/db.php");

if(!isset($_SESSION['user_id'])){
    header("Location: ../login.php");
    exit();
}

if(isset($_POST['submit'])){
    $user_id = $_SESSION['user_id'];
    $subject = $_POST['subject'];
    $category = $_POST['category'];
    $description = $_POST['description'];

    $stmt = $conn->prepare("INSERT INTO complaints (user_id,subject,category,description,created_at) VALUES (?,?,?,?,NOW())");
    $stmt->bind_param("isss",$user_id,$subject,$category,$description);
    $stmt->execute();

    $success = "Complaint Submitted Successfully!";
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Submit Complaint</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="../assets/css/style.css" rel="stylesheet">
</head>
<body>

<?php include("sidebar.php"); ?>

<div class="content">
<h3>Submit Complaint</h3>

<?php if(isset($success)) echo "<div class='alert alert-success auto-close'>$success</div>"; ?>

<form method="POST" onsubmit="return validateComplaint()">
<input type="text" name="subject" class="form-control mb-3" placeholder="Subject">
<select name="category" class="form-control mb-3">
<option>Technical</option>
<option>Service</option>
<option>Billing</option>
<option>Other</option>
</select>
<textarea name="description" class="form-control mb-3" placeholder="Description"></textarea>
<button class="btn btn-primary" name="submit">Submit</button>
</form>

</div>
<script src="../assets/js/script.js"></script>
</body>
</html>
