<?php

session_start();

if(!isset($_SESSION['user_id']))
{
    header("Location: login.php");
    exit();
}

include 'db.php';

if(isset($_POST['add_book']))
{
    $book_name = $_POST['book_name'];
    $author_name = $_POST['author_name'];
    $category = $_POST['category'];
    $quantity = $_POST['quantity'];

    $image_name = '';

    if(isset($_FILES['book_image']) && $_FILES['book_image']['error'] == 0)
    {
        $image_name = $_FILES['book_image']['name'];
        $tmp_name = $_FILES['book_image']['tmp_name'];

        move_uploaded_file(
            $tmp_name,
            "uploads/" . $image_name
        );
    }

    $sql = "INSERT INTO books
            (book_name,author_name,category,quantity,book_image)
            VALUES
            ('$book_name','$author_name','$category','$quantity','$image_name')";

    if(mysqli_query($conn,$sql))
    {
        $success = "Book Added Successfully!";
    }
    else
    {
        $error = mysqli_error($conn);
    }
}

include 'header.php';

?>

<div class="row justify-content-center">

    <div class="col-md-6">

        <div class="card shadow">

            <div class="card-header bg-primary text-white">
                Add New Book
            </div>

            <div class="card-body">

                <?php if(isset($success)) { ?>
                    <div class="alert alert-success">
                        <?php echo $success; ?>
                    </div>
                <?php } ?>

                <?php if(isset($error)) { ?>
                    <div class="alert alert-danger">
                        <?php echo $error; ?>
                    </div>
                <?php } ?>

                <form method="POST" enctype="multipart/form-data">

                    <div class="mb-3">
                        <label class="form-label">
                            Book Name
                        </label>

                        <input
                            type="text"
                            name="book_name"
                            class="form-control"
                            required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">
                            Author Name
                        </label>

                        <input
                            type="text"
                            name="author_name"
                            class="form-control"
                            required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">
                            Category
                        </label>

                        <input
                            type="text"
                            name="category"
                            class="form-control"
                            required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">
                            Quantity
                        </label>

                        <input
                            type="number"
                            name="quantity"
                            class="form-control"
                            required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">
                            Book Image
                        </label>

                        <input
                            type="file"
                            name="book_image"
                            class="form-control">
                    </div>

                    <button
                        type="submit"
                        name="add_book"
                        class="btn btn-success w-100">
                        Add Book
                    </button>

                </form>

            </div>

        </div>

    </div>

</div>

<?php include 'footer.php'; ?>