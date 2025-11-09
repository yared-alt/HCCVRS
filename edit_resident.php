<?php
include 'userhead.php';
?>

<body>

<div id="wrapper">
<?php
include 'usernavbar.php';
?>
<div id="page-wrapper">

<div class="container-fluid">
<div class="row">
<div class="col-lg-12">
<h1 class="page-header">
<small class="list-group-item active" style="width:525px;"><b>Update Resident Information</b></small>
</h1>

</div>
</div>
<!-- /.row -->

<div class="row">
<div class="col-lg-12">

</div>
</div>
<!-- Page Heading -->
<div class="row">
<form method="post" enctype="multipart/form-data">  
    <?php 
    if (isset($_POST['submit'])) {
        $mysqli = new mysqli('localhost', 'root', '', 'cvrs_db');

        // Check connection
        if ($mysqli->connect_error) {
            die("Connection failed: " . $mysqli->connect_error);
        }

        // Sanitize input data
        $fname = htmlspecialchars($_POST['fname']); 
        $mname = htmlspecialchars($_POST['mname']);
        $lname = htmlspecialchars($_POST['lname']);
        $houseno = htmlspecialchars($_POST['houseno']);
        $age = htmlspecialchars($_POST['age']);
        $es = htmlspecialchars($_POST['es']);
        $occupation = htmlspecialchars($_POST['occupation']);
        $religion = htmlspecialchars($_POST['religion']);
        $id = $_GET['id'];  
        
        $stmt = $mysqli->prepare("UPDATE residentregistration SET fname=?, mname=?, lname=?, house_no=?, age=?, educational_status=?, occupation=?, religion=? WHERE no=?");
        $stmt->bind_param("ssssssssi", $fname, $mname, $lname, $houseno, $age, $es, $occupation, $religion, $id);
        
        if ($stmt->execute()) {
            ?>
            <div class="alert alert-success">Resident Information Updated Successfully!</div>
            <?php 
        } else {
            ?>
            <div class="alert alert-danger">Resident Information Updating Failed!</div>
            <?php
        }
        $stmt->close();
        $mysqli->close();
    }
    
    $id = $_GET['id'];
    $mysqli = new mysqli('localhost', 'root', '', 'cvrs_db');
    
    // Check connection
    if ($mysqli->connect_error) {
        die("Connection failed: " . $mysqli->connect_error);
    }
    
    $sql = "SELECT * FROM residentregistration WHERE no=?";
    $stmt = $mysqli->prepare($sql);
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    $row = $result->fetch_assoc();
    $stmt->close();
    $mysqli->close();
?>


<div class="form-group">
<div class="form-group">
  <ol>
<div class="well">
<label>First Name</label>
<input name="fname" type="text" value="<?php echo htmlspecialchars($row['fname']); ?>" required class="form-control" style="width:300px;"/>
<label>Middel Name</label>
<input name="mname" type="text" value="<?php echo htmlspecialchars($row['mname']); ?>" required class="form-control" style="width:300px;"/>
<label>Last Name</label>
<input name="lname" type="text" value="<?php echo htmlspecialchars($row['lname']); ?>" required class="form-control" style="width:300px;"/>
<label>House No</label>
<input class="form-control" value="<?php echo htmlspecialchars($row['house_no']); ?>" required type="text" name="houseno" style="width:300px;"><br />
<label>Age</label><br />
<input value="<?php echo htmlspecialchars($row['age']); ?>" required class="form-control" type="number" name="age" min="1" max="200" style="width:100px;"><br />
</div></div></div>
  <div class="well">
<label>Educational Status</label>
<select class="form-control" name="es" style="width:300px;">
<option value="<?php echo htmlspecialchars($row['educational_status']); ?>"><?php echo htmlspecialchars($row['educational_status']); ?></option>
<option value="Elementary">Elementary</option>
<option value="High School">High School</option>
<option value="Preparatory">Preparatory</option>
<option value="Diploma/10+">Diploma/10+</option>
<option value="Digree">Digree</option>
<option value="Masters">Masters</option>
<option value="PHD">PHD</option>
<option value="Other">Other</option>
</select><br />
<label>Occupation</label>
<input value="<?php echo htmlspecialchars($row['occupation']); ?>" class="form-control" name="occupation" type="text" style="width:300px;"><br />
<label>Religion</label>
<input value="<?php echo htmlspecialchars($row['religion']); ?>" class="form-control" required name="religion" type="text" style="width:300px;"><br />
<br>
<br>
<input type="submit" name="submit" class="btn btn-primary" value="Update Resident">
<a href="view.php" class="btn btn-success">Back to Resident</a>
</ol>
<br>
<br>
<br>
<br>
<br>
<br><br>
<br><br><br>
<br>
</div>
</form>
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