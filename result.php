<?php
session_start();
error_reporting(0);
include('includes/config.php');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
	<meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Result Management System</title>
    <link rel="stylesheet" href="css/bootstrap.min.css" media="screen" >
    <link rel="stylesheet" href="css/font-awesome.min.css" media="screen" >
    <link rel="stylesheet" href="css/animate-css/animate.min.css" media="screen" >
    <link rel="stylesheet" href="css/lobipanel/lobipanel.min.css" media="screen" >
    <link rel="stylesheet" href="css/prism/prism.css" media="screen" >
    <link rel="stylesheet" href="css/main.css" media="screen" >
    <script src="js/modernizr/modernizr.min.js"></script>
</head>
<body>
<div class="main-wrapper">
    <div class="content-wrapper">
        <div class="content-container">
            <div class="main-page">
                <div class="container-fluid">
                    <div class="row page-title-div">
                        <div class="col-md-12 text-center"></div>
                    </div>
                </div>

                <section class="section" id="exampl">
                    <div class="container-fluid">
                        <div class="row">
                            <div class="col-md-8 col-md-offset-2">
                                <div class="panel">
                                    <div class="panel-heading">
                                        <div class="panel-title">
                                            <h3 align="center" class="text-primary">Annual Examination Results</h3>
                                            <hr />
<?php
$rollid = $_POST['rollid'];
$classid = $_POST['class'];
$_SESSION['rollid'] = $rollid;
$_SESSION['classid'] = $classid;

$qery = "SELECT s.StudentName, s.RollId, s.RegDate, s.StudentId, s.Status, c.ClassName, c.Section 
         FROM tblstudents s 
         JOIN tblclasses c ON c.id = s.ClassId 
         WHERE s.RollId = :rollid AND s.ClassId = :classid";
$stmt = $dbh->prepare($qery);
$stmt->bindParam(':rollid', $rollid, PDO::PARAM_STR);
$stmt->bindParam(':classid', $classid, PDO::PARAM_STR);
$stmt->execute();
$resultss = $stmt->fetchAll(PDO::FETCH_OBJ);

if ($stmt->rowCount() > 0) {
    foreach ($resultss as $row) { ?>
        <p><b>Student Name :</b> <?php echo htmlentities($row->StudentName); ?></p>
        <p><b>Student Roll Id :</b> <?php echo htmlentities($row->RollId); ?></p>
        <p><b>Student Class:</b> <?php echo htmlentities($row->ClassName); ?> (<?php echo htmlentities($row->Section); ?>)</p>
    <?php }

    $studentId = $resultss[0]->StudentId;

    $query = "SELECT r.marks, sub.SubjectName 
              FROM tblresult r 
              JOIN tblsubjects sub ON sub.id = r.SubjectId 
              WHERE r.StudentId = :studentid AND r.ClassId = :classid";
    $query = $dbh->prepare($query);
    $query->bindParam(':studentid', $studentId, PDO::PARAM_INT);
    $query->bindParam(':classid', $classid, PDO::PARAM_INT);
    $query->execute();
    $results = $query->fetchAll(PDO::FETCH_OBJ);

    $cnt = 1;
    $totalMarks = 0;
    $isFail = false;
    $subjectCount = count($results);

    if ($subjectCount > 0) {
?>
    </div>
    <div class="panel-body p-20">
        <table class="table table-hover table-bordered" border="1" width="100%">
            <thead>
                <tr style="text-align: center">
                    <th>#</th>
                    <th>Subject</th>
                    <th>Marks</th>
                </tr>
            </thead>
            <tbody>
<?php
        foreach ($results as $result) {
            $marks = $result->marks;
            $totalMarks += $marks;
            if ($marks < 30) $isFail = true;
?>
            <tr>
                <td align="center"><?php echo htmlentities($cnt); ?></td>
                <td align="center"><?php echo htmlentities($result->SubjectName); ?></td>
                <td align="center"><?php echo htmlentities($marks); ?></td>
            </tr>
<?php
            $cnt++;
        }

        $outOf = $subjectCount * 100;
        $percentage = ($totalMarks * 100) / $outOf;
?>
            <tr>
                <th colspan="2" style="text-align: center">Total Marks</th>
                <td align="center"><b><?php echo htmlentities($totalMarks); ?></b> out of <b><?php echo htmlentities($outOf); ?></b></td>
            </tr>
            <tr>
                <th colspan="2" style="text-align: center">Percentage</th>
                <td align="center"><b><?php echo htmlentities(round($percentage, 2)); ?> %</b></td>
            </tr>
            <tr>
                <th colspan="2" style="text-align: center">Result Status</th>
                <td align="center">
                    <?php if ($isFail): ?>
                        <span class="btn btn-danger btn-sm"><b>FAIL</b></span>
                    <?php else: ?>
                        <span class="btn btn-success btn-sm"><b>PASS</b></span>
                    <?php endif; ?>
                </td>
            </tr>
            <tr>
                <td colspan="3" align="center">
                    <i class="fa fa-print fa-2x" style="cursor:pointer" onclick="CallPrint()"></i>
                </td>
            </tr>
<?php
    } else {
        echo '<div class="alert alert-warning"><strong>Notice!</strong> Your result is not declared yet.</div>';
    }
} else {
    echo '<div class="alert alert-danger"><strong>Oh snap!</strong> Invalid Roll ID or Class.</div>';
}
?>
            </tbody>
        </table>
        <div class="form-group">
            <div class="col-sm-6">
                <a href="index.php">Back to Home</a>
            </div>
        </div>
    </div>
</div>
</div>
</div>
</section>
</div>
</div>
</div>
<script src="js/jquery/jquery-2.2.4.min.js"></script>
<script src="js/bootstrap/bootstrap.min.js"></script>
<script>
function CallPrint() {
    var prtContent = document.getElementById("exampl");
    var WinPrint = window.open('', '', 'width=800,height=900');
    WinPrint.document.write(prtContent.innerHTML);
    WinPrint.document.close();
    WinPrint.focus();
    WinPrint.print();
}
</script>
</body>
</html>
