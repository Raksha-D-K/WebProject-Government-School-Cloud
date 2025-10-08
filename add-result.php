<?php
session_start();
error_reporting(0);
include('includes/config.php');

if (strlen($_SESSION['alogin']) == 0) {
    header("Location: index.php");
    exit();
}

if (isset($_POST['submit'])) {
    $marks = $_POST['marks'];
    $class = $_POST['class'];
    $studentid = $_POST['studentid'];

    $stmt = $dbh->prepare("SELECT tblsubjects.id FROM tblsubjectcombination 
                           JOIN tblsubjects ON tblsubjects.id = tblsubjectcombination.SubjectId 
                           WHERE tblsubjectcombination.ClassId = :cid ORDER BY tblsubjects.SubjectName");
    $stmt->execute([':cid' => $class]);

    $subjectIds = [];
    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        $subjectIds[] = $row['id'];
    }

    $hasError = false;
    $errors = [];

    for ($i = 0; $i < count($marks); $i++) {
        $mar = trim($marks[$i]);
        $sid = $subjectIds[$i];

        // Validate marks range
        if (!is_numeric($mar) || $mar < 0 || $mar > 100) {
            $hasError = true;
            $errors[] = "Marks for subject ID $sid must be between 0 and 100.";
            continue;
        }

        // Check for existing entry
        $checkSql = "SELECT id FROM tblresult WHERE StudentId = :studentid AND ClassId = :class AND SubjectId = :sid";
        $checkQuery = $dbh->prepare($checkSql);
        $checkQuery->execute([
            ':studentid' => $studentid,
            ':class' => $class,
            ':sid' => $sid
        ]);

        if ($checkQuery->rowCount() > 0) {
            $hasError = true;
            $errors[] = "Result for subject ID $sid already declared.";
            continue;
        }

        // Insert new result
        $insertSql = "INSERT INTO tblresult (StudentId, ClassId, SubjectId, marks) 
                      VALUES (:studentid, :class, :sid, :marks)";
        $query = $dbh->prepare($insertSql);
        $query->bindParam(':studentid', $studentid, PDO::PARAM_STR);
        $query->bindParam(':class', $class, PDO::PARAM_STR);
        $query->bindParam(':sid', $sid, PDO::PARAM_STR);
        $query->bindParam(':marks', $mar, PDO::PARAM_STR);
        $query->execute();
    }

    if ($hasError) {
        $error = implode("<br>", $errors);
    } else {
        $msg = "Result info added successfully.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Declare Result</title>
    <link rel="stylesheet" href="css/bootstrap.min.css">
    <link rel="stylesheet" href="css/font-awesome.min.css">
    <link rel="stylesheet" href="css/main.css">
    <script src="js/jquery/jquery-2.2.4.min.js"></script>
    <script>
        function getStudent(val) {
            $.ajax({
                type: "POST",
                url: "get_student.php",
                data: 'classid=' + val,
                success: function(data) {
                    $("#studentid").html(data);
                }
            });

            $.ajax({
                type: "POST",
                url: "get_student.php",
                data: 'classid1=' + val,
                success: function(data) {
                    $("#subject").html(data);
                }
            });
        }

        function getresult() {
            var clid = $(".clid").val();
            var val = $(".stid").val();
            var abh = clid + '$' + val;
            $.ajax({
                type: "POST",
                url: "get_student.php",
                data: 'studclass=' + abh,
                success: function(data) {
                    $("#reslt").html(data);
                }
            });
        }
    </script>
</head>
<body>
<div class="container">
    <h2 class="mt-4">Declare Result</h2>
    <?php if ($msg): ?>
        <div class="alert alert-success"><?php echo htmlentities($msg); ?></div>
    <?php elseif ($error): ?>
        <div class="alert alert-danger"><?php echo $error; ?></div>
    <?php endif; ?>

    <form method="post">
        <div class="form-group">
            <label>Class</label>
            <select name="class" class="form-control clid" onChange="getStudent(this.value);" required>
                <option value="">Select Class</option>
                <?php
                $sql = "SELECT * FROM tblclasses";
                $query = $dbh->prepare($sql);
                $query->execute();
                $results = $query->fetchAll(PDO::FETCH_OBJ);
                foreach ($results as $result) {
                    echo '<option value="' . $result->id . '">' . htmlentities($result->ClassName) . ' Section-' . htmlentities($result->Section) . '</option>';
                }
                ?>
            </select>
        </div>

        <div class="form-group">
            <label>Student Name</label>
            <select name="studentid" class="form-control stid" id="studentid" required onChange="getresult();">
            </select>
        </div>

        <div class="form-group">
            <label>Result Status</label>
            <div id="reslt"></div>
        </div>

        <div class="form-group">
            <label>Subjects</label>
            <div id="subject"></div>
        </div>

        <button type="submit" name="submit" class="btn btn-primary">Declare Result</button>
        <br/>
        <a href="dashboard.php">Home</a>
    </form>
</div>
</body>
</html>
