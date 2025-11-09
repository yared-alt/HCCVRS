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
<th>Male Res-Id</th>
<th>Female Res-Id</th>
<th>City Res-Id</th>
<!-- <th>Visitors Name</th>
<th>Visitors Permannent</th>
<th>Visitors Phone No</th>
<th>Visitors Occupation</th>
<th>Visitors Age</th> -->
</tr>
</thead>
<tbody>
<?php
// Database connection
$mysqli = new mysqli('localhost', 'root', '', 'cvrs_db');

// Check connection
if ($mysqli->connect_error) {
    die("Connection failed: " . $mysqli->connect_error);
}

$sql = "SELECT * FROM marriageregistration ORDER BY marriage_id DESC";
$result = $mysqli->query($sql);

if ($result && $result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        // Safe sanitization - handle null values
        $marriage_id = isset($row['marriage_id']) ? htmlspecialchars($row['marriage_id']) : '';
        $marriage_date = isset($row['marriage_date']) ? htmlspecialchars($row['marriage_date']) : '';
        $maleresident_id = isset($row['maleresident_id']) ? htmlspecialchars($row['maleresident_id']) : '';
        $femaleresident_id = isset($row['femaleresident_id']) ? htmlspecialchars($row['femaleresident_id']) : '';
        $city_resident_id = isset($row['city_resident_id']) ? htmlspecialchars($row['city_resident_id']) : '';
        // $visitors_full_name = isset($row['visitors_full_name']) ? htmlspecialchars($row['visitors_full_name']) : '';
        // $visitors_permannent = isset($row['Visitors_permannent']) ? htmlspecialchars($row['Visitors_permannent']) : '';
        // $visitors_phone_no = isset($row['visitors_phone_no']) ? htmlspecialchars($row['visitors_phone_no']) : '';
        // $visitors_occupation = isset($row['visitors_occupation']) ? htmlspecialchars($row['visitors_occupation']) : '';
        // $visitors_age = isset($row['visitors_age']) ? htmlspecialchars($row['visitors_age']) : '';
        // ?>
        <tr>
            <td><?php echo $marriage_id; ?></td>
            <td><?php echo $marriage_date; ?></td>
            <td><?php echo $maleresident_id; ?></td>
            <td><?php echo $femaleresident_id; ?></td>
            <td><?php echo $city_resident_id; ?></td>
            <!-- <td><?php echo $visitors_full_name; ?></td>
            <td><?php echo $visitors_permannent; ?></td>
            <td><?php echo $visitors_phone_no; ?></td>
            <td><?php echo $visitors_occupation; ?></td>
            <td><?php echo $visitors_age; ?></td> -->
        </tr>
        <?php
    }
} else {
    echo '<tr><td colspan="10" class="text-center">No marriage records found.</td></tr>';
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