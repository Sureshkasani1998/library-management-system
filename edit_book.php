<!DOCTYPE html>
<html>
<head>
    <title>Edit Book</title>

    <meta charset="UTF-8">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>

        body{
            background:#f4f7fb;
        }

        .card{
            border:none;
            border-radius:15px;
            box-shadow:0 8px 25px rgba(0,0,0,.12);
        }

        .form-control{
            height:50px;
            border-radius:10px;
        }

        .btn-success{
            height:50px;
            font-size:18px;
            border-radius:10px;
        }

        h2{
            font-weight:bold;
        }

    </style>

</head>
<body>

<div class="container mt-5">

<div class="row justify-content-center">

<div class="col-md-7">

<div class="card p-4">

<h2 class="text-center mb-4">
📚 Edit Book
</h2>

<?php
if(isset($_POST['update_book']))
{
?>
<div class="alert alert-success">
    Book Updated Successfully.
</div>
<?php
}
?>

<form method="POST">

<div class="mb-3">
<label class="form-label">Book Name</label>

<input
type="text"
class="form-control"
name="book_name"
value="<?php echo $row['book_name']; ?>"
required>

</div>

<div class="mb-3">

<label class="form-label">
Author Name
</label>

<input
type="text"
class="form-control"
name="author_name"
value="<?php echo $row['author_name']; ?>"
required>

</div>

<div class="mb-3">

<label class="form-label">
Category
</label>

<input
type="text"
class="form-control"
name="category"
value="<?php echo $row['category']; ?>"
required>

</div>

<div class="mb-4">

<label class="form-label">
Quantity
</label>

<input
type="number"
class="form-control"
name="quantity"
value="<?php echo $row['quantity']; ?>"
required>

</div>

<div class="d-grid">

<button
type="submit"
name="update_book"
class="btn btn-success">

Update Book

</button>

</div>

</form>

<div class="text-center mt-3">

<a href="view_books.php" class="btn btn-secondary">
← Back
</a>

</div>

</div>

</div>

</div>

</div>

</body>
</html>