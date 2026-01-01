<?php
session_start();

if ($_POST) {
    $enteredOtp = $_POST['otp'];

    if ($enteredOtp == $_SESSION['otp']) {
        // OTP is correct, complete registration
        include('includes/dbconnection.php');
        
        $userData = $_SESSION['user_data'];

        $sql = "Insert Into tbldoctor(FullName, MobileNumber, Email, Specialization, Password) 
                Values(:fname, :mobno, :email, :sid, :password)";
        $query = $dbh->prepare($sql);
        $query->bindParam(':fname', $userData['fname'], PDO::PARAM_STR);
        $query->bindParam(':mobno', $userData['mobno'], PDO::PARAM_INT);
        $query->bindParam(':email', $userData['email'], PDO::PARAM_STR);
        $query->bindParam(':sid', $userData['sid'], PDO::PARAM_INT);
        $query->bindParam(':password', $userData['password'], PDO::PARAM_STR);
        $query->execute();

        if ($dbh->lastInsertId()) {
            echo "<script>alert('You have registered successfully');</script>";
            session_unset(); // Clear session
            header('Location: login.php'); // Redirect to login page
        } else {
            echo "<script>alert('Something went wrong. Please try again');</script>";
        }
    } else {
        $error_message = "Invalid OTP. Please try again.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Verify OTP</title>
    <style>
        /* Add your styles here */
    </style>
</head>
<body>

<div class="container">
    <h2>Verify OTP</h2>
    <form method="POST" action="">
        <label for="otp">Enter OTP:</label>
        <input type="text" name="otp" required>
        <input type="submit" value="Verify OTP">
    </form>
    <?php if (isset($error_message)) { echo "<div class='error-message'>$error_message</div>"; } ?>
</div>

</body>
</html>
