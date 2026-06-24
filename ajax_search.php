<?php

include 'db.php';

$search = $_GET['search'];

$sql = "SELECT * FROM books
        WHERE book_name LIKE '%$search%'
        OR author_name LIKE '%$search%'
        OR category LIKE '%$search%'";

$result = mysqli_query($conn,$sql);

while($row = mysqli_fetch_assoc($result))
{
?>

<tr>
    <td><?php echo $row['id']; ?></td>
    <td><?php echo $row['book_name']; ?></td>
    <td><?php echo $row['author_name']; ?></td>
    <td><?php echo $row['category']; ?></td>
    <td><?php echo $row['quantity']; ?></td>
</tr>

<?php
}
?>