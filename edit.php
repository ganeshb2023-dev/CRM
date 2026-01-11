<?php
include 'db.php';
$id = $_GET['id'];
$result = $conn->query("SELECT * FROM customers WHERE id = $id");
$row = $result->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Customer</title>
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
<h2>Edit Customer</h2>

<form action="edit_process.php" method="post">
    <input type="hidden" name="id" value="<?php echo $row['id']; ?>">
    <label>Name:</label>
    <input type="text" name="name" value="<?php echo $row['name']; ?>" required><br>
    <label>Email:</label>
    <input type="email" name="email" value="<?php echo $row['email']; ?>"><br>
    <label>Phone:</label>
    <input type="text" name="phone" value="<?php echo $row['phone']; ?>"><br>
    <label>Address:</label>
    <textarea name="address"><?php echo $row['address']; ?></textarea><br>
    <label>Notes:</label>
    <textarea name="notes"><?php echo $row['notes']; ?></textarea><br>
    <button type="submit">Update Customer</button>
</form>
</body>
</html>
