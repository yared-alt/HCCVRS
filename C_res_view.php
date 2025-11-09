<?php
include('userhead.php');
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
<small><b>Resident Report</b></small>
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
<th>Resident Id</th>
<th>Name</th>
<th>Photo</th>
<th>House NO</th>
<th>Age</th>
<th>Gender</th>
<th>Occupation</th>
<th>Religion</th>
</tr>
</thead>
<tbody>
<?php
// Database connection using MySQLi
$mysqli = new mysqli('localhost', 'root', '', 'cvrs_db');

// Check connection
if ($mysqli->connect_error) {
    die("Connection failed: " . $mysqli->connect_error);
}

// Prepare and execute query
$sql = "SELECT * FROM residentregistration ORDER BY no DESC";
$stmt = $mysqli->prepare($sql);

if ($stmt) {
    $stmt->execute();
    $result = $stmt->get_result();
    
    while ($row = $result->fetch_assoc()) {
        $id = $row['no'];
        ?>
        <tr>
            <td><?php echo htmlspecialchars($row['resident_id']); ?></td>
            <td><?php echo htmlspecialchars($row['fname'] . " " . $row['mname'] . " " . $row['lname']); ?></td>
            <td><img src="<?php echo 'uploads/' . htmlspecialchars($row['photo']); ?>" style="height:50px" alt="Resident Photo"></td>
            <td><?php echo htmlspecialchars($row['house_no']); ?></td>
            <td><?php echo htmlspecialchars($row['age']); ?></td>
            <td><?php echo htmlspecialchars($row['sex']); ?></td>
            <td><?php echo htmlspecialchars($row['occupation']); ?></td>
            <td><?php echo htmlspecialchars($row['religion']); ?></td>
        </tr>
        <?php
    }
    
    $stmt->close();
} else {
    echo "<tr><td colspan='8'>Error preparing query</td></tr>";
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