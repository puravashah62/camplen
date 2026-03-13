<?php
    error_reporting(E_ALL);
    ini_set('display_errors', 1);

    include("../config/db.php");

    if(!isset($_SESSION['user_id']) || $_SESSION['role']!='admin'){
        header("Location: ../login.php");
        exit();
    }

    /* DELETE COMPLAINT */
    if(isset($_GET['delete'])){
        $id = intval($_GET['delete']);
        $conn->query("DELETE FROM complaints WHERE id=$id");
        header("Location: complaints.php");
        exit();
    }

    /* UPDATE STATUS */
    if(isset($_POST['update'])){
        $id = intval($_POST['id']);
        $status = $_POST['status'];

        $stmt = $conn->prepare("UPDATE complaints SET status=? WHERE id=?");
        $stmt->bind_param("si",$status,$id);
        $stmt->execute();
    }

    /* FETCH COMPLAINTS */
    $result = $conn->query("SELECT complaints.*, users.name 
    FROM complaints 
    JOIN users ON complaints.user_id = users.id
    ORDER BY complaints.id DESC");
?>

<!DOCTYPE html>
<html>
    <head>
        <title>All Complaints</title>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
        <link href="../assets/css/style.css" rel="stylesheet">
    </head>
    <body>
        <?php include("sidebar.php"); ?>
        <div class="content">
            <h2 class="mb-4">All Complaints</h2>
            <?php
                $statusFilter = "";
                $search = "";

                $where = "WHERE 1";

                if(isset($_GET['status']) && $_GET['status'] != ""){
                    $statusFilter = $_GET['status'];
                    $where .= " AND complaints.status='$statusFilter'";
                }

                if(isset($_GET['search']) && $_GET['search'] != ""){
                    $search = $_GET['search'];
                    $where .= " AND (users.name LIKE '%$search%' 
                                OR complaints.subject LIKE '%$search%')";
                }

                $result = $conn->query("SELECT complaints.*, users.name 
                FROM complaints 
                JOIN users ON complaints.user_id = users.id 
                $where ORDER BY complaints.id DESC");
            ?>
            <form method="GET" class="row mb-4">

                <div class="col-md-4">
                    <input type="text" name="search" class="form-control"
                    placeholder="Search by User or Subject"
                    value="<?php echo $search; ?>">
                </div>

                <div class="col-md-3">
                    <select name="status" class="form-control">
                        <option value="">All Status</option>
                        <option <?php if($statusFilter=="Pending") echo "selected"; ?>>Pending</option>
                        <option <?php if($statusFilter=="In Process") echo "selected"; ?>>In Process</option>
                        <option <?php if($statusFilter=="Resolved") echo "selected"; ?>>Resolved</option>
                    </select>
                </div>

                <div class="col-md-2">
                    <button class="btn btn-primary">Filter</button>
                </div>

                <div class="col-md-2">
                    <a href="complaints.php" class="btn btn-secondary">Reset</a>
                </div>

            </form>

            <table class="table table-bordered table-hover shadow">
            <thead class="table-dark">
                <tr>
                    <th>ID</th>
                    <th>User</th>
                    <th>Subject</th>
                    <th>Category</th>
                    <th>Description</th>
                    <th>Status</th>
                    <th>Date</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                
                <?php if($result->num_rows > 0): ?>
                <?php while($row = $result->fetch_assoc()): ?>
                <tr>
                    <td><?php echo $row['id']; ?></td>
                    <td><?php echo $row['name']; ?></td>
                    <td><?php echo $row['subject']; ?></td>
                    <td><?php echo $row['category']; ?></td>
                    <td><?php echo $row['description']; ?></td>
                    <td>
                        <form method="POST" class="d-flex">
                            <input type="hidden" name="id" value="<?php echo $row['id']; ?>">
                            <select name="status" class="form-select me-2">
                                <option <?php if($row['status']=="Pending") echo "selected"; ?>>Pending</option>
                                <option <?php if($row['status']=="In Process") echo "selected"; ?>>In Process</option>
                                <option <?php if($row['status']=="Resolved") echo "selected"; ?>>Resolved</option>
                            </select>
                            <button class="btn btn-sm btn-primary" name="update">Update</button>
                        </form>
                    </td>
                    <td><?php echo $row['created_at']; ?></td>
                    <td>
                        <a href="complaints.php?delete=<?php echo $row['id']; ?>" 
                        onclick="return confirm('Are you sure to delete?')" 
                        class="btn btn-sm btn-danger">
                        Delete
                        </a>
                    </td>
                </tr>
                    <?php endwhile; ?>
                    <?php else: ?>
                <tr>
                <td colspan="8" class="text-center text-muted">No complaints found</td>
                </tr>
                <?php endif; ?>
            </tbody>
            </table>

        </div>

        <script src="../assets/js/script.js"></script>
    </body>
</html>
