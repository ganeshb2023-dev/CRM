<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CRM System</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<h2>Customer Relationship Management</h2>
<div class="container">
    <a href="add.html">Add New Customer</a>
    <form action="search.php" method="get">
        <input type="text" name="query" placeholder="Search for customers...">
        <button type="submit">Search</button>
    </form>

    <table>
        <tr>
            <th>Name</th>
            <th>Email</th>
            <th>Phone</th>
            <th>Address</th>
            <th>Last Contacted</th>
            <th>Actions</th>
        </tr>

        <?php
        include 'db.php';
        $result = $conn->query("SELECT * FROM customers");

        if ($result->num_rows > 0) {
            while($row = $result->fetch_assoc()) {
                echo "<tr>
                    <td>{$row['name']}</td>
                    <td>{$row['email']}</td>
                    <td>{$row['phone']}</td>
                    <td>{$row['address']}</td>
                    <td>{$row['last_contacted']}</td>
                    
                    <td>
    <a href='edit.php?id={$row['id']}'>Edit</a> |
    <a href='delete.php?id={$row['id']}' onclick=\"return confirm('Are you sure?')\">Delete</a> |
    <a href='contact.php?id={$row['id']}'>Contact</a>
</td>
                </tr>";
            }
        } else {
            echo "<tr><td colspan='6'>No customers found.</td></tr>";
        }

        $conn->close();
        ?>
    </table>
</div>
</body>
</html>
