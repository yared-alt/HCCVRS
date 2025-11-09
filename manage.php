<?php
include('userhead.php');

// // Security check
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
<small>Account Management</small>
</h1>
</div>
</div>
</div>
<!-- /.container-fluid -->
<div class="row">
<div class="col-lg-12">


<div class="panel-body">
<div class="dataTable_wrapper">
    <form action="add_kadmin.php" name="cadd" method="get">
        <input type="submit" class="btn btn-primary" name="add" value="&nbsp;&nbsp;Add Kebele Admin">
    </form><br>
<table class="table table-striped table-bordered table-hover" style="width:600px;"id="dataTables-example">
<thead>
<tr bgcolor="#3399FF">
<th style="width:100px;">Account Id</th>
<b><th bgcolor="#3399FF">Name</th>
<th>Sex</th>
<th>Remove</th>
</tr></b>
</thead>
<tbody>

<?php
$sql = "SELECT * FROM account WHERE user_type = 'Kebele_admin' ORDER BY account_id ASC";
$result = $mysqli->query($sql);

if ($result && $result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $id = htmlspecialchars($row['account_id']);
        $fname = htmlspecialchars($row['fname']);
        $mname = htmlspecialchars($row['mname']);
        $lname = htmlspecialchars($row['lname']);
        $sex = htmlspecialchars($row['sex']);
        ?>
        <tr>
            <td><?php echo $id; ?></td>
            <td><?php echo $fname . " " . $mname . " " . $lname; ?></td>
            <td><?php echo $sex; ?></td>
            <td>
                <?php
                echo "<a href='delete_kadmin.php?id=" . urlencode($id) . "' class='btn btn-defualt' onclick='return confirm(\"Are you sure you want to delete this account?\")'>Delete</a>";
                ?>
            </td>
        </tr>
        <?php
    }
} else {
    echo '<tr><td colspan="4" class="text-center">No Kebele Administrators found.</td></tr>';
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

    <!-- jQuery -->
    <script src="js/jquery.js"></script>

    <!-- Bootstrap Core JavaScript -->
    <script src="js/bootstrap.min.js"></script>

    <!-- Morris Charts JavaScript -->
    <script src="js/plugins/morris/raphael.min.js"></script>
    <script src="js/plugins/morris/morris.min.js"></script>
    <script src="js/plugins/morris/morris-data.js"></script>

</body>

</html>
<?php
include 'footer.php';
?>