<?php
session_start();
error_reporting(0);
include('includes/config.php');
if($_SESSION['alogin']!=''){
    $_SESSION['alogin']='';
}
if(isset($_POST['login']))
{
    $uname=$_POST['username'];
    $password=md5($_POST['password']);
    $sql ="SELECT UserName,Password FROM admin WHERE UserName=:uname and Password=:password";
    $query= $dbh -> prepare($sql);
    $query-> bindParam(':uname', $uname, PDO::PARAM_STR);
    $query-> bindParam(':password', $password, PDO::PARAM_STR);
    $query-> execute();
    $results=$query->fetchAll(PDO::FETCH_OBJ);
    if($query->rowCount() > 0)
    {
        $_SESSION['alogin']=$_POST['username'];
        echo "<script type='text/javascript'> document.location = 'dashboard.php'; </script>";
    } else {
        echo "<script>alert('Invalid Details');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
	<meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Admin Login</title>
    <link rel="stylesheet" href="css/bootstrap.min.css" media="screen">
    <link rel="stylesheet" href="css/font-awesome.min.css" media="screen">
    <link rel="stylesheet" href="css/animate-css/animate.min.css" media="screen">
    <link rel="stylesheet" href="css/prism/prism.css" media="screen">
    <link rel="stylesheet" href="css/main.css" media="screen">
    <script src="js/modernizr/modernizr.min.js"></script>
    <style>
        .input-group-addon {
            background-color: #fff;
            border-left: 0;
            cursor: pointer;
        }
    </style>
</head>
<body style="background: linear-gradient(to right, #d0e1f0ff, #e3f963ff);">

    <div class="main-wrapper">
        <div class="">
            <div class="row">
                <h1 align="center">Government School Cloud</h1>
                <div class="col-lg-3"></div>
                <div class="col-lg-6">
                    <section class="section">
                        <div class="row mt-40">
                            <div class="col-md-10 col-md-offset-1 pt-50">
                                <div class="row mt-30 ">
                                    <div class="col-md-11">
                                        <div class="panel">
                                            <div class="panel-heading">
                                                <div class="panel-title text-center">
                                                    <h4>Admin Login</h4>
                                                </div>
                                            </div>
                                            <div class="panel-body p-20">
                                                <form class="form-horizontal" method="post">
                                                	<div class="form-group">
                                                		<label for="inputEmail3" class="col-sm-2 control-label">Username</label>
                                                		<div class="col-sm-10">
                                                			<input type="text" name="username" class="form-control" id="inputEmail3" placeholder="UserName">
                                                		</div>
                                                	</div>

                                                	<div class="form-group">
                                                		<label for="password" class="col-sm-2 control-label">Password</label>
                                                		<div class="col-sm-10">
                                                		    <div class="input-group">
                                                		        <input type="password" name="password" class="form-control" id="password" placeholder="Password">
                                                		        <span class="input-group-addon" onclick="togglePassword()">
                                                		            <i class="fa fa-eye" id="toggleEye"></i>
                                                		        </span>
                                                		    </div>
                                                		</div>
                                                	</div>

                                                    <div class="form-group mt-20">
                                                		<div class="col-sm-offset-2 col-sm-10">
                                                			<button type="submit" name="login" class="btn btn-success btn-labeled pull-right">
                                                                Sign in
                                                                <span class="btn-label btn-label-right"><i class="fa fa-check"></i></span>
                                                            </button>
                                                		</div>
                                                	</div>
                                                </form>
                                            </div>
                                        </div>
                                        <p class="text-muted text-center"><small>Government School Cloud</small></p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </section>
                </div>
            </div>
        </div>
    </div>

    <!-- ========== COMMON JS FILES ========== -->
    <script src="js/jquery/jquery-2.2.4.min.js"></script>
    <script src="js/jquery-ui/jquery-ui.min.js"></script>
    <script src="js/bootstrap/bootstrap.min.js"></script>
    <script src="js/pace/pace.min.js"></script>
    <script src="js/lobipanel/lobipanel.min.js"></script>
    <script src="js/iscroll/iscroll.js"></script>
    <script src="js/main.js"></script>

    <!-- ========== Toggle Password Script ========== -->
    <script>
        function togglePassword() {
            const passwordInput = document.getElementById("password");
            const eyeIcon = document.getElementById("toggleEye");

            if (passwordInput.type === "password") {
                passwordInput.type = "text";
                eyeIcon.classList.remove("fa-eye");
                eyeIcon.classList.add("fa-eye-slash");
            } else {
                passwordInput.type = "password";
                eyeIcon.classList.remove("fa-eye-slash");
                eyeIcon.classList.add("fa-eye");
            }
        }
    </script>
</body>
</html>
