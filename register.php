<?php

include 'db.php';

if(isset($_POST['register']))
{
    $name = $_POST['name'];
    $email = $_POST['email'];

    $password = password_hash(
        $_POST['password'],
        PASSWORD_DEFAULT
    );

    $check = mysqli_query(
        $conn,
        "SELECT * FROM users WHERE email='$email'"
    );

    if(mysqli_num_rows($check) > 0)
    {
        $error = "Email already exists!";
    }
    else
    {
        $sql = "INSERT INTO users(name,email,password)
                VALUES('$name','$email','$password')";

        if(mysqli_query($conn,$sql))
        {
            header("Location: login.php");
            exit();
        }
        else
        {
            $error = "Registration Failed!";
        }
    }
}

?>

<!DOCTYPE html>
<html>
<head>

<title>Register</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<style>

body{
    background:#f4f6f9;
}

.register-card{
    width:450px;
    margin:60px auto;
    background:#fff;
    padding:30px;
    border-radius:10px;
    box-shadow:0 0 15px rgba(0,0,0,0.1);
}

</style>

</head>
<body>

<div class="register-card">

    <h2 class="text-center mb-4">
        User Registration
    </h2>

    <?php if(isset($error)){ ?>

        <div class="alert alert-danger">
            <?php echo $error; ?>
        </div>

    <?php } ?>

    <form method="POST">

        <input
            type="text"
            name="name"
            class="form-control mb-3"
            placeholder="Enter Name"
            required>

        <input
            type="email"
            name="email"
            class="form-control mb-3"
            placeholder="Enter Email"
            required>

        <input
            type="password"
            name="password"
            class="form-control mb-3"
            placeholder="Enter Password"
            required>

        <button
            type="submit"
            name="register"
            class="btn btn-success w-100">
            Register
        </button>

    </form>

    <p class="text-center mt-3">
        Already have an account?
        <a href="login.php">Login Here</a>
    </p>

</div>

</body>
</html>