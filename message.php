<?php
include 'userhead.php';

// Security check
// if (!isset($_SESSION['fname'])) {
//     header('Location: login.php');
//     exit();
// }

// Database connection
$mysqli = new mysqli('localhost', 'root', '', 'cvrs_db');

// Check connection
if ($mysqli->connect_error) {
    die("Connection failed: " . $mysqli->connect_error);
}
?>

<body>

    <div id="wrapper">
        <!-- Navigation -->
        <?php
        include 'citynavbar.php';
        ?>
        <div id="page-wrapper">

            <div class="container-fluid">
                <!-- Page Heading -->
                <div class="row" style="height:600px">
                    <div class="col-lg-12">
                        <h1 class="page-header">
                            <small><b>Requested Certificate</b></small>
                        </h1>
                        <?php
                        ?>
                        <div class="dataTable_wrapper">
                            <table class="table table-striped table-bordered table-hover" id="dataTables-example">
                                <thead>
                                    <tr bgcolor="#fffaaa">
                                        <th>Resident Id</th>
                                        <th>Request Type</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    $sql = "SELECT * FROM request WHERE read_status='unread'";
                                    $result = $mysqli->query($sql);
                                    
                                    if ($result && $result->num_rows > 0) {
                                        while ($row = $result->fetch_assoc()) {
                                            $id = htmlspecialchars($row['resident_id']);
                                            $type = htmlspecialchars($row['request_type']);
                                    ?>
                                            <tr>
                                                <td><?php echo $id; ?></td>
                                                <td><?php echo $type; ?></td>
                                                <td>
                                                    <?php
                                                    echo "<a href ='city_certificate.php?id=$id&type=" . urlencode($type) . "' class='btn btn-defualt'>View</a>";
                                                    ?>
                                                </td>
                                            </tr>
                                    <?php
                                        }
                                    } else {
                                        echo "<tr><td colspan='3'>No pending certificate requests found.</td></tr>";
                                    }
                                    
                                    // Close connection
                                    $mysqli->close();
                                    ?>
                                </tbody>
                            </table>
                        </div>
                        
                    </div>
                    <div class="row">
                        <div class="col-lg-12">
                            
                        </div>
                    </div>
                    <!-- /.row -->
                    
                    
                    <!-- /.row -->
                    
                </div>
                <!-- /.container-fluid -->
                
            </div>
            <!-- /#page-wrapper -->
            
        </div>
        <!-- /#wrapper -->
        <?php
        include 'footer.php';
        ?>