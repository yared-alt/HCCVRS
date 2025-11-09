<?php
include('userhead.php');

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
<?php
include('citynavbar.php');
?>
<div id="page-wrapper">
<div class="container-fluid">
<!-- Page Heading -->
<div class="row">
<div class="col-lg-12">
<h1 class="page-header">
<small></b> Birth Report </b></small>
</h1>
</div>
</div>
</div>
<!-- /.container-fluid -->
<div class="row">
<div class="col-lg-12">


<div class="panel-body">
<div class="dataTable_wrapper">
<table class="table table-striped table-bordered table-hover" id="dataTables-example">
<thead>
<tr bgcolor="#3399FF">
<th>Child Id</th>
<th>Name</th>
<th>Photo</th>
<th>Gender</th>
<th>Date of Birth</th>
<th>Family Phone No</th>
<th>Mother Name</th>
<th>Father Occupation</th>
<th>Mother Occupation</th>
<th>Birth Weight</th>
<th>Birth Place</th>

</tr>
</thead>
<tbody>
<?php
$sql = "SELECT * FROM birthregistration ORDER BY child_id DESC";
$stmt = $mysqli->prepare($sql);

if ($stmt) {
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result && $result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            $id = htmlspecialchars($row['child_id']);
            $fname = htmlspecialchars($row['fname']);
            $mname = htmlspecialchars($row['mname']);
            $lname = htmlspecialchars($row['lname']);
            $sex = htmlspecialchars($row['sex']);
            $dob = htmlspecialchars($row['date_of_birth']);
            $family_phone = htmlspecialchars($row['family_phone']);
            $mother_name = htmlspecialchars($row['mother_name']);
            $father_occupation = htmlspecialchars($row['father_occupation']);
            $mother_occupation = htmlspecialchars($row['mother_occupation']);
            $birth_weight = htmlspecialchars($row['birth_weight']);
            $birth_place = htmlspecialchars($row['place_of_birth']);
            $photo = htmlspecialchars($row['photo']);
            ?>
            <tr>
                <td><?php echo $id; ?></td>
                <td><?php echo $fname . " " . $mname . " " . $lname; ?></td>
                <td><img src="<?php echo 'uploads/' . $photo; ?>" style="height:50px" alt="Child Photo"></td>
                <td><?php echo $sex; ?></td>
                <td><?php echo $dob; ?></td>
                <td><?php echo $family_phone; ?></td>
                <td><?php echo $mother_name; ?></td>
                <td><?php echo $father_occupation; ?></td>
                <td><?php echo $mother_occupation; ?></td>
                <td><?php echo $birth_weight; ?></td>
                <td><?php echo $birth_place; ?></td>
            </tr>
            <?php
        }
    } else {
        echo '<tr><td colspan="11" class="text-center">No birth records found.</td></tr>';
    }
    
    $stmt->close();
} else {
    echo '<tr><td colspan="11" class="text-center">Error preparing statement.</td></tr>';
}

// $mysqli->close();
?>


</tbody>
</table>
</div>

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