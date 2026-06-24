<?php

session_start();

if(!isset($_SESSION['user_id']))
{
    header("Location: login.php");
    exit();
}

include 'db.php';

$result = null;

if(isset($_GET['search']))
{
    $search = $_GET['search'];

    $sql = "SELECT * FROM books
            WHERE book_name LIKE '%$search%'
            OR author_name LIKE '%$search%'
            OR category LIKE '%$search%'";

    $result = mysqli_query($conn, $sql);
}

include 'header.php';

?>

<div class="card shadow">
<div class="card-header bg-primary text-white">
    <h4 class="mb-0">Search Books</h4>
</div>

<div class="card-body">

    <form method="GET">

        <div class="row justify-content-center">

            <div class="col-md-6">

                <div class="input-group">

                    <input
                        type="text"
                        name="search"
                        class="form-control"
                        placeholder="Enter Book Name, Author or Category"
                        required>

                    <button
                        type="submit"
                        class="btn btn-primary">
                        Search
                    </button>

                </div>

            </div>

        </div>

    </form>

    <?php if($result) { ?>

    <div class="table-responsive mt-4">

        <table class="table table-bordered table-hover">

            <thead class="table-dark">

                <tr>
                    <th>ID</th>
                    <th>Image</th>
                    <th>Book Name</th>
                    <th>Author</th>
                    <th>Category</th>
                    <th>Quantity</th>
                </tr>

            </thead>

            <tbody>

            <?php while($row = mysqli_fetch_assoc($result)) { ?>

                <tr>

                    <td><?php echo $row['id']; ?></td>

                    <td>

                    <?php if(!empty($row['book_image'])) { ?>

                        <img
                            src="uploads/<?php echo $row['book_image']; ?>"
                            width="60"
                            height="60"
                            class="img-thumbnail">

                    <?php } else { ?>

                        No Image

                    <?php } ?>

                    </td>

                    <td><?php echo $row['book_name']; ?></td>
                    <td><?php echo $row['author_name']; ?></td>
                    <td><?php echo $row['category']; ?></td>
                    <td><?php echo $row['quantity']; ?></td>

                </tr>

            <?php } ?>

            </tbody>

        </table>

    </div>

    <?php } ?>

    <div class="mt-3">

        <a href="dashboard.php" class="btn btn-secondary">
            Dashboard
        </a>

        <a href="view_books.php" class="btn btn-success">
            View Books
        </a>

    </div>

</div>
```

</div>

<?php include 'footer.php'; ?>
