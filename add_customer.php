<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>add customer</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
            <?php
        include 'db.php';

        if ($_SERVER["REQUEST_METHOD"] == "POST") {
            $name = $_POST['name'];
            $phone = $_POST['phone'];
            $email = $_POST['email'];
            $address = $_POST['address'];
        


            $stmt = $conn->prepare("INSERT INTO customers (name, phone, email, address) VALUES (?, ?, ?, ?)");
            $stmt->bind_param("ssss", $name, $phone, $email, $address);

            if ($stmt->execute()) {
                echo "New customer added successfully!";
            } else {
                echo "Error: " . $stmt->error;
            }

            $stmt->close();
            $conn->close();
        }
        ?>

        <form method="post" action="">
            Name: <input type="text" name="name" required><br>
            Phone: <input type="text" name="phone"><br>
            Email: <input type="email" name="email"><br>
            Address: <input type="text" name="address"><br>
            <input type="submit" value="Add Customer">
        </form>

    

</body>
</html>