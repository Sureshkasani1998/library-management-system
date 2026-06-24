<?php

include 'db.php';

$id = $_GET['id'];

$today = date('Y-m-d');

mysqli_query(
    $conn,
    "UPDATE issued_books
     SET status='Returned',
         return_date='$today'
     WHERE id='$id'"
);

header("Location: issued_books.php");
exit();

?>