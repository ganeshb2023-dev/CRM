<?php
include 'db.php';

// Get customer ID from the URL
$id = $_GET['id'];
$result = $conn->query("SELECT * FROM customers WHERE id = $id");

// Fetch customer details
if ($result->num_rows > 0) {
    $customer = $result->fetch_assoc();
} else {
    echo "Customer not found.";
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Contact <?php echo htmlspecialchars($customer['name']); ?></title>
    <style>
      /* General Styles */
body {
    font-family: Arial, sans-serif;
    background-color: #f4f7f6;
    margin: 0;
    padding: 0;
}

h2 {
    text-align: center;
    font-size: 28px;
    margin-top: 20px;
    color: #333;
}

/* Form Container */
form {
    max-width: 700px;
    margin: 30px auto;
    background-color: #fff;
    padding: 25px;
    border-radius: 8px;
    box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
}

/* Form Labels */
label {
    font-size: 16px;
    color: #333;
    font-weight: bold;
    margin-top: 15px;
    display: inline-block;
}

/* Form Inputs */
input[type="text"], input[type="email"], textarea {
    width: 100%;
    padding: 12px;
    font-size: 16px;
    border: 1px solid #ccc;
    border-radius: 4px;
    outline: none;
    transition: border-color 0.3s ease;
    margin-bottom: 10px;
}

input[type="text"]:focus, input[type="email"]:focus, textarea:focus {
    border-color: #4CAF50;
}

/* Textarea */
textarea {
    resize: vertical;
    min-height: 120px;
}

/* Submit Button */
button {
    background-color: #4CAF50;
    color: white;
    border: none;
    padding: 12px 20px;
    font-size: 16px;
    cursor: pointer;
    border-radius: 5px;
    transition: background-color 0.3s ease;
    width: 100%;
    margin-top: 20px;
}

button:hover {
    background-color: #45a049;
}

/* Back Link */
a {
    display: block;
    text-align: center;
    margin-top: 20px;
    color: #4CAF50;
    font-size: 16px;
    text-decoration: none;
}

a:hover {
    text-decoration: underline;
}

/* Responsive Design */
@media (max-width: 768px) {
    form {
        padding: 15px;
    }

    input[type="text"], input[type="email"], textarea {
        width: 100%;
    }

    button {
        width: 100%;
    }
}

    </style>
</head>
<body>

<h2>Contact <?php echo htmlspecialchars($customer['name']); ?></h2>

<form action="contact_process.php" method="post">
    <input type="hidden" name="id" value="<?php echo $customer['id']; ?>">
    <input type="hidden" name="email" value="<?php echo htmlspecialchars($customer['email']); ?>">
    
    <label>To:</label>
    <input type="text" name="customer_name" value="<?php echo htmlspecialchars($customer['name']); ?>" readonly><br>
    
    <label>Email:</label>
    <input type="email" name="customer_email" value="<?php echo htmlspecialchars($customer['email']); ?>" readonly><br>
    
    <label>Subject:</label>
    <input type="text" name="subject" placeholder="Subject" required><br>
    
    <label>Message:</label>
    <textarea name="message" placeholder="Your message" required></textarea><br>
    
    <button type="submit">Send Email</button>
</form>

<a href="index.php">Back to CRM</a>

</body>
</html>
