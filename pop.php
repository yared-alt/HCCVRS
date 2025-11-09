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
              Population Distribution<br /><small>Major Population Related Information</small>
            </h1>
          </div>
        </div>

        <!-- /.row -->
        <div class="row">
          <div class="col-lg-12">
          </div>
        </div>
        <!-- /.row -->


        <!-- /.row -->

      </div>
      <!-- /.container-fluid -->
      <?php
      $mysqli = new mysqli('localhost', 'root', '', 'cvrs_db');
      
      // Check connection
      if ($mysqli->connect_error) {
          die("Connection failed: " . $mysqli->connect_error);
      }
      ?>
      <div class="row">
        <div class="col-sm-4">
          <div class="panel panel-default">
            <div class="panel-heading">
              <h3 class="panel-title">Total Number Of Residents</h3>
            </div>
            <div class="panel-body">
              <?php
              $sql = "SELECT * FROM residentregistration";
              $result = $mysqli->query($sql);
              $num = $result->num_rows;
              echo $num;
              ?>
            </div>
          </div>
          <div class="panel panel-default">
            <div class="panel-heading">
              <h3 class="panel-title">Residents Below 18</h3>
            </div>
            <div class="panel-body">
              <?php
              $sql = "SELECT * FROM residentregistration WHERE age < 18";
              $result = $mysqli->query($sql);
              $num = $result->num_rows;
              echo $num;
              ?>
            </div>
          </div>
        </div>
        <!-- /.col-sm-4 -->
        <div class="col-sm-4">
          <div class="panel panel-info">
            <div class="panel-heading">
              <h3 class="panel-title">Total Number of Males</h3>
            </div>
            <div class="panel-body">
              <?php
              $sql = "SELECT * FROM residentregistration WHERE sex = 'male'";
              $result = $mysqli->query($sql);
              $num = $result->num_rows;
              echo $num;
              ?>
            </div>
          </div>
          <div class="panel panel-info">
            <div class="panel-heading">
              <h3 class="panel-title">Residents Above 18</h3>
            </div>
            <div class="panel-body">
              <?php
              $sql = "SELECT * FROM residentregistration WHERE age >= 18";
              $result = $mysqli->query($sql);
              $num = $result->num_rows;
              echo $num;
              ?>
            </div>
          </div>
        </div>
        <!-- /.col-sm-4 -->
        <div class="col-sm-4">
          <div class="panel panel-danger">
            <div class="panel-heading">
              <h3 class="panel-title">Total Number of Females</h3>
            </div>
            <div class="panel-body">
              <?php
              $sql = "SELECT * FROM residentregistration WHERE sex = 'female'";
              $result = $mysqli->query($sql);
              $num = $result->num_rows;
              echo $num;
              ?>
            </div>
          </div>
          <div class="panel panel-danger">
            <div class="panel-heading">
              <h3 class="panel-title">Number of Infants</h3>
            </div>
            <div class="panel-body">
              <?php
              $i = 0;
              $sql = "SELECT * FROM birthregistration";
              $result = $mysqli->query($sql);

              $Today = date('y:m:d');
              $now = date('Y', strtotime($Today));

              if ($result && $result->num_rows > 0) {
                  while ($row = $result->fetch_assoc()) {
                      $year = substr($row['date_of_birth'], 0, 4);
                      $age = $now - $year;
                      if ($age <= 5) {
                          $i++;
                      }
                  }
              }
              echo $i;
              ?>
            </div>
          </div>
        </div>
        <!-- /.col-sm-4 -->
        <div class="col-sm-4">
          <div class="panel panel-default">
            <div class="panel-heading">
              <h3 class="panel-title">Number of Registered Houses in K_01</h3>
            </div>
            <div class="panel-body">
              <?php
              $sql = "SELECT * FROM residentregistration WHERE kebele_no = 'k01'";
              $result = $mysqli->query($sql);
              $num = $result->num_rows;
              echo $num;
              ?>
            </div>
          </div>
        </div>
        <!-- /.col-sm-4 -->
        <div class="col-sm-4">
          <div class="panel panel-info">
            <div class="panel-heading">
              <h3 class="panel-title">Number of Registered Houses in K_02</h3>
            </div>
            <div class="panel-body">
              <?php
              $sql = "SELECT * FROM residentregistration WHERE kebele_no = 'k02'";
              $result = $mysqli->query($sql);
              $num = $result->num_rows;
              echo $num;
              ?>
            </div>
          </div>
        </div>
        <!-- /.col-sm-4 -->
        <div class="col-sm-4">
          <div class="panel panel-danger">
            <div class="panel-heading">
              <h3 class="panel-title">Number of Registered Houses in K_03</h3>
            </div>
            <div class="panel-body">
              <?php
              $sql = "SELECT * FROM residentregistration WHERE kebele_no = 'k03'";
              $result = $mysqli->query($sql);
              $num = $result->num_rows;
              echo $num;
              ?>
            </div>
          </div>
        </div>

        <div class="col-sm-4">
          <div class="panel panel-default">
            <div class="panel-heading">
              <h3 class="panel-title">Married Residents</h3>
            </div>
            <div class="panel-body">
              <?php
              $sql = "SELECT * FROM marriageregistration";
              $result = $mysqli->query($sql);
              $num = $result->num_rows;
              echo $num * 2; // Multiply by 2 since each marriage involves 2 residents
              ?>
            </div>
          </div>
        </div>

        <div class="col-sm-4">
          <div class="panel panel-default">
            <div class="panel-heading">
              <h3 class="panel-title">Number of Scholars</h3>
            </div>
            <div class="panel-body">
              <?php
              $sql = "SELECT * FROM residentregistration WHERE educational_status = 'Digree'";
              $result = $mysqli->query($sql);
              $deg = $result->num_rows;

              $sql2 = "SELECT * FROM residentregistration WHERE educational_status = 'Masters'";
              $result2 = $mysqli->query($sql2);
              $mas = $result2->num_rows;

              $sql3 = "SELECT * FROM residentregistration WHERE educational_status = 'PHD'";
              $result3 = $mysqli->query($sql3);
              $phd = $result3->num_rows;
              
              $total = $deg + $mas + $phd;
              echo $total;
              ?>
            </div>
          </div>
        </div>
        <div class="col-sm-4">
          <div class="panel panel-default">
            <div class="panel-heading">
              <h3 class="panel-title">Residents Below 18</h3>
            </div>
            <div class="panel-body">
              <?php
              $sql = "SELECT * FROM residentregistration WHERE age < 18";
              $result = $mysqli->query($sql);
              $num = $result->num_rows;
              echo $num;
              ?>
            </div>
          </div>
        </div>
        <!-- /.col-sm-4 -->
      </div>

      <div class="page-header">
      </div>
      <!-- /#page-wrapper -->

    </div>
    <!-- /#wrapper -->
    <?php
    $mysqli->close();
    include 'footer.php';
    ?>