<?php
session_start();
include("includes/db_con.php");

$error = '';
$empty = '';

if (isset($_POST['submit'])) {
    if (empty($_POST['username']) || empty($_POST['password'])) {
        $empty = "Username or Password cannot be empty.";
    } else {
        $username = trim($_POST['username']);
        $password = $_POST['password'];

        // Use prepared statement
        $query = "SELECT * FROM account WHERE username = ? AND password = ?";
        $stmt = $con->prepare($query);
        $stmt->bind_param("ss", $username, $password);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows > 0) {
            $data = $result->fetch_assoc();
            
            $id = $data['account_id'];
            $name = $data['fname'];
            $photo = $data['photo'];
            $type = $data['user_type'];
            $kebele_no = $data['kebele_no'] ?? '';
            $city_zone = $data['city_zone'] ?? '';

            // Set session variables like your example
            $_SESSION['id'] = $id; // Main session ID like your example
            $_SESSION['user_id'] = $id;
            $_SESSION['fname'] = $name;
            $_SESSION['username'] = $username;
            $_SESSION['user_type'] = $type;
            $_SESSION['photo'] = $photo;
            $_SESSION['logged_in'] = true;
            $_SESSION['counter'] = 1; // Like your example
            
            // Set role-specific session variables
            switch($type) {
                case 'City_admin':
                    $_SESSION['cityad_loged'] = $id;
                    $_SESSION['city_zone'] = $city_zone;
                    $redirect_url = "C_index.php";
                    break;
                case 'Kebele_admin':
                    $_SESSION['kebele_loged'] = $id;
                    $_SESSION['kebele_no'] = $kebele_no;
                    $redirect_url = "K_index.php";
                    break;
                case 'Resident':
                    $_SESSION['res_loged'] = $id;
                    $_SESSION['resident_id'] = $id;
                    $redirect_url = "R_index.php";
                    break;
                default:
                    $redirect_url = "index.php";
                    break;
            }

            // Regenerate session ID for security
            session_regenerate_id(true);
            
            // Redirect to appropriate dashboard
            header("Location: $redirect_url");
            exit();
            
        } else {
            // Invalid credentials
            echo "<script>
                    alert('Invalid username or password!');
                    window.location.href = 'index.php';
                  </script>";
            exit();
        }

        $stmt->close();
    }
}

$con->close();
?>