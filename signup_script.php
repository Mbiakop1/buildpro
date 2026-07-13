<?php
require "includes/common.php";
require "includes/mail_config.php";
require "includes/mail_sender.php";
session_start();

$email = $_POST['eMail'];
$email = mysqli_real_escape_string($con, $email);

$pass = $_POST['password'];
$pass = mysqli_real_escape_string($con, $pass);
$pass = md5($pass);

$first = $_POST['firstName'];
$first = mysqli_real_escape_string($con, $first);

$last = $_POST['lastName'];
$last = mysqli_real_escape_string($con, $last);

$phone = $_POST['phone'];
$phone = mysqli_real_escape_string($con, $phone);

if (empty($phone) || !preg_match('/^6[0-9]{8}$/', $phone)) {
    $m = "Please enter a valid phone number with 9 digits starting with 6.";
    header('location: index.php?error=' . urlencode($m));
    exit();
}

$query = "SELECT * from users where email_id='$email'";
$result = mysqli_query($con, $query);
$num = mysqli_num_rows($result);
if ($num != 0) {

    $m = "Email Already Exists";
    header('location: index.php?error=' . $m);

} else {
    $quer = "INSERT INTO users(email_id,first_name,last_name,phone,password) values('$email','$first','$last','$phone','$pass')";
    if (!mysqli_query($con, $quer)) {
        $m = "Unable to create your account. Please try again.";
        header('location: index.php?error=' . $m);
        exit();
    }

    $user_id = (int) mysqli_insert_id($con);
    if ($user_id <= 0) {
        $m = "Unable to create your account. Please try again.";
        header('location: index.php?error=' . $m);
        exit();
    }

    $_SESSION['email'] = $email;
    $_SESSION['user_id'] = $user_id;

    $welcomeSubject = 'Welcome to BuildPro Supplies';
    $welcomeMessage = '<h2>Welcome to BuildPro Supplies</h2><p>Thank you for creating an account with us. You can now browse products and place orders.</p>';
    send_html_mail($email, $welcomeSubject, $welcomeMessage);

    header('location:products.php');
}
?>