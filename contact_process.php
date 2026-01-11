<?php
include 'db.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $customer_id = $_POST['id'];
    $customer_name = $_POST['customer_name'];
    $customer_email = $_POST['customer_email'];
    $subject = $_POST['subject'];
    $message = $_POST['message'];
    
    // Email headers
    $headers = "From: your-email@example.com\r\n";
    $headers .= "Reply-To: your-email@example.com\r\n";
    $headers .= "Content-Type: text/plain; charset=UTF-8\r\n";
    
    // Send the email
    if (mail($customer_email, $subject, $message, $headers)) {
        echo "Email successfully sent to $customer_name at $customer_email.";
    } else {
        echo "Failed to send email.";
    }
} else {
    echo "Invalid request method.";
}

?>

<a href="index.php">Back to CRM</a>
