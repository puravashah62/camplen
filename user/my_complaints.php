<?php
include("../config/db.php");

if(!isset($_SESSION['user_id'])){
    header("Location: ../login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$result = $conn->query("SELECT * FROM complaints WHERE user_id=$user_id ORDER BY id DESC");
?>

<!DOCTYPE html>
<html>
<head>
<title>My Complaints</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="../assets/css/style.css" rel="stylesheet">
</head>
<body>

<?php include("sidebar.php"); ?>

<div class="content">
<h3>My Complaints</h3>

<table class="table table-bordered shadow">
<thead class="table-dark">
<tr>
<th>ID</th>
<th>Subject</th>
<th>Category</th>
<th>Status</th>
<th>Date</th>
</tr>
</thead>

<?php while($row = $result->fetch_assoc()) { ?>
<tr>
<td><?php echo $row['id']; ?></td>
<td><?php echo $row['subject']; ?></td>
<td><?php echo $row['category']; ?></td>
<td><?php echo $row['status']; ?></td>
<td><?php echo $row['created_at']; ?></td>
</tr>
<?php } ?>

</table>
</div>
</body>
</html>
