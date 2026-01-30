<?php
include_once('data.php');

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = $_POST['name'];
    $b_price = $_POST['b_price'];
    $s_price = $_POST['s_price'];
    $display = isset($_POST['show']) ? "display" : "hide";

    $conn->query(
        "INSERT INTO products (name, b_price, s_price, display)
         VALUES ('$name', '$b_price', '$s_price', '$display')"
    );
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Add Product</title>
</head>
<body>

<form method="POST">
    <h2>Add Product</h2>

    Name<br>
    <input type="text" name="name" required><br><br>

    Buying Price<br>
    <input type="number" name="b_price" required><br><br>

    Selling Price<br>
    <input type="number" name="s_price" required><br><br>

    <input type="checkbox" name="show"> Display<br><br>

    <input type="submit" value="Add">
</form>

<br>

<a href="display.php">
    <button>Display</button>
</a>

</body>
</html>
