<?php
session_start();
?>
<?php
include 'userhead.php';
?>

<body>

    <div id="wrapper">
        <!-- Navigation -->
        <?php
        include 'citynavbar.php';
        ?>
        <div id="page-wrapper">

            <div class="container-fluid">


                <!-- Page Heading -->
                <div class="row">
                    <h1 class="page-header">
                        <small>Your Account Profile:</small>
                    </h1>

                    <form method="post" enctype="multipart/form-data" name="account_setting">
                        <?php
                        if (isset($_POST['submit'])) {
                            $mysqli = new mysqli('localhost', 'root', '', 'cvrs_db');

                            // Check connection
                            if ($mysqli->connect_error) {
                                die("Connection failed: " . $mysqli->connect_error);
                            }

                            $uname = htmlspecialchars($_POST['change_uname']);
                            $pass = $_POST['password'];
                            $conf_password = $_POST['conf_password'];
                            $id = $_SESSION['res_loged'];
                            $photo_name = '';

                            // File upload handling
                            if (isset($_FILES['ph']) && $_FILES['ph']['error'] === UPLOAD_ERR_OK) {
                                $photo_name = basename($_FILES['ph']['name']);
                                $target_path = 'uploads/' . $photo_name;
                                
                                // Create uploads directory if it doesn't exist
                                if (!is_dir('uploads')) {
                                    mkdir('uploads', 0755, true);
                                }
                                
                                move_uploaded_file($_FILES['ph']['tmp_name'], $target_path);
                            }

                            if ($pass == $conf_password) {
                                // Hash the password
                                $hashed_password = password_hash($pass, PASSWORD_DEFAULT);
                                
                                if (!empty($photo_name)) {
                                    $stmt = $mysqli->prepare("UPDATE residentregistration SET username=?, password=?, photo=? WHERE account_id=?");
                                    $stmt->bind_param("sssi", $uname, $hashed_password, $photo_name, $id);
                                } else {
                                    $stmt = $mysqli->prepare("UPDATE residentregistration SET username=?, password=? WHERE account_id=?");
                                    $stmt->bind_param("ssi", $uname, $hashed_password, $id);
                                }
                                
                                if ($stmt->execute()) {
                                    ?>
                                    <div class="alert alert-success" style="width:450px;">Your Account Updated Successfully!</div>
                                    <?php
                                } else {
                                    ?>
                                    <div class="alert alert-danger" style="width:450px;">Account Updating Failed!</div>
                                    <?php
                                }
                                $stmt->close();
                            } else {
                                ?>
                                <div class="alert alert-danger" style="width:450px;">Passwords do not match!</div>
                                <?php
                            }
                            $mysqli->close();
                        }
                        ?>

                        <div class="form-group">
                            <br /><img class="img-thumbnail" border="0" src="images\prof1.png" alt="Death" width="150" height="150"></b><br />
                            <label>Change your Profile Picture</label></b><br /><br />
                            <label>Upload Profile Picture</label><br />
                            <input type="file" value="Profile Picture" name="ph"><br />
                            <div>
                            </div>
                        </div>
                        <div class="form-group">
                            <label>Change Username And Password</label></b><br />
                            <label>New UserName</label>
                            <input name="change_uname" type="text" required placeholder="Enter new username" class="form-control" style="width:300px;" />
                            <label> New Passsword</label>
                            <input name="password" type="password" required placeholder="Enter new password" class="form-control" style="width:300px;" />
                            <label>Confirm Passsword</label>
                            <input name="conf_password" type="password" required placeholder="Confirm new password" class="form-control" style="width:300px;" />
                            <br><br>
                            <input type="submit" name="submit" value="Save Changes" class="btn btn-primary">
                            <input type="reset" name="reset" class="btn btn-success" value="Clear">
                            <a href="C_pofile_setting.php" class="btn btn-primary">Back</a>
                        </div>
                    </form>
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


    </div>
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