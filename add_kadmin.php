<?php
include('usernavbar.php');

// Database connection
$mysqli = new mysqli('localhost', 'root', '', 'cvrs_db');

// Check connection
if ($mysqli->connect_error) {
    die("Connection failed: " . $mysqli->connect_error);
}
?>
<body>
<div id="wrapper">
<?php
include('citynavbar.php');
?>
<div id="page-wrapper">

<div class="container-fluid">

<!-- Page Heading -->
<div class="row">
<div class="col-lg-12">
<h1 class="page-header">
<small><b>Add Kebele Adminstrator</b></small>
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
<form method="post" enctype="multipart/form-data" name="Res_reg">  
    <?php 
    if (isset($_POST['submit'])) {
        // Sanitize input data
        $fname = htmlspecialchars($_POST['fname']); 
        $mname = htmlspecialchars($_POST['mname']);
        $lname = htmlspecialchars($_POST['lname']);
        $password = $_POST['password'];
        $username = htmlspecialchars($_POST['uname']);
        $sex = htmlspecialchars($_POST['sex']);
        $conf_password = $_POST['conf_password'];
        $user_type = htmlspecialchars($_POST['usertype']);
        $p_no = htmlspecialchars($_POST['pnumber']);
        
        // File upload handling with error checking
        $photo_name = '';
        $upload_success = false;
        
        if(isset($_FILES['ph']) && $_FILES['ph']['error'] === UPLOAD_ERR_OK) {
            $photo_name = basename($_FILES['ph']['name']);
            $target_path = 'uploads/' . $photo_name;
            
            // Create uploads directory if it doesn't exist
            if (!is_dir('uploads')) {
                mkdir('uploads', 0755, true);
            }
            
            $upload_success = move_uploaded_file($_FILES['ph']['tmp_name'], $target_path);
        }
        
        if($password == $conf_password) { 
            // Hash the password
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);
            
            try {
                $stmt = $mysqli->prepare("INSERT INTO `account` 
                    (username, password, user_type, fname, mname, lname, phone, sex, photo) 
                    VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
                
                $stmt->bind_param("sssssssss", $username, $hashed_password, $user_type, $fname, $mname, $lname, $p_no, $sex, $photo_name);
                $result = $stmt->execute();
                
                if ($result) {
                    ?>
                    <div class="alert alert-success" style="width:500px;"><b>Account Created Successfully!</b></div>
                    <?php 
                }
                $stmt->close();
            } catch (Exception $e) {
                ?>
                <div class="alert alert-danger" style="width:450px;"><b>Creating Account Failed! Username may already exist.</b></div>
                <?php
            }
        } else {
            ?>
            <div class="alert alert-danger" style="width:450px;"><b>Creating Account Failed! Passwords do not match.</b></div>
            <?php
        }
    }
    // DON'T close connection here - let PHP handle it automatically
    ?>
<div class="col-lg-6">
    <div class="well">
        <ol>
            <label>First Name</label>
            <input name="fname" type="text" required class="form-control" style="width:300px;"/>
            <label>Middel Name</label>
            <input name="mname" type="text" required class="form-control" style="width:300px;"/>
            <label>Last Name</label>
            <input name="lname" type="text" required class="form-control" style="width:300px;"/>
            <label>UserName</label>
            <input name="uname" type="text" required class="form-control" style="width:300px;"/>
            <div class="form-group">
                <label>Passsword</label>
                <input name="password" type="password" required class="form-control" style="width:300px;"/>
                <label>Confirm Passsword</label>
                <input name="conf_password" type="password" required class="form-control" style="width:300px;"/><br>
                <label>Sex</label>
                <label class="radio-inline">
                    <input type="radio" name="sex" id="optionsRadiosInline1" value="Male" required>
                    Male
                </label>
                <label class="radio-inline">
                    <input type="radio" name="sex" id="optionsRadiosInline2" value="Female" required>
                    Female
                </label><br />
            </div>
            <label>Age</label>
            <input required class="form-control" name="age" style="width:80px;">
        </ol>
    </div>
</div>
<div class="col-lg-6">
    <div class="well">
        <label>Insert Photo</label>
        <input type="file" name="ph" accept="image/*">
        
        <label>User Type</label>
        <select class="form-control" required name="usertype" style="width:200px;">
            <option selected value="Kebele_admin">Kebele_admin</option>
        </select>
        <br>
        <label>Phone Number</label>
        <input class="form-control" name="pnumber" type="tel" required style="width:200px;"><br />
        <input type="submit" name="submit" class="btn btn-primary" value="Create">
        <input type="reset" name="reset" class="btn btn-success" value="Clear">
    </div>
</div>
</form>
</div>
<!-- /#page-wrapper -->

</div>
<!-- /#wrapper -->

<!-- jQuery -->
<script src="js/jquery.js"></script>

<!-- Bootstrap Core JavaScript -->
<script src="js/bootstrap.min.js"></script>

<!-- Morris Charts JavaScript -->
<script src="js/plugins/morris/raphael.min.js"></script>
<script src="js/plugins/morris/morris.min.js"></script>
<script src="js/plugins/morris/morris-data.js"></script>
<?php
// REMOVED the mysqli close here - let PHP handle it automatically
include 'footer.php';
?>
</body>
</html>