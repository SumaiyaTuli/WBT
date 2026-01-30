<?php
include_once('data.php');

$p_id = $_GET['p_id'];

$result = $conn->query("SELECT * FROM products WHERE p_id=$p_id");
$product = $result->fetch_assoc();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $conn->query("DELETE FROM products WHERE p_id=$p_id");
    header("Location: display.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Delete Product</title>
</head>
<body>

<h2>DELETE PRODUCT</h2>
<hr>

<p>Name: <?php echo $product['name']; ?></p>
<p>Buying Price: <?php echo $product['b_price']; ?></p>
<p>Selling Price: <?php echo $product['s_price']; ?></p>
<p>Displayable: <?php echo ($product['display'] == 'display') ? 'Yes' : 'No'; ?></p>

<hr>

<form method="POST">
    <input type="submit" value="Delete">
</form>

</body>
</html>
