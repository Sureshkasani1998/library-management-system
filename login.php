<?php
if(session_status() == PHP_SESSION_NONE)
{
    session_start();
}
?>
<!DOCTYPE html>
<html>
<head>

<title>Library Management</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

<link rel="stylesheet" href="assets/css/style.css">

</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark bg-dark">

<div class="container">

<a class="navbar-brand" href="dashboard.php">
📚 Library Management
</a>

<button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#menu">
<span class="navbar-toggler-icon"></span>
</button>

<div class="collapse navbar-collapse" id="menu">

<ul class="navbar-nav ms-auto align-items-center">

<li class="nav-item">
<a class="nav-link" href="dashboard.php">Dashboard</a>
</li>

<li class="nav-item">
<a class="nav-link" href="add_book.php">Add Book</a>
</li>

<li class="nav-item">
<a class="nav-link" href="view_books.php">View Books</a>
</li>

<li class="nav-item">
<a class="nav-link" href="issue_book.php">Issue Book</a>
</li>

<li class="nav-item">
<a class="nav-link" href="issued_books.php">Issued Books</a>
</li>

<li class="nav-item">
<a class="nav-link" href="view_users.php">Users</a>
</li>

<li class="nav-item">
<a class="nav-link text-warning" href="change-password.php">
<i class="bi bi-key-fill"></i> Change Password
</a>
</li>

<li class="nav-item d-flex align-items-center ms-3">
<i class="bi bi-person-circle fs-4 text-light me-2"></i>

<span class="text-white fw-bold">
<?php echo $_SESSION['user_name'] ?? 'User'; ?>
</span>
</li>

<li class="nav-item">
<a class="nav-link text-danger" href="logout.php">
<i class="bi bi-box-arrow-right"></i> Logout
</a>
</li>

</ul>

</div>

</div>

</nav>

<div class="container mt-4">