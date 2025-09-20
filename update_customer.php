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
        $id = $_POST['customer_id'];
        $phone = $_POST['phone'];
        $email = $_POST['email'];
        $address = $_POST['address'];

        $sql = "UPDATE customers SET phone='$phone', email='$email', address='$address' WHERE customer_id=$id";

        if ($conn->query($sql) === TRUE) {
            echo "Customer updated successfully!";
        } else {
            echo "Error: " . $conn->error;
        }

        $conn->close();
    }
    ?>

    <form method="post" action="">
        Customer ID: <input type="number" name="customer_id" required><br>
        New Phone: <input type="text" name="phone"><br>
        New Email: <input type="email" name="email"><br>
        New Address: <input type="text" name="address"><br>
        <input type="submit" value="Update Customer">
    </form>


</body>
</html>