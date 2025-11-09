<?php
include('userhead.php');
?>
<body>
<div id="wrapper">
<?php
include('usernavbar.php');
?>
<div id="page-wrapper">

<div class="container-fluid">

<!-- Page Heading -->
<div class="row">
<div class="col-lg-12">
<h1 class="page-header">
<small class="list-group-item active" style="width:525px;"><b>Resident Transfer Form</b></small>
</h1>

</div>
</div>
<!-- /.row -->

<div class="row">
<div class="col-lg-12">

</div>
</div>
<!-- /.row -->


<!-- /.row -->

</div>
<!-- /.container-fluid -->
<div class="row">
<form method="post" enctype="multipart/form-data" name="transfer">  
    <?php 
    if (isset($_POST['submit'])) {
        // Database connection
        $mysqli = new mysqli('localhost', 'root', '', 'cvrs_db');
        
        // Check connection
        if ($mysqli->connect_error) {
            die("Connection failed: " . $mysqli->connect_error);
        }
        
        // Sanitize input data
        $res_id = htmlspecialchars($_POST['resid']);
        $summ = htmlspecialchars($_POST['summ']);
        $tran_date = htmlspecialchars($_POST['trandate']);
        $dest = htmlspecialchars($_POST['dest']);
        
        // Check if resident exists using prepared statement
        $check_sql = "SELECT * FROM residentregistration WHERE resident_id = ?";
        $check_stmt = $mysqli->prepare($check_sql);
        $check_stmt->bind_param("s", $res_id);
        $check_stmt->execute();
        $check_result = $check_stmt->get_result();
        
        if ($check_result && $check_result->num_rows > 0) {
            // Insert transfer record using prepared statement
            $insert_sql = "INSERT INTO transfer (resident_id, summery, transfered_date, destnation) VALUES (?, ?, ?, ?)";
            $insert_stmt = $mysqli->prepare($insert_sql);
            $insert_stmt->bind_param("ssss", $res_id, $summ, $tran_date, $dest);
            
            if ($insert_stmt->execute()) {
                // Delete resident and account records using prepared statements
                $delete_resident_sql = "DELETE FROM residentregistration WHERE resident_id = ?";
                $delete_resident_stmt = $mysqli->prepare($delete_resident_sql);
                $delete_resident_stmt->bind_param("s", $res_id);
                
                $delete_account_sql = "DELETE FROM account WHERE resident_id = ?";
                $delete_account_stmt = $mysqli->prepare($delete_account_sql);
                $delete_account_stmt->bind_param("s", $res_id);
                
                $resident_deleted = $delete_resident_stmt->execute();
                $account_deleted = $delete_account_stmt->execute();
                
                if ($resident_deleted && $account_deleted) {
                    echo "<div class='alert alert-success' style='width:500px;'><b>Resident Transferred Successfully</b></div>";
                } else {
                    echo "<div class='alert alert-danger' style='width:500px;'><b>Resident Transfer Failed - Could not delete records!</b></div>";
                }
                
                $delete_resident_stmt->close();
                $delete_account_stmt->close();
            } else {
                echo "<div class='alert alert-danger' style='width:500px;'><b>Resident Transfer Failed - Could not insert transfer record!</b></div>";
            }
            
            $insert_stmt->close();
        } else {
            echo "<div class='alert alert-danger' style='width:500px;'><b>Resident ID not found!</b></div>";
        }
        
        $check_stmt->close();
        $mysqli->close();
    }
    ?>
<div class="col-lg-6">
    <div class="well">
        <ol>
            <label>Resident Id</label>
            <input class="form-control" required type="text" name="resid" style="width:250px;"><br>
            <label>Destination</label>
            <input class="form-control" required type="text" name="dest" style="width:250px;"><br>
            <label>Transferred Date</label>
            <input class="form-control" required type="date" name="trandate" style="width:250px;"><br>
            <label> Transfer Summary</label>
            <textarea class="form-control" required type="text" name="summ" style="width:400px;" rows="3"></textarea>
            <br><br>
            <input type="submit" name="submit" class="btn btn-primary" value="Transfer">
            <input type="reset" name="reset" class="btn btn-success" value="Clear">
        </ol>
    </div>
</div>
</form>
</div>
</div>
</div>
<!-- /#page-wrapper -->

</div>
<!-- /#wrapper -->
<?php
include 'footer.php';
?>