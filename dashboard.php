<?php

session_start();

if(!isset($_SESSION['user_id']))
{
    header("Location: login.php");
    exit();
}

include 'db.php';

$total_books = mysqli_num_rows(
    mysqli_query($conn, "SELECT * FROM books")
);

$total_users = mysqli_num_rows(
    mysqli_query($conn, "SELECT * FROM users")
);

$total_issued = mysqli_num_rows(
    mysqli_query($conn, "SELECT * FROM issued_books WHERE status='Issued'")
);

$total_returned = mysqli_num_rows(
    mysqli_query($conn, "SELECT * FROM issued_books WHERE status='Returned'")
);

?>

<!DOCTYPE html>
<html>
<head>

<title>Library Dashboard</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<style>

body{
    background:#f4f6f9;
}

.card{
    transition:0.3s;
    cursor:pointer;
}

.card:hover{
    transform:scale(1.05);
}

a{
    text-decoration:none;
    color:black;
}

</style>

</head>

<body>

<div class="container mt-5">

    <div class="text-end">
        <a href="logout.php" class="btn btn-danger">
            Logout
        </a>
    <a href="change-password.php" class="btn btn-warning">
    Change Password
</a>
</div>
    <h1 class="text-center mb-3">
        Library Management Dashboard
    </h1>

    <h4 class="text-center mb-5">
        Welcome,
        <?php echo $_SESSION['user_name']; ?>
    </h4>

    <div class="row">

        <div class="col-md-3 mb-3">

            <a href="view_books.php">

                <div class="card shadow text-center">

                    <div class="card-body">

                        <h5>Total Books</h5>

                        <h2><?php echo $total_books; ?></h2>

                    </div>

                </div>

            </a>

        </div>

        <div class="col-md-3 mb-3">

            <a href="view_users.php">

                <div class="card shadow text-center">

                    <div class="card-body">

                        <h5>Total Users</h5>

                        <h2><?php echo $total_users; ?></h2>

                    </div>

                </div>

            </a>

        </div>

        <div class="col-md-3 mb-3">

            <a href="issued_books.php">

                <div class="card shadow text-center">

                    <div class="card-body">

                        <h5>Issued Books</h5>

                        <h2><?php echo $total_issued; ?></h2>

                    </div>

                </div>

            </a>

        </div>

        <div class="col-md-3 mb-3">

            <a href="issued_books.php">

                <div class="card shadow text-center">

                    <div class="card-body">

                        <h5>Returned Books</h5>

                        <h2><?php echo $total_returned; ?></h2>

                    </div>

                </div>

            </a>

        </div>

    </div>

    <hr>

    <div class="text-center">

        <a href="add_book.php" class="btn btn-primary m-2">
            Add Book
        </a>

        <a href="view_books.php" class="btn btn-success m-2">
            View Books
        </a>

        <a href="issue_book.php" class="btn btn-warning m-2">
            Issue Book
        </a>

        <a href="issued_books.php" class="btn btn-info m-2">
            Issued Books
        </a>

        <a href="search_book.php" class="btn btn-secondary m-2">
            Search Books
        </a>

    </div>

</div>

</body>
</html>