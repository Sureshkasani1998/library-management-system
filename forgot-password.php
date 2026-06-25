<?php
include 'db.php';

$message = '';

if(isset($_POST['submit']))
{
    $email = $_POST['email'];

    $token = md5(rand());

    $check = mysqli_query($conn,"SELECT * FROM users WHERE email='$email'");

    if(mysqli_num_rows($check) > 0)
    {
        mysqli_query($conn,"UPDATE users SET reset_token='$token' WHERE email='$email'");

        $message = "
        <div class='alert alert-success text-center'>
            <strong>Reset Link Generated Successfully!</strong><br><br>
            <a href='reset-password.php?token=$token' class='btn btn-success'>
                Reset Password
            </a>
        </div>";
    }
    else
    {
        $message = "
        <div class='alert alert-danger text-center'>
            Email not found!
        </div>";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Forgot Password</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body{
            background:#f4f6f9;
        }

        .card{
            border:none;
            border-radius:15px;
            box-shadow:0 5px 20px rgba(0,0,0,.1);
        }
    </style>
</head>
<body>

<div class="container">
    <div class="row justify-content-center vh-100 align-items-center">

        <div class="col-md-5">

            <div class="card p-4">

                <div class="text-center mb-4">
                    <h2>Forgot Password</h2>
                    <p class="text-muted">
                        Enter your registered email address
                    </p>
                </div>

                <?php
                if($message != '')
                {
                    echo $message;
                }
                else
                {
                ?>

                <form method="POST">

                    <div class="mb-3">
                        <input type="email"
                               name="email"
                               class="form-control"
                               placeholder="Enter Email Address"
                               required>
                    </div>

                    <button type="submit"
                            name="submit"
                            class="btn btn-success w-100">
                        Send Reset Link
                    </button>

                </form>

                <?php } ?>

            </div>

        </div>

    </div>
</div>

</body>
</html>