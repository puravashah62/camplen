<?php

    include("../config/db.php");

    if(!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin'){
        header("Location: ../login.php");
        exit();
    }

    $total = $conn->query("SELECT COUNT(*) as total FROM complaints")->fetch_assoc()['total'];

    $pending = $conn->query("SELECT COUNT(*) as total FROM complaints 
    WHERE status='Pending'")->fetch_assoc()['total'];

    $inprocess = $conn->query("SELECT COUNT(*) as total FROM complaints 
    WHERE status='In Process'")->fetch_assoc()['total'];

    $resolved = $conn->query("SELECT COUNT(*) as total FROM complaints 
    WHERE status='Resolved'")->fetch_assoc()['total'];

?>

<!DOCTYPE html>
<html>
    
    <head>
        <title>Admin Dashboard</title>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
        <link href="../assets/css/style.css" rel="stylesheet">
    </head>

    <body>
        <?php include("sidebar.php"); ?>

        <div class="content">

            <h2>Admin Dashboard</h2>

            <div class="row">

                <div class="col-md-3">
                    <div class="card p-3 text-center shadow">
                        <h5>Pending</h5>
                        <h2 class="counter text-warning"><?php echo $pending; ?></h2>
                    </div>
                </div>

                <div class="col-md-3">
                    <div class="card p-3 text-center shadow">
                        <h5>In Process</h5>
                        <h2 class="counter text-warning"><?php echo $inprocess; ?></h2>
                    </div>
                </div>

                <div class="col-md-3">
                    <div class="card p-3 text-center shadow">
                        <h5>Resolved</h5>
                        <h2 class="counter text-success"><?php echo $resolved; ?></h2>
                    </div>
                </div>

                <div class="col-md-3">
                    <div class="card p-3 text-center shadow">
                        <h5>Total Complaints</h5>
                        <h2 class="counter"><?php echo $total; ?></h2>
                    </div>
                </div>
                
            </div>

        </div>

        <script src="../assets/js/script.js"></script>
    
    </body>

</html>
