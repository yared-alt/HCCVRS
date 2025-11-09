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
<small> <b>Resident Report </b></small>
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
<th>Action</th>
</tr>
</thead>
<tbody>
<?php
$con = new mysqli('localhost', 'root', '', 'cvrs_db');
// Check for connection errors
if ($con->connect_error) {
    die('Could not connect: ' . $con->connect_error);
}
// SQL query to select data
$sql = "SELECT * FROM residentregistration ORDER BY no DESC";
// Prepare the statement
$stmt = $con->prepare($sql);
// Execute the query
$stmt->execute();
// Get the result
$result = $stmt->get_result();

// Check if there are any results
if ($result->num_rows > 0) {
    // Fetch data and process it
    while ($row = $result->fetch_assoc()) {
        $id = $row['no'];
        ?>
        <tr>
            <td><?php
                if (isset($row['resident_id']) && !empty($row['resident_id'])) {
                    echo htmlspecialchars($row['resident_id']);
                } else {
                    echo 'N/A';
                }
            ?></td>
            <td><?php 
                $nameParts = [];
                if (isset($row['fname']) && !empty($row['fname'])) {
                    $nameParts[] = htmlspecialchars($row['fname']);
                }
                if (isset($row['mname']) && !empty($row['mname'])) {
                    $nameParts[] = htmlspecialchars($row['mname']);
                }
                if (isset($row['lname']) && !empty($row['lname'])) {
                    $nameParts[] = htmlspecialchars($row['lname']);
                }
                echo !empty($nameParts) ? implode(' ', $nameParts) : 'N/A';
            ?></td>
            <td>
                <?php 
                if (isset($row['photo']) && !empty($row['photo']) && file_exists('uploads/'.$row['photo'])) {
                    echo '<img src="uploads/'.htmlspecialchars($row['photo']).'" style="height:50px" alt="Resident Photo">';
                } else {
                    echo 'No Image';
                }
                ?>
            </td>
            <td><?php 
                if (isset($row['house_no']) && !empty($row['house_no'])) {
                    echo htmlspecialchars($row['house_no']);
                } else {
                    echo 'N/A';
                }
            ?></td>
            <td><?php
                if (isset($row['age']) && !empty($row['age'])) {
                    echo htmlspecialchars($row['age']);
                } else {
                    echo 'N/A';
                }
            ?></td>
            <td><?php 
                if (isset($row['sex']) && !empty($row['sex'])) {
                    echo htmlspecialchars($row['sex']);
                } else {
                    echo 'N/A';
                }
            ?></td>
            <td><?php 
                if (isset($row['occupation']) && !empty($row['occupation'])) {
                    echo htmlspecialchars($row['occupation']);
                } else {
                    echo 'N/A';
                }
            ?></td>
            <td><?php
                if (isset($row['religion']) && !empty($row['religion'])) {
                    echo htmlspecialchars($row['religion']);
                } else {
                    echo 'N/A';
                }
            ?></td>
            <td>
                <?php
                echo "<a href='view_detail.php?id=$id' class='btn btn-default'>View</a> ";
                echo "<a href='edit_resident.php?id=$id' class='btn btn-default'>Edit</a>";
                ?>
            </td>
        </tr>
        <?php
    }
} else {
    echo "<tr><td colspan='9' class='text-center'>No residents found</td></tr>";
}

$stmt->close();
$con->close();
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