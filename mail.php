<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $name      = $_POST['name'] ?? '';
    $email     = $_POST['email'] ?? '';
    $phone     = $_POST['phone'] ?? '';
    $address   = $_POST['address'] ?? '';
    $msg  = $_POST['message'] ?? '';


    $to = "rutuja.rajmane@sirsonite.com";
    $subject = "Thank You for Contacting Us – SkySpace Website Connectivity";

    $message = "
    Name: $name
    Email: $email
    Phone: $phone
    Address: $address
    Message: $msg
     ";

    $headers = "From: SkySpace Website Connectivity <$email>";

    if (mail($to, $subject, $message, $headers)) {
          echo "Thank you! Your enquiry has been submitted successfully.";
    } else {
        echo "Mail sending failed. Please try again later.";
    }
}

?>