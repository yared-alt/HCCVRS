<?php
include 'userhead.php';
?>

<body>

<div id="wrapper">
<!-- Navigation -->
<?php
include 'usernavbar.php';
?>
<div id="page-wrapper">

<div class="container-fluid">

<!-- Page Heading -->
<div class="row">
<div class="col-lg-12">
<h1 class="page-header">
<small>  </small>
</h1>

</div>
</div>

</div>
<!-- /.container-fluid -->


<div class="row">
<div class="col-lg-12">


<div class="well">
<form style="font-family:times">
    <ol>
<center><h2><img src="images/logo.gif"></h2>
<h2>Haramaya City</h2>
<h2>Haramaya City civil and Vital Registration </h2>
<h2>Resident Information </h2>
</center>

<?php
// Database connection
$mysqli = new mysqli('localhost', 'root', '', 'cvrs_db');

// Check connection
if ($mysqli->connect_error) {
    die("Connection failed: " . $mysqli->connect_error);
}

$id = $_GET['id'];

// Use prepared statement to prevent SQL injection
$sql = "SELECT * FROM residentregistration WHERE no = ?";
$stmt = $mysqli->prepare($sql);

if ($stmt) {
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result && $result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            // Sanitize all output
            $resident_id = htmlspecialchars($row['resident_id']);
            $fname = htmlspecialchars($row['fname']);
            $mname = htmlspecialchars($row['mname']);
            $lname = htmlspecialchars($row['lname']);
            $photo = htmlspecialchars($row['photo']);
            $age = htmlspecialchars($row['age']);
            $sex = htmlspecialchars($row['sex']);
            $occupation = htmlspecialchars($row['occupation']);
            $house_no = htmlspecialchars($row['house_no']);
            $educational_status = htmlspecialchars($row['educational_status']);
            $religion = htmlspecialchars($row['religion']);
            ?>
            <h4><b>
            <div class="col-lg-4" >
            Resident ID:
            </div>
            <div class="col-lg-8" >
            <?php echo $resident_id; ?>
            </div>
             <div class="col-lg-4" >
            Name:
            </div>
            <div class="col-lg-8" >
            <?php echo $fname . " " . $mname . " " . $lname; ?>
            </div>
             <div class="col-lg-4" >
                Photo:
            </div>
            <div class="col-lg-8" >
            <img src="<?php echo 'uploads/' . $photo; ?>" style="height:100px" alt="Resident Photo" onerror="this.style.display='none'">
            </div>
             <div class="col-lg-4" >
            Age:
            </div>
            <div class="col-lg-8" >
            <?php echo $age; ?>
            </div>
             <div class="col-lg-4" >
            Gender:
            </div>
            <div class="col-lg-8" >
            <?php echo $sex; ?>
            </div>
             <div class="col-lg-4" >
            Occupation:
            </div>
            <div class="col-lg-8" >
            <?php echo $occupation; ?>
            </div>
             <div class="col-lg-4" >
            House Number:
            </div>
            <div class="col-lg-8" >
            <?php echo $house_no; ?>
            </div>
             <div class="col-lg-4" >
            Educational Status:
            </div>
            <div class="col-lg-8" >
            <?php echo $educational_status; ?>
            </div>
            <div class="col-lg-4" >
            Religion:
            </div>
            <div class="col-lg-8" >
            <?php echo $religion; ?>
            </div>
            <br><br><br /><br />
            </h4></b>
            <?php
        }
    } else {
        echo '<center><div class="alert alert-warning">Resident information not found.</div></center>';
    }
    
    $stmt->close();
} else {
    echo '<center><div class="alert alert-danger">Error loading resident information.</div></center>';
}

$mysqli->close();
?>
<center><a href="view.php" class="btn btn-primary" >Back</a></center>
        </ol>
        </form>


</div>
</div>
</div>
</div>
</div>
</div>

<!-- /#page-wrapper -->

</div>
<?php
include 'footer.php';
?>