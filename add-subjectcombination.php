<?php
session_start();
error_reporting(0);
include('includes/config.php');

if(strlen($_SESSION['alogin'])=="") {   
    header("Location: index.php"); 
    exit;
} else {
    $msg = "";
    $error = "";

    if(isset($_POST['submit'])) {
        $class = trim($_POST['class']);
        $subject = trim($_POST['subject']);
        $status = 1;

        // Server-side validation
        if(empty($class) || empty($subject)) {
            $error = "All fields are required.";
        } else {
            // Check for duplicate combination
            $checksql = "SELECT id FROM tblsubjectcombination WHERE ClassId = :class AND SubjectId = :subject";
            $checkquery = $dbh->prepare($checksql);
            $checkquery->bindParam(':class', $class, PDO::PARAM_STR);
            $checkquery->bindParam(':subject', $subject, PDO::PARAM_STR);
            $checkquery->execute();

            if($checkquery->rowCount() > 0) {
                $error = "This subject is already assigned to the selected class.";
            } else {
                // Insert combination
                $sql = "INSERT INTO tblsubjectcombination(ClassId, SubjectId, status) VALUES(:class, :subject, :status)";
                $query = $dbh->prepare($sql);
                $query->bindParam(':class', $class, PDO::PARAM_STR);
                $query->bindParam(':subject', $subject, PDO::PARAM_STR);
                $query->bindParam(':status', $status, PDO::PARAM_STR);
                $query->execute();
                $lastInsertId = $dbh->lastInsertId();

                if($lastInsertId) {
                    $msg = "Combination added successfully";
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
    <title>SMS Admin Subject Combination</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="css/bootstrap.min.css" media="screen">
    <link rel="stylesheet" href="css/font-awesome.min.css" media="screen">
    <link rel="stylesheet" href="css/animate-css/animate.min.css" media="screen">
    <link rel="stylesheet" href="css/lobipanel/lobipanel.min.css" media="screen">
    <link rel="stylesheet" href="css/prism/prism.css" media="screen">
    <link rel="stylesheet" href="css/select2/select2.min.css">
    <link rel="stylesheet" href="css/main.css" media="screen">
    <script src="js/modernizr/modernizr.min.js"></script>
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
                                <h2 class="title">Add Subject Combination</h2>
                            </div>
                        </div>
                        <div class="row breadcrumb-div">
                            <div class="col-md-6">
                                <ul class="breadcrumb">
                                    <li><a href="dashboard.php"><i class="fa fa-home"></i> Home</a></li>
                                    <li>Subjects</li>
                                    <li class="active">Add Subject Combination</li>
                                </ul>
                            </div>
                        </div>
                    </div>

                    <div class="container-fluid">
                        <div class="row">
                            <div class="col-md-12">
                                <div class="panel">
                                    <div class="panel-heading">
                                        <div class="panel-title">
                                            <h5>Add Subject Combination</h5>
                                        </div>
                                    </div>
                                    <div class="panel-body">
                                        <?php if($msg){ ?>
                                            <div class="alert alert-success left-icon-alert" role="alert">
                                                <strong>Well done!</strong> <?php echo htmlentities($msg); ?>
                                            </div>
                                        <?php } elseif($error){ ?>
                                            <div class="alert alert-danger left-icon-alert" role="alert">
                                                <strong>Oh snap!</strong> <?php echo htmlentities($error); ?>
                                            </div>
                                        <?php } ?>

                                        <form class="form-horizontal" method="post" name="subjectForm" onsubmit="return validateForm();">
                                            <div class="form-group">
                                                <label for="class" class="col-sm-2 control-label">Class</label>
                                                <div class="col-sm-10">
                                                    <select name="class" class="form-control" id="class" required>
                                                        <option value="">Select Class</option>
                                                        <?php 
                                                        $sql = "SELECT * from tblclasses";
                                                        $query = $dbh->prepare($sql);
                                                        $query->execute();
                                                        $results = $query->fetchAll(PDO::FETCH_OBJ);
                                                        if($query->rowCount() > 0) {
                                                            foreach($results as $result) { ?>
                                                                <option value="<?php echo htmlentities($result->id); ?>">
                                                                    <?php echo htmlentities($result->ClassName); ?> - Section <?php echo htmlentities($result->Section); ?>
                                                                </option>
                                                        <?php } } ?>
                                                    </select>
                                                </div>
                                            </div>

                                            <div class="form-group">
                                                <label for="subject" class="col-sm-2 control-label">Subject</label>
                                                <div class="col-sm-10">
                                                    <select name="subject" class="form-control" id="subject" required>
                                                        <option value="">Select Subject</option>
                                                        <?php 
                                                        $sql = "SELECT * from tblsubjects";
                                                        $query = $dbh->prepare($sql);
                                                        $query->execute();
                                                        $results = $query->fetchAll(PDO::FETCH_OBJ);
                                                        if($query->rowCount() > 0) {
                                                            foreach($results as $result) { ?>
                                                                <option value="<?php echo htmlentities($result->id); ?>">
                                                                    <?php echo htmlentities($result->SubjectName); ?>
                                                                </option>
                                                        <?php } } ?>
                                                    </select>
                                                </div>
                                            </div>

                                            <div class="form-group">
                                                <div class="col-sm-offset-2 col-sm-10">
                                                    <button type="submit" name="submit" class="btn btn-primary">Add</button>
                                                </div>
                                            </div>
                                        </form>
                                    </div> <!-- panel-body -->
                                </div>
                            </div>
                        </div>
                    </div>
                </div> <!-- main-page -->
            </div> <!-- content-container -->
        </div> <!-- content-wrapper -->
    </div> <!-- main-wrapper -->

    <!-- JS Scripts -->
    <script src="js/jquery/jquery-2.2.4.min.js"></script>
    <script src="js/bootstrap/bootstrap.min.js"></script>
    <script src="js/pace/pace.min.js"></script>
    <script src="js/lobipanel/lobipanel.min.js"></script>
    <script src="js/iscroll/iscroll.js"></script>
    <script src="js/prism/prism.js"></script>
    <script src="js/select2/select2.min.js"></script>
    <script src="js/main.js"></script>

    <!-- Client-side Validation -->
    <script>
        function validateForm() {
            const classId = document.forms["subjectForm"]["class"].value;
            const subjectId = document.forms["subjectForm"]["subject"].value;

            if (classId === "" || subjectId === "") {
                alert("Please select both class and subject.");
                return false;
            }

            return true;
        }
    </script>
</body>
</html>
<?php } ?>
