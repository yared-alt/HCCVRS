<?php 
session_start();
?>

<?php
include('userhead.php');
//include('session.php');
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
<small>Delete Kebele Admin Account</small>
</h1>

</div>
</div>

</div>
<!-- /.container-fluid -->


<div class="row">
<div class="col-lg-12">


<div class="panel-body">
<form style="font-family:times">

<?php
$id = $_GET['id'];
$mysqli = new mysqli('localhost', 'root', '', 'cvrs_db');

// Check connection
if ($mysqli->connect_error) {
    die("Connection failed: " . $mysqli->connect_error);
}

// Use prepared statement to prevent SQL injection
$stmt = $mysqli->prepare("DELETE FROM account WHERE account_id = ?");
$stmt->bind_param("i", $id);
$result = $stmt->execute();

if($result){
    echo "<div class='alert alert-success' style='width:500px;''><b>Account Deleted Successfully!</b></div>";
} else {
    echo "<div class='alert alert-danger'><b>Account is Not Deleted!</b></div>";
}

$stmt->close();
$mysqli->close();
?>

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