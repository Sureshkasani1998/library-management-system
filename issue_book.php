<?php

session_start();

if(!isset($_SESSION['user_id']))
{
    header("Location: login.php");
    exit();
}

include 'db.php';

$books = mysqli_query(
    $conn,
    "SELECT * FROM books ORDER BY book_name ASC"
);

if(isset($_POST['issue_book']))
{
    $book_id = $_POST['book_id'];
    $student_name = $_POST['student_name'];
    $issue_date = $_POST['issue_date'];

    $sql = "INSERT INTO issued_books
            (book_id,student_name,issue_date,status)
            VALUES
            ('$book_id','$student_name','$issue_date','Issued')";

    if(mysqli_query($conn,$sql))
    {
        $success = "Book Issued Successfully!";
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

            <div class="card-header bg-warning text-dark">
                <h4 class="mb-0">Issue Book</h4>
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

                <form method="POST">

                    <div class="mb-3">

                        <label class="form-label">
                            Select Book
                        </label>

                        <select
                            name="book_id"
                            class="form-control"
                            required>

                            <option value="">
                                Choose Book
                            </option>

                            <?php while($book = mysqli_fetch_assoc($books)) { ?>

                                <option value="<?php echo $book['id']; ?>">
                                    <?php echo $book['book_name']; ?>
                                </option>

                            <?php } ?>

                        </select>

                    </div>

                    <div class="mb-3">

                        <label class="form-label">
                            Student Name
                        </label>

                        <input
                            type="text"
                            name="student_name"
                            class="form-control"
                            required>

                    </div>

                    <div class="mb-3">

                        <label class="form-label">
                            Issue Date
                        </label>

                        <input
                            type="date"
                            name="issue_date"
                            class="form-control"
                            required>

                    </div>

                    <button
                        type="submit"
                        name="issue_book"
                        class="btn btn-warning w-100">
                        Issue Book
                    </button>

                </form>

                <div class="mt-3">

                    <a href="dashboard.php"
                       class="btn btn-secondary">
                        Dashboard
                    </a>

                    <a href="issued_books.php"
                       class="btn btn-info">
                        Issued Books
                    </a>

                </div>

            </div>

        </div>

    </div>

</div>

<?php include 'footer.php'; ?>