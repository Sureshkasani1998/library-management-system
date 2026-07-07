<?php

session_start();

include 'db.php';

if(isset($_POST['login']))
{
    $email = $_POST['email'];
    $password = $_POST['password'];

    $sql = "SELECT * FROM users WHERE email='$email'";

    $result = mysqli_query($conn,$sql);

    if(mysqli_num_rows($result) > 0)
    {
        $user = mysqli_fetch_assoc($result);

        if(password_verify($password,$user['password']))
        {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_name'] = $user['name'];

            header("Location: dashboard.php");
            exit();
        }
        else
        {
            echo "Invalid Password";
        }
    }
    else
    {
        echo "User Not Found";
    }
}

?>

<!DOCTYPE html>
<html>
<head>
<title>Login</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>
<body>

<div class="container">

<div class="row justify-content-center mt-5">

<div class="col-md-4">

<div class="card p-4">

<h3 class="text-center">Login</h3>

<form method="POST">

<input type="email"
       name="email"
       class="form-control"
       placeholder="Email"
       required>

<br>

<input type="password"
       name="password"
       class="form-control"
       placeholder="Password"
       required>

<br>

<button type="submit"
        name="login"
        class="btn btn-primary w-100">
    Login
</button>
<div class="text-center mt-3">
    <a href="register.php">
        Create New Account
    </a>
    <br>
    <a href="forgot-password.php">Forgot Password?</a>
</div>


</form>

</div>

</div>

</div>

</div>

</body>
</html>