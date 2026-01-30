<?php
include_once('data.php');

$key = $_GET['key'];

$sql = "SELECT * FROM products 
        WHERE display='display' 
        AND name LIKE '%$key%'";

$result = $conn->query($sql);

while ($row = $result->fetch_assoc()):
    $profit = $row['s_price'] - $row['b_price'];
?>
<tr style="border: 1px solid black;">
    <td style="border: 1px solid black;"><?php echo $row['name']; ?></td>
    <td style="border: 1px solid black;"><?php echo $profit; ?></td>
    <td style="border: 1px solid black;">
        <a href="edit.php?p_id=<?php echo $row['p_id']; ?>">edit</a>
        |
        <a href="delete.php?p_id=<?php echo $row['p_id']; ?>">delete</a>
    </td>
</tr>
<?php endwhile; ?>
