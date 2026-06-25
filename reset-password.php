<?php
include 'db.php';

$success = false;
$error = '';

$token = $_GET['token'] ?? $_POST['token'] ?? '';

if(isset($_POST['update']))
{
   $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $token = $_POST['token'];

    $check = mysqli_query($conn,"SELECT * FROM users WHERE reset_token='$token'");

    if(mysqli_num_rows($check) > 0)
    {
        mysqli_query($conn,"
            UPDATE users
            SET password='$password',
                reset_token=NULL,
                token_expiry=NULL
            WHERE reset_token='$token'
        ");

        $success = true;
    }
    else
    {
        $error = "Invalid or Expired Reset Link!";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Reset Password</title>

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

                <?php if($success){ ?>

                    <div class="alert alert-success text-center">
                        <h4>Password Updated Successfully!</h4>
                    </div>

                    <div class="text-center">
                        <a href="login.php" class="btn btn-success">
                            Go To Login
                        </a>
                    </div>

                <?php } else { ?>

                    <?php if(!empty($error)){ ?>
                        <div class="alert alert-danger">
                            <?php echo $error; ?>
                        </div>
                    <?php } ?>

                    <div class="text-center mb-4">
                        <h2>Reset Password</h2>
                        <p class="text-muted">Enter your new password</p>
                    </div>

                    <form method="POST">

                        <input type="hidden" name="token" value="<?php echo htmlspecialchars($token); ?>">

                        <div class="mb-3">
                            <input type="password"
                                   name="password"
                                   class="form-control"
                                   placeholder="Enter New Password"
                                   required>
                        </div>

                        <button type="submit"
                                name="update"
                                class="btn btn-success w-100">
                            Update Password
                        </button>

                    </form>

                <?php } ?>

            </div>

        </div>

    </div>
</div>

</body>
</html>