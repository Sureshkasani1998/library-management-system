<?php

session_start();

if(!isset($_SESSION['user_id']))
{
    header("Location: login.php");
    exit();
}

include 'db.php';

$sql = "SELECT issued_books.*, books.book_name
        FROM issued_books
        LEFT JOIN books
        ON issued_books.book_id = books.id
        ORDER BY issued_books.id DESC";

$result = mysqli_query($conn, $sql);

include 'header.php';

?>

<div class="card shadow">

    <div class="card-header bg-info text-white">
        <h4 class="mb-0">Issued Books List</h4>
    </div>

    <div class="card-body">

        <div class="table-responsive">

            <table class="table table-bordered table-hover">

                <thead class="table-dark">

                <tr>
                    <th>ID</th>
                    <th>Book Name</th>
                    <th>Student Name</th>
                    <th>Issue Date</th>
                    <th>Return Date</th>
                    <th>Status</th>
                    <th>Action</th>
                </tr>

                </thead>

                <tbody>

                <?php while($row = mysqli_fetch_assoc($result)) { ?>

                    <tr>

                        <td><?php echo $row['id']; ?></td>

                        <td><?php echo $row['book_name']; ?></td>

                        <td><?php echo $row['student_name']; ?></td>

                        <td><?php echo $row['issue_date']; ?></td>

                        <td>
                            <?php echo $row['return_date']; ?>
                        </td>

                        <td>

                            <?php if($row['status'] == 'Issued') { ?>

                                <span class="badge bg-warning text-dark">
                                    Issued
                                </span>

                            <?php } else { ?>

                                <span class="badge bg-success">
                                    Returned
                                </span>

                            <?php } ?>

                        </td>

                        <td>

                            <?php if($row['status'] == 'Issued') { ?>

                                <a href="return_book.php?id=<?php echo $row['id']; ?>"
                                   class="btn btn-success btn-sm">
                                    Return Book
                                </a>

                            <?php } else { ?>

                                <span class="text-success">
                                    Completed
                                </span>

                            <?php } ?>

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

            <a href="issue_book.php"
               class="btn btn-warning">
                Issue New Book
            </a>

        </div>

    </div>

</div>

<?php include 'footer.php'; ?>