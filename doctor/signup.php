<?php 
session_start();
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// Include necessary files
include('includes/dbconnection.php');
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;
//require 'vendor/autoload.php';
require 'vendor/autoload.php';

if (isset($_POST['submit'])) {
    // Collecting form data
    $fname = $_POST['fname'];
    $mobno = $_POST['mobno'];
    $email = $_POST['email'];
    $sid = $_POST['specializationid'];
    $password = $_POST['password'];
    $cpassword = $_POST['cpassword'];

    // Password validation (Check if passwords match)
    if ($password !== $cpassword) {
        echo "<p style='color: red; text-align: center;'>Passwords do not match. Please try again.</p>";
    } else {
        // Hash the password for security
        $hashedPassword = md5($password);

        // Check if email already exists in the database
        $ret = "SELECT Email FROM tbldoctor WHERE Email=:email";
        $query = $dbh->prepare($ret);
        $query->bindParam(':email', $email, PDO::PARAM_STR);
        $query->execute();
        $results = $query->fetchAll(PDO::FETCH_OBJ);

        if ($query->rowCount() == 0) {
            // Generate OTP
            $otp = rand(100000, 999999);
            $_SESSION['otp'] = $otp;
            $_SESSION['email'] = $email;

            // Save user details temporarily in session (until OTP is verified)
            $_SESSION['user_data'] = array(
                'fname' => $fname,
                'mobno' => $mobno,
                'email' => $email,
                'sid' => $sid,
                'password' => $hashedPassword
            );

            // Send OTP to the user's email using PHPMailer
            $mail = new PHPMailer(true);
            try {
                $mail->isSMTP();
                $mail->Host = 'smtp.gmail.com';
                $mail->SMTPAuth = true;
                $mail->Username = 'nrehanyt@gmail.com';  // Your email
                $mail->Password = 'jutqsqbrstabexga';    // Your SMTP password
                $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
                $mail->Port = 587;

                $mail->setFrom('nrehanyt@gmail.com', 'Dr Rehan');
                $mail->addAddress($email);

                $mail->isHTML(true);
                $mail->Subject = 'OTP Verification';
                $mail->Body = "Your OTP for registration is: <strong>$otp</strong>";

                $mail->send();
                
                // Redirect to OTP verification page
                header('Location: verify-otp.php');
                exit;

            } catch (Exception $e) {
                echo "Message could not be sent. Mailer Error: {$mail->ErrorInfo}";
            }
        } else {
            echo "<script>alert('Email-id already exists. Please try again');</script>";
        }
    }
}
?>

<!doctype html>
<html lang="en">
<head>
    <title>Edoc - Registration Page</title>
    <link rel="stylesheet" href="libs/bower/font-awesome/css/font-awesome.min.css">
    <link rel="stylesheet" href="libs/bower/material-design-iconic-font/dist/css/material-design-iconic-font.min.css">
    <link rel="stylesheet" href="libs/bower/animate.css/animate.min.css">
    <link rel="stylesheet" href="assets/css/bootstrap.css">
    <link rel="stylesheet" href="assets/css/core.css">
    <link rel="stylesheet" href="assets/css/misc-pages.css">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Raleway:400,500,600,700,800,900,300">
</head>
<body class="simple-page">
    <div id="back-to-home">
        <a href="../index.php" class="btn btn-outline btn-default"><i class="fa fa-home animated zoomIn"></i></a>
    </div>
    <div class="simple-page-wrap">
        <div class="simple-page-logo animated swing">
            <span style="color: white"><i class="fa fa-gg"></i></span>
            <span style="color: white">Edoc</span>
        </div><!-- logo -->

        <div class="simple-page-form animated flipInY" id="login-form">
            <h4 class="form-title m-b-xl text-center">Sign Up With Your Account</h4>
            <form action="" method="post">
                <div class="form-group">
                    <input id="fname" type="text" class="form-control" placeholder="Full Name" name="fname" required="true" onkeypress="return isCharacterKey(event)">
                </div>

                <div class="form-group">
                    <input id="email" type="email" class="form-control" placeholder="Email" name="email" required="true">
                </div>
                
                <div class="form-group">
                    <input id="mobno" type="text" class="form-control" placeholder="Mobile" name="mobno" maxlength="10" pattern="[0-9]+" required="true" onkeypress="return isNumberKey(event)">
                </div>

                <script>
                    // Number validation
                    function isNumberKey(evt) {
                        var charCode = (evt.which) ? evt.which : evt.keyCode;
                        var input = evt.target.value;
                        if (charCode > 31 && (charCode < 48 || charCode > 57)) return false;
                        if (input.length >= 10) return false;
                        return true;
                    }

                    // Character validation
                    function isCharacterKey(evt) {
                        var charCode = (evt.which) ? evt.which : evt.keyCode;
                        if (charCode !== 32 && (charCode < 65 || (charCode > 90 && charCode < 97) || charCode > 122)) return false;
                        return true;
                    }
                </script>

                <div class="form-group">
                    <select class="form-control" name="specializationid">
                        <option value="">Choose Specialization</option>
                        <?php
                            $sql1 = "SELECT * from tblspecialization";
                            $query1 = $dbh->prepare($sql1);
                            $query1->execute();
                            $results1 = $query1->fetchAll(PDO::FETCH_OBJ);

                            if ($query1->rowCount() > 0) {
                                foreach ($results1 as $row1) {
                                    echo '<option value="' . htmlentities($row1->ID) . '">' . htmlentities($row1->Specialization) . '</option>';
                                }
                            }
                        ?>
                    </select>
                </div>

                <div class="form-group">
                    <input id="password" type="password" class="form-control" placeholder="Password" name="password" required>
                    <div id="password-alert" style="color:red; display:none;">
                        Password must be at least 8 characters long and contain an uppercase letter, a lowercase letter, a number, and a special character.
                    </div>
                </div>

                <div class="form-group">
                    <input id="cpassword" type="password" class="form-control" placeholder="Confirm Password" name="cpassword" required>
                </div>

                <script>
                    document.getElementById('password').addEventListener('input', function() {
                        var password = this.value;
                        var passwordAlert = document.getElementById('password-alert');
                        var strongPasswordPattern = /^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[@$!%*?&])[A-Za-z\d@$!%*?&]{8,}$/;
                        if (!strongPasswordPattern.test(password)) {
                            passwordAlert.style.display = 'block'; // Show alert if password is weak
                        } else {
                            passwordAlert.style.display = 'none'; // Hide alert if password is strong
                        }
                    });
                </script>

                <input type="submit" class="btn btn-primary" value="Register" name="submit">
            </form>
        </div><!-- #login-form -->

        <div class="simple-page-footer">
            <p>
                <small>Do you have an account?</small>
                <a href="login.php">SIGN IN</a>
            </p>
        </div>
    </div><!-- .simple-page-wrap -->
</body>
</html>
