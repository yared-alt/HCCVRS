<?php 
session_start();
?>

<?php
include('userhead.php');
include('session.php');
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
<small><b>Birth Registration Form</b></small>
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
<form  method="post" enctype="multipart/form-data">  
    <?php 
    if (isset($_POST['submit'])) {
        $mysqli = new mysqli('localhost', 'root', '', 'cvrs_db');

        // Check connection
        if ($mysqli->connect_error) {
            die("Connection failed: " . $mysqli->connect_error);
        }

        // Generate child ID
        $sql = "SELECT * FROM birthregistration ORDER BY child_id DESC LIMIT 1";
        $result = $mysqli->query($sql);
        if ($result && $result->num_rows > 0) {
            $row = $result->fetch_assoc();
            $res = $row['child_id'];
            $ch = substr($res, 0, 2);
            $num = substr($res, 2, 5);
            $num = $num + 1;
        } else {
            $ch = "CH";
            $num = "00001";
        }
        $year = substr(date('y'), -2);
        $child_id = $ch . $num . '/' . $year;

        // Sanitize input data
        $fname = htmlspecialchars($_POST['fname']); 
        $mname = htmlspecialchars($_POST['mname']);
        $lname = htmlspecialchars($_POST['lname']);
        $child_sex = htmlspecialchars($_POST['child_sex']);
        $Place_of_Birth = htmlspecialchars($_POST['birpl']);
        $Birth_Weight = htmlspecialchars($_POST['birwei']);
        $Mother_Name = htmlspecialchars($_POST['mothname']);
        $Family_Religion = htmlspecialchars($_POST['freligion']);
        $Father_Occupation = htmlspecialchars($_POST['foccup']);
        $Mother_Occupation = htmlspecialchars($_POST['moccup']);
        $Mother_age = htmlspecialchars($_POST['mothage']); 
        $Father_age = htmlspecialchars($_POST['fathage']); 
        $Family_Phone_No = htmlspecialchars($_POST['usrtel']);
        $photo = $_FILES['pho']['name'];
        
        $target_path = "uploads/" . basename($_FILES['pho']['name']);   
        
        // Create uploads directory if it doesn't exist
        if (!is_dir('uploads')) {
            mkdir('uploads', 0755, true);
        }
        
        if(move_uploaded_file($_FILES['pho']['tmp_name'], $target_path)) { 
            $stmt = $mysqli->prepare("INSERT INTO `birthregistration` 
                (child_id, fname, mname, lname, sex, place_of_birth, birth_weight, mother_name, 
                father_religion, father_occupation, mother_occupation, mother_age, father_age, 
                family_phone, photo, date_of_birth) 
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, NOW())");

            $stmt->bind_param("sssssssssssssss", $child_id, $fname, $mname, $lname, $child_sex, 
                $Place_of_Birth, $Birth_Weight, $Mother_Name, $Family_Religion, $Father_Occupation, 
                $Mother_Occupation, $Mother_age, $Father_age, $Family_Phone_No, $photo);

            if ($stmt->execute()) {
                ?>
                <div class="alert alert-success"><b>Birth Registered Successfully</b></div>
                <?php 
            } else {
                ?>
                <div class="alert alert-danger"><b>Birth Registration Failed!</b></div>
                <?php
            }
            $stmt->close();
        }
        $mysqli->close();
    }
    ?>
<div class="col-lg-6">
    <div class="form-group">
        <label>Place of Birth</label>
        <input class="form-control" required type="text" name="birpl" style="width:250px;">
        <label>First Name</label>
        <input class="form-control" required type="text" name="fname" style="width:300px;">
        <label>Middel Name</label>
        <input class="form-control" required type="text" name="mname" style="width:300px;">
        <label>Last Name</label>
        <input class="form-control" required type="text" name="lname" style="width:300px;"><br />
        <label><b>Sex</b></label>
        <select class="form-control" required name="child_sex" style="width:100px;">
            <option value="Male">Male</option>
            <option value="Female">Female</option>
        </select>
        <label>Birth Weight</label>
        <input class="form-control" required type="text" name="birwei" style="width:100px;">       
    </div>
</div>
<div class="col-lg-6">
    <label>Mother Full Name</label>
    <input class="form-control" required type="text" name="mothname" style="width:300px;">
    <label>Religion of Family</label>
    <input class="form-control" required type="text" name="freligion" style="width:250px;">
    <label>Father's Occupation</label>
    <input class="form-control" required type="text" name="foccup" style="width:250px;">
    <label>Mother's Occupation</label>
    <input class="form-control" required type="text" name="moccup" style="width:250px;">
    <label>Mother's Age</label>
    <input class="form-control" required type="text" name="mothage" style="width:100px;">
    <label>Father's Age</label>
    <input class="form-control" required type="text" name="fathage" style="width:100px;">
    <b>Family Phone No:</b><br> <input type="tel" name="usrtel" required><br><br />
    <label>Insert Photo</label>
    <input type="file" name="pho"/> <br />
    <input type="submit" name="submit" class="btn btn-primary" value="Register">
    <input type="reset" name="reset" class="btn btn-success" value="Clear">
</div>
</form>
</div>
</div>
</div>
</div>
</div>
</div>
<!-- /#page-wrapper -->

</div>
<!-- /#wrapper -->
<?php
include 'footer.php';
?>