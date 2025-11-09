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
<small> Transfer Report </small>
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
<th>Destination</th>
<th>Transfer Date</th>
<th>Transfer Summary</th>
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
$sql = "SELECT * FROM transfer ORDER BY resident_id DESC";
$stmt = $mysqli->prepare($sql);

if ($stmt) {
    $stmt->execute();
    $result = $stmt->get_result();
    
    while ($row = $result->fetch_assoc()) {
        $id = $row['resident_id'];
        ?>
        <tr>
            <td><?php echo htmlspecialchars($row['resident_id']); ?></td>
            <td><?php echo htmlspecialchars($row['destnation']); ?></td>
            <td><?php echo htmlspecialchars($row['transfered_date']); ?></td>
            <td><?php echo htmlspecialchars($row['summery']); ?></td>
        </tr>
        <?php
    }
    
    $stmt->close();
} else {
    echo "<tr><td colspan='4'>Error preparing query</td></tr>";
}

$mysqli->close();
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