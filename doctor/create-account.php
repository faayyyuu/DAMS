<?php
session_start();
include("connection.php");

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;
require 'vendor/autoload.php';

if ($_POST) {
    $email = $_POST['newemail'];
    $tele = $_POST['tele'];
    $newpassword = $_POST['newpassword'];
    $cpassword = $_POST['cpassword'];

    // Check if passwords match
    if ($newpassword !== $cpassword) {
        echo "<p style='color: red; text-align: center;'>Passwords do not match. Please try again.</p>";
    } else {
        $otp = rand(100000, 999999);

        // Store user data temporarily in session
        $_SESSION['otp'] = $otp;
        $_SESSION['otp_email'] = $email;
        $_SESSION['ptel'] = $tele;
        $_SESSION['newpassword'] = $newpassword; // Storing plain text password

        // Insert user data into the patient table
        $query = "INSERT INTO patient (pemail, ptel, ppassword) VALUES ('$email', '$mobno', '$password')";

        if (mysqli_query($database, $query)) {
            // Send OTP Email
            $mail = new PHPMailer(true);
            try {
                $mail->isSMTP();
                $mail->Host = 'smtp.gmail.com';
                $mail->SMTPAuth = true;
                $mail->Username = 'nrehanyt@gmail.com';
                $mail->Password = 'jutqsqbrstabexga';
                $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
                $mail->Port = 587;

                $mail->setFrom('nrehanyt@gmail.com', 'Dr Rehan');
                $mail->addAddress($email);

                $mail->isHTML(true);
                $mail->Subject = 'OTP Verification';
                $mail->Body = "Your OTP for registration is: <strong>$otp</strong>";

                $mail->send();
                header('Location: otp_verification.php');
            } catch (Exception $e) {
                echo "Message could not be sent. Mailer Error: {$mail->ErrorInfo}";
            }
        } else {
            echo "<p style='color: red; text-align: center;'>Error: Could not store registration details. " . mysqli_error($conn) . "</p>";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Account</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f9;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
        }
        .container {
            max-width: 400px;
            width: 100%;
            background-color: #ffffff;
            padding: 2em;
            border-radius: 10px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
        }
        h2 {
            text-align: center;
            color: #333;
            margin-bottom: 1em;
        }
        label {
            display: block;
            font-weight: bold;
            margin-top: 10px;
            color: #555;
        }
        input[type="email"], input[type="tel"], input[type="password"] {
            width: 100%;
            padding: 10px;
            margin-top: 5px;
            margin-bottom: 15px;
            border-radius: 5px;
            border: 1px solid #ddd;
            box-sizing: border-box;
        }
        button {
            width: 100%;
            padding: 10px;
            background-color: #4CAF50;
            color: white;
            border: none;
            border-radius: 5px;
            font-size: 16px;
            cursor: pointer;
            transition: background-color 0.3s;
        }
        button:hover {
            background-color: #45a049;
        }
        .error-message {
            color: red;
            text-align: center;
            font-weight: bold;
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>Create Account</h2>
        <form action="" method="POST">
            <label for="newemail">Email:</label>
            <input type="email" name="newemail" id="newemail" placeholder="Enter your email" required>
            
            <label for="tele">Mobile Number:</label>
            <input type="tel" name="tele" id="tele" placeholder="e.g., 0712345678" required>
            
            <label for="newpassword">Create New Password:</label>
            <input type="password" name="newpassword" id="newpassword" placeholder="Enter password" required>
            
            <label for="cpassword">Confirm Password:</label>
            <input type="password" name="cpassword" id="cpassword" placeholder="Confirm password" required>
            
            <button type="submit">Sign Up</button>
        </form>
    </div>
</body>
</html>
