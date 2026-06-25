<?php
session_start();
include 'db.php';

if(!isset($_SESSION['user_id']))
{
    header("Location: login.php");
    exit();
}

$message = '';

if(isset($_POST['change']))
{
    $user_id = $_SESSION['user_id'];

    $current_password = $_POST['current_password'];
    $new_password = $_POST['new_password'];

    $result = mysqli_query($conn,"SELECT * FROM users WHERE id='$user_id'");
    $user = mysqli_fetch_assoc($result);

    if(password_verify($current_password, $user['password']))
    {
        $hashed_password = password_hash($new_password, PASSWORD_DEFAULT);

        mysqli_query($conn,"
            UPDATE users
            SET password='$hashed_password'
            WHERE id='$user_id'
        ");

        session_destroy();

        echo "<script>
            alert('Password Changed Successfully! Please Login Again.');
            window.location.href='login.php';
        </script>";
        exit();
    }
    else
    {
        $message = "<div class='alert alert-danger'>Current Password is Incorrect!</div>";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Change Password</title>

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

                <h2 class="text-center mb-4">Change Password</h2>

                <?php echo $message; ?>

                <form method="POST">

                    <div class="mb-3">
                        <input type="password"
                               name="current_password"
                               class="form-control"
                               placeholder="Current Password"
                               required>
                    </div>

                    <div class="mb-3">
                        <input type="password"
                               name="new_password"
                               class="form-control"
                               placeholder="New Password"
                               required>
                    </div>

                    <button type="submit"
                            name="change"
                            class="btn btn-primary w-100">
                        Change Password
                    </button>

                </form>

            </div>

        </div>

    </div>
</div>

</body>
</html>