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
<div class="row>
<div class="col-lg-12">
<h1 class="page-header">
<small> Marriage Report </small>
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
<th>Marriage Date</th>
<th>Male Resident Id</th>
<th>Female Resident Id</th>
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

$sql = "SELECT * FROM marriageregistration ORDER BY marriage_id DESC";
$result = $mysqli->query($sql);

if ($result && $result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $id = htmlspecialchars($row['marriage_id']);
        $marriage_date = htmlspecialchars($row['marriage_date']);
        $maleresident_id = htmlspecialchars($row['maleresident_id']);
        $femaleresident_id = htmlspecialchars($row['femaleresident_id']);
        ?>
        <tr>
            <td><?php echo $id; ?></td>
            <td><?php echo $marriage_date; ?></td>
            <td><?php echo $maleresident_id; ?></td>
            <td><?php echo $femaleresident_id; ?></td>
            <td>
                <?php
                echo "<a href='view_detail_marriage.php?id=" . urlencode($id) . "' class='btn btn-defualt'>View</a>";
                ?>
            </td>
        </tr>
        <?php
    }
} else {
    echo '<tr><td colspan="5" class="text-center">No marriage records found.</td></tr>';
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