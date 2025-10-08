<?php
session_start();
error_reporting(0);
include('includes/config.php');

if(strlen($_SESSION['alogin']) == 0) {   
    header("Location: index.php"); 
    exit;
}

$msg = "";
$error = "";

if(isset($_POST['submit'])) {
    // Sanitize inputs
    $classname = trim($_POST['classname']);
    $classnamenumeric = trim($_POST['classnamenumeric']);
    $section = trim($_POST['section']);

    // Server-side validation
    if(empty($classname) || empty($classnamenumeric) || empty($section)) {
        $error = "All fields are required.";
    } elseif(!preg_match("/^[A-Za-z ]+$/", $classname)) {
        $error = "Class name should only contain letters and spaces.";
    } elseif(!preg_match("/^[0-9]+$/", $classnamenumeric)) {
        $error = "Class name numeric should be digits only.";
    } elseif(!preg_match("/^[A-Za-z]$/", $section)) {
        $error = "Section should be a single letter like A, B, or C.";
    } else {
        // Check for duplicate class
        $checksql = "SELECT id FROM tblclasses WHERE ClassName = :classname AND ClassNameNumeric = :classnamenumeric AND Section = :section";
        $checkquery = $dbh->prepare($checksql);
        $checkquery->bindParam(':classname', $classname, PDO::PARAM_STR);
        $checkquery->bindParam(':classnamenumeric', $classnamenumeric, PDO::PARAM_STR);
        $checkquery->bindParam(':section', $section, PDO::PARAM_STR);
        $checkquery->execute();

        if($checkquery->rowCount() > 0) {
            $error = "This class with section already exists!";
        } else {
            // Insert new class
            $sql = "INSERT INTO tblclasses(ClassName, ClassNameNumeric, Section) 
                    VALUES(:classname, :classnamenumeric, :section)";
            $query = $dbh->prepare($sql);
            $query->bindParam(':classname', $classname, PDO::PARAM_STR);
            $query->bindParam(':classnamenumeric', $classnamenumeric, PDO::PARAM_STR);
            $query->bindParam(':section', $section, PDO::PARAM_STR);
            $query->execute();
            $lastInsertId = $dbh->lastInsertId();

            if($lastInsertId) {
                $msg = "Class created successfully!";
            } else {
                $error = "Something went wrong. Please try again.";
            }
        }
    }
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>SMS Admin Create Class</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="css/bootstrap.css" media="screen">
    <link rel="stylesheet" href="css/font-awesome.min.css" media="screen">
    <link rel="stylesheet" href="css/animate-css/animate.min.css" media="screen">
    <link rel="stylesheet" href="css/lobipanel/lobipanel.min.css" media="screen">
    <link rel="stylesheet" href="css/prism/prism.css" media="screen">
    <link rel="stylesheet" href="css/main.css" media="screen">
    <script src="js/modernizr/modernizr.min.js"></script>
    <style>
        .errorWrap {
            padding: 10px;
            margin: 0 0 20px 0;
            background: #fff;
            border-left: 4px solid #dd3d36;
            box-shadow: 0 1px 1px 0 rgba(0,0,0,.1);
        }
        .succWrap {
            padding: 10px;
            margin: 0 0 20px 0;
            background: #fff;
            border-left: 4px solid #5cb85c;
            box-shadow: 0 1px 1px 0 rgba(0,0,0,.1);
        }
    </style>
</head>
<body class="top-navbar-fixed">
    <div class="main-wrapper">
        <?php include('includes/topbar.php'); ?>   
        <div class="content-wrapper">
            <div class="content-container">
                <?php include('includes/leftbar.php'); ?>                   

                <div class="main-page">
                    <div class="container-fluid">
                        <div class="row page-title-div">
                            <div class="col-md-6">
                                <h2 class="title">Create Student Class</h2>
                            </div>
                        </div>

                        <div class="row breadcrumb-div">
                            <div class="col-md-6">
                                <ul class="breadcrumb">
                                    <li><a href="dashboard.php"><i class="fa fa-home"></i> Home</a></li>
                                    <li><a href="#">Classes</a></li>
                                    <li class="active">Create Class</li>
                                </ul>
                            </div>
                        </div>
                    </div>

                    <section class="section">
                        <div class="container-fluid">
                            <div class="row">
                                <div class="col-md-8 col-md-offset-2">
                                    <div class="panel">
                                        <div class="panel-heading">
                                            <div class="panel-title">
                                                <h5>Create Student Class</h5>
                                            </div>
                                        </div>

                                        <?php if($msg){ ?>
                                            <div class="succWrap"><strong>Well done!</strong> <?php echo htmlentities($msg); ?></div>
                                        <?php } else if($error){ ?>
                                            <div class="errorWrap"><strong>Oh snap!</strong> <?php echo htmlentities($error); ?></div>
                                        <?php } ?>

                                        <div class="panel-body">
                                            <form method="post" name="createClassForm" onsubmit="return validateForm();">
                                                <div class="form-group has-success">
                                                    <label for="classname" class="control-label">Class Name</label>
                                                    <input type="text" name="classname" class="form-control" required>
                                                    <span class="help-block">Eg- Third, Fourth, Sixth etc</span>
                                                </div>
                                                <div class="form-group has-success">
                                                    <label for="classnamenumeric" class="control-label">Class Name in Numeric</label>
                                                    <input type="number" name="classnamenumeric" class="form-control" required>
                                                    <span class="help-block">Eg- 1,2,4,5 etc</span>
                                                </div>
                                                <div class="form-group has-success">
                                                    <label for="section" class="control-label">Section</label>
                                                    <input type="text" name="section" class="form-control" required>
                                                    <span class="help-block">Eg- A,B,C etc</span>
                                                </div>
                                                <div class="form-group has-success">
                                                    <button type="submit" name="submit" class="btn btn-success btn-labeled">Submit <span class="btn-label btn-label-right"><i class="fa fa-check"></i></span></button>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </section>

                </div>
            </div>
        </div>
    </div>

    <!-- JavaScript Files -->
    <script src="js/jquery/jquery-2.2.4.min.js"></script>
    <script src="js/jquery-ui/jquery-ui.min.js"></script>
    <script src="js/bootstrap/bootstrap.min.js"></script>
    <script src="js/pace/pace.min.js"></script>
    <script src="js/lobipanel/lobipanel.min.js"></script>
    <script src="js/iscroll/iscroll.js"></script>
    <script src="js/prism/prism.js"></script>
    <script src="js/main.js"></script>

    <!-- Client-side validation -->
    <script>
        function validateForm() {
            const classname = document.forms["createClassForm"]["classname"].value.trim();
            const classnamenumeric = document.forms["createClassForm"]["classnamenumeric"].value.trim();
            const section = document.forms["createClassForm"]["section"].value.trim();

            if (classname === "" || classnamenumeric === "" || section === "") {
                alert("All fields are required.");
                return false;
            }

            if (!/^[A-Za-z ]+$/.test(classname)) {
                alert("Class name should only contain letters and spaces.");
                return false;
            }

            if (!/^[0-9]+$/.test(classnamenumeric)) {
                alert("Class name numeric should be numbers only.");
                return false;
            }

            if (!/^[A-Za-z]$/.test(section)) {
                alert("Section should be a single letter like A, B, or C.");
                return false;
            }

            return true;
        }
    </script>
</body>
</html>
