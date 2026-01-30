<?php
include_once('data.php');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Display</title>
    <script>
        function searchProduct(val) {
            var xhr = new XMLHttpRequest();
            xhr.open("GET", "search.php?key=" + val, true);
            xhr.onload = function () {
                document.getElementById("result").innerHTML = this.responseText;
            };
            xhr.send();
        }
    </script>
</head>
<body>

<h2>Display</h2>

<input type="text" placeholder="Search product..." onkeyup="searchProduct(this.value)">
<br><br>

<table style="border-collapse: collapse;border: 1px solid black; width:50%;">
    <tr style="border: 1px solid black;">
        <td style="border: 1px solid black;">Name</td>
        <td style="border: 1px solid black;">Profit</td>
        <td style="border: 1px solid black;">Action</td>
    </tr>
    <tbody id="result">
        <?php
        $pr = $conn->query("SELECT * FROM products WHERE display='display'");
        while ($row = $pr->fetch_assoc()):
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
    </tbody>
</table>

</body>
</html>
