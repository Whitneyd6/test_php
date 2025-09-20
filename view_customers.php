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

        $sql = "SELECT name, phone, email, address FROM customers";
        $result = $conn->query($sql);

        if ($result->num_rows > 0) {
            echo "<table border='1'>
                    <tr>
                        <th>Name</th><th>Phone</th><th>Email</th><th>Address</th>
                    </tr>";
            while($row = $result->fetch_assoc()) {
                echo "<tr>
                        
                        <td>".$row["name"]."</td>
                        <td>".$row["phone"]."</td>
                        <td>".$row["email"]."</td>
                        <td>".$row["address"]."</td>
                    </tr>";
            }
            echo "</table>";
        } else {
            echo "0 results";
        }

        $conn->close();
        ?>





    
</body>
</html>