<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

        <?php
        include 'db.php';

        if ($_SERVER["REQUEST_METHOD"] == "POST") {
            $name = $_POST['name']; // Use the correct variable

            $sql = "DELETE FROM customers WHERE name='$name'";

            if ($conn->query($sql) === TRUE) {
                echo "Customer deleted successfully!";
            } else {
                echo "Error: " . $conn->error;
            }

            $conn->close();
        }
        ?>

        <form method="post" action="">
            Customer name: <input type="text" name="name" required><br>
            <input type="submit" value="Delete Customer">
        </form>

    
</body>
</html>