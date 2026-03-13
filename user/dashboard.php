<?php
include("../config/db.php");

if(!isset($_SESSION['user_id']) || $_SESSION['role'] != 'user'){
    header("Location: ../login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

$total = $conn->query("SELECT COUNT(*) as total FROM complaints WHERE user_id=$user_id")->fetch_assoc()['total'];
?>

<!DOCTYPE html>
<html>
<head>
<title>User Dashboard</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="../assets/css/style.css" rel="stylesheet">
</head>
<body>

<?php include("sidebar.php"); ?>

<div class="content">
<h2 class="mb-4">Welcome, <?php echo $_SESSION['name']; ?> 👋</h2>

<div class="card p-4 shadow text-center">
<h4>Total Complaints</h4>
<h1 class="counter text-primary"><?php echo $total; ?></h1>
</div>

</div>

<script src="../assets/js/script.js"></script>
</body>
</html>
