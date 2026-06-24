<?php

include 'db.php';

$id = $_GET['id'];

$result = mysqli_query($conn, "SELECT * FROM books WHERE id=$id");
$row = mysqli_fetch_assoc($result);

if(isset($_POST['update_book']))
{
    $book_name = $_POST['book_name'];
    $author_name = $_POST['author_name'];
    $category = $_POST['category'];
    $quantity = $_POST['quantity'];

    $sql = "UPDATE books
            SET book_name='$book_name',
                author_name='$author_name',
                category='$category',
                quantity='$quantity'
            WHERE id=$id";

    if(mysqli_query($conn, $sql))
    {
        echo "Book Updated Successfully!";
    }
}

?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Book</title>
</head>
<body>

<h2>Edit Book</h2>

<form method="POST">

    <input type="text"
           name="book_name"
           value="<?php echo $row['book_name']; ?>"
           required>

    <br><br>

    <input type="text"
           name="author_name"
           value="<?php echo $row['author_name']; ?>"
           required>

    <br><br>

    <input type="text"
           name="category"
           value="<?php echo $row['category']; ?>"
           required>

    <br><br>

    <input type="number"
           name="quantity"
           value="<?php echo $row['quantity']; ?>"
           required>

    <br><br>

    <button type="submit" name="update_book">
        Update Book
    </button>

</form>

</body>
</html>