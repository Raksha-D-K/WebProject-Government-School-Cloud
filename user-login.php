<?php
session_start();
include('includes/config.php'); // your DB connection file

if (isset($_POST['login'])) {
    $uname = $_POST['username'];
    $password = md5($_POST['password']);

    $sql = "SELECT * FROM users WHERE username = :uname AND password = :password";
    $query = $dbh->prepare($sql);
    $query->bindParam(':uname', $uname, PDO::PARAM_STR);
    $query->bindParam(':password', $password, PDO::PARAM_STR);
    $query->execute();

    if ($query->rowCount() > 0) {
        $_SESSION['userlogin'] = $uname;
        echo "<script>location.href='user-dashboard.php';</script>";
    } else {
        echo "<script>alert('Invalid username or password');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>User Login</title>
    <link rel="stylesheet" href="css/bootstrap.min.css">
    <style>
        body { background: #f5f7fa; }
        .login-box {
            margin-top: 80px;
            padding: 30px;
            box-shadow: 0 0 10px rgba(0,0,0,0.2);
            background: white;
            border-radius: 10px;
        }
        .eye-icon {
            position: absolute;
            right: 20px;
            top: 35px;
            cursor: pointer;
        }
    </style>
</head>
<body>
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-4 login-box">
            <h3 class="text-center">User Login</h3>
            <form method="post">
                <div class="form-group">
                    <label>Username</label>
                    <input type="text" name="username" class="form-control" required />
                </div>
                <div class="form-group position-relative">
                    <label>Password</label>
                    <input type="password" name="password" id="password-field" class="form-control" required />
                    <span toggle="#password-field" class="fa fa-fw fa-eye eye-icon toggle-password"></span>
                </div>
                <button type="submit" name="login" class="btn btn-primary btn-block">Login</button>
            </form>
        </div>
    </div>
</div>

<!-- JS -->
<script src="js/jquery/jquery-2.2.4.min.js"></script>
<script src="js/bootstrap/bootstrap.min.js"></script>
<script>
    $(".toggle-password").click(function() {
        $(this).toggleClass("fa-eye fa-eye-slash");
        var input = $($(this).attr("toggle"));
        input.attr("type", input.attr("type") === "password" ? "text" : "password");
    });
</script>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</body>
</html>
