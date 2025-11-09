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
<small> Divorce Report </small>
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
<th>Marriage Id</th>
<th>Date of Divorce</th>
<th>Summary of Divorce</th>
<!-- <th>Action</th> -->
</tr>
</thead>
<tbody>
<?php
$mysqli = new mysqli('localhost', 'root', '', 'cvrs_db');

// Check connection
if ($mysqli->connect_error) {
    die("Connection failed: " . $mysqli->connect_error);
}

$sql = "SELECT * FROM divorceregistration ORDER BY marriage_id DESC";
$result = $mysqli->query($sql);

if ($result && $result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $id = htmlspecialchars($row['marriage_id']);
        $date_of_divorce = htmlspecialchars($row['date_of_divorce']);
        $summery_of_divorce = htmlspecialchars($row['summery_of_divorce']);
        ?>
        <tr>
            <td><?php echo $id; ?></td>
            <td><?php echo $date_of_divorce; ?></td>
            <td><?php echo $summery_of_divorce; ?></td>
            <!-- <td>
                <?php
                echo "<a href='editdiv.php?id=" . urlencode($id) . "' class='btn btn-defualt'>Edit</a>";
                ?>
            </td> -->
        </tr>
        <?php
    }
} else {
    echo '<tr><td colspan="4" class="text-center">No divorce records found.</td></tr>';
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