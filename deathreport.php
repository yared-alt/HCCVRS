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
<small> <b>Death Report</b> </small>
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
<th>Sex</th>
<th>Age</th>
<th>Place of Death</th>
<th>Date of Death</th>
<th>Summary of Death</th>
<th>Action</th>
</tr>
</thead>
<tbody>
<?php
$mysqli = new mysqli('localhost', 'root', '', 'cvrs_db');

// Check connection
if ($mysqli->connect_error) {
    die("Connection failed: " . $mysqli->connect_error);
}

$sql = "SELECT * FROM deathregistration ORDER BY resident_id DESC";
$result = $mysqli->query($sql);

if ($result && $result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $id = htmlspecialchars($row['resident_id']);
        $f_name = htmlspecialchars($row['f_name']);
        $m_name = htmlspecialchars($row['m_name']);
        $l_name = htmlspecialchars($row['l_name']);
        $sex = htmlspecialchars($row['Sex']);
        $age = htmlspecialchars($row['age']);
        $place_of_death = htmlspecialchars($row['place_of_death']);
        $date_of_death = htmlspecialchars($row['date_of_death']);
        $summery_of_death = htmlspecialchars($row['summery_of_death']);
        ?>
        <tr>
            <td><?php echo $id; ?></td>
            <td><?php echo $f_name . " " . $m_name . " " . $l_name; ?></td>
            <td><?php echo $sex; ?></td>
            <td><?php echo $age; ?></td>
            <td><?php echo $place_of_death; ?></td>
            <td><?php echo $date_of_death; ?></td>
            <td><?php echo $summery_of_death; ?></td>
            <td>
                <?php
                echo "<a href='editdeath.php?id=" . urlencode($id) . "' class='btn btn-defualt'>Edit</a>";
                ?>
            </td>
        </tr>
        <?php
    }
} else {
    echo '<tr><td colspan="8" class="text-center">No death records found.</td></tr>';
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