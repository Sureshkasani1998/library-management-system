<?php

session_start();

if(!isset($_SESSION['user_id']))
{
    header("Location: login.php");
    exit();
}

include 'db.php';

$search = '';

if(isset($_GET['search']))
{
    $search = $_GET['search'];

    $result = mysqli_query(
        $conn,
        "SELECT * FROM books
         WHERE book_name LIKE '%$search%'
         OR author_name LIKE '%$search%'
         OR category LIKE '%$search%'
         ORDER BY id DESC"
    );
}
else
{
    $result = mysqli_query(
        $conn,
        "SELECT * FROM books ORDER BY id DESC"
    );
}

include 'header.php';

?>

<div class="card shadow">

    <div class="card-header bg-success text-white">
        <h4 class="mb-0">Books List</h4>
    </div>

    <div class="card-body">

        <form method="GET" class="mb-4">

            <div class="row justify-content-end">

                <div class="col-md-4">

                    <div class="input-group">

                        <input
                            type="text"
                            name="search"
                            class="form-control"
                            placeholder="Search Book..."
                            value="<?php echo $search; ?>">

                        <button
                            class="btn btn-primary"
                            type="submit">
                            Search
                        </button>

                    </div>

                </div>

            </div>

        </form>

        <div class="table-responsive">

            <table class="table table-bordered table-hover">

                <thead class="table-dark">

                    <tr>
                        <th>ID</th>
                        <th>Image</th>
                        <th>Book Name</th>
                        <th>Author</th>
                        <th>Category</th>
                        <th>Quantity</th>
                        <th width="180">Actions</th>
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

                        <td>

                            <a
                                href="edit_book.php?id=<?php echo $row['id']; ?>"
                                class="btn btn-warning btn-sm">
                                Edit
                            </a>

                            <a
                                href="delete_book.php?id=<?php echo $row['id']; ?>"
                                class="btn btn-danger btn-sm"
                                onclick="return confirm('Are you sure?')">
                                Delete
                            </a>

                        </td>

                    </tr>

                <?php } ?>

                </tbody>

            </table>

        </div>

        <div class="mt-3">

            <a href="dashboard.php"
               class="btn btn-secondary">
                Dashboard
            </a>

            <a href="add_book.php"
               class="btn btn-success">
                Add New Book
            </a>

        </div>

    </div>

</div>

<?php include 'footer.php'; ?>