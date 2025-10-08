<?php
error_reporting(0);
include('includes/config.php'); 
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
    <meta name="description" content="" />
    <meta name="author" content="" />
    <title>Government School Cloud</title>
    <link rel="icon" type="image/x-icon" href="assets/favicon.ico" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet" />
    <link href="css/styles.css" rel="stylesheet" />
</head>
<body style="background: linear-gradient(to right, #e8b3f0ff, #e1f0b3ff, #ffffff);">
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container">
            <a class="navbar-brand" href="index.php">Government School Cloud</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent"
                aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span></button>
            <div class="collapse navbar-collapse" id="navbarSupportedContent">
                <ul class="navbar-nav ms-auto mb-2 mb-lg-0">
                    <li class="nav-item"><a class="nav-link active" href="find-result.php">Students</a></li>
                    <li class="nav-item"><a class="nav-link active" href="admin-login.php">Faculty</a></li>
                </ul>
            </div>
        </div>
    </nav>
 <header class="py-5 bg-image-full" style="background-image: url('backgroud.jpg')">
     <div class="container text-center" style="color:rgb(5, 5, 5)">
       <h1 class="display-4 fw-bold" style="background-color: rgba(182, 212, 225, 0.6);">
  Government Higher Primary School Puttur
</h1>

    </div>
</header>
    <section class="py-5">
        <div class="container my-5">
            <div class="row justify-content-center">
                <div class="col-lg-6">
                    <h1>Notice Board</h1>
                    <hr color="#000" />
                    <marquee direction="right" onmouseover="this.stop();" onmouseout="this.start();" height="90px">
                        <ul>
                            <?php 
                            $sql = "SELECT * from tblnotice";
                            $query = $dbh->prepare($sql);
                            $query->execute();
                            $results = $query->fetchAll(PDO::FETCH_OBJ);
                            if ($query->rowCount() > 0) {
                                foreach ($results as $result) { ?>                      
                                    <li>
                                        <a href="notice-details.php?nid=<?php echo htmlentities($result->id);?>" target="_blank" style="text-decoration:none">
                                            <?php echo htmlentities($result->noticeTitle); ?>
                                        </a>
                                    </li>
                            <?php } } ?>
                        </ul>
                    </marquee>
                </div>
            </div>
        </div>
    </section>
    <section class="py-5 bg-light">
        <div class="container text-center">
            <h2 class="mb-4">About the Developers</h2>
            <div class="row justify-content-center">
                <div class="col-md-4 mb-4">
                    <img src="images/2.jpg" alt="Developer 1" class="rounded-circle shadow" width="150" height="150">
                    <h5 class="mt-3">Chaithrika</h5>
                
                </div>
                <div class="col-md-4 mb-4">
                    <img src="images/1.JPG" alt="Developer 2" class="rounded-circle shadow" width="150" height="150">
                    <h5 class="mt-3">Raksha</h5>
                    
                </div>
            </div>
        </div>
    </section>
<footer class="py-4 bg-dark">
    <div class="container text-center">
        <p class="m-0 text-white">
            &copy; <?php echo date("Y"); ?> Raksha and Chaithrika. All Rights Reserved.
        </p>
    </div>
</footer>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="js/scripts.js"></script>
</body>
</html>
