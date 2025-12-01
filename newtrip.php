
<?php
session_start();

include "koneksi.php";

if (isset($_POST['buttontrip'])) {

    $paramuserid        = isset($_SESSION['loginuser']) ? $_SESSION['loginuser']['id'] : 1;
    $paramdestination   = $_POST['destination'];
    $paramdeparture     = $_POST['departure_date'];
    $paramreturn        = $_POST['return_date'];
    $paramstatus        = $_POST['status'];

    $targetdir          = "assets/trips/";
    $targetfile         = $targetdir . basename($_FILES['img']['name']);
    move_uploaded_file($_FILES['img']['tmp_name'], $targetfile);

    $stmt = $conn->prepare("INSERT INTO perjalanan VALUES (0, ?, ?, ?, ?, ?, ?, NOW(), NOW())");
    $stmt->bind_param("isssss", $paramuserid, $paramdestination, $targetfile, $paramdeparture, $paramreturn, $paramstatus);
    $stmt->execute();
}
?>




<!DOCTYPE html>
<html class="no-js" lang="">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>New Trip</title>

    <link rel="stylesheet" href="assets/css/bootstrap-5.0.0-alpha-2.min.css" />
    <link rel="stylesheet" href="assets/css/LineIcons.2.0.css" />
    <link rel="stylesheet" href="assets/css/animate.css" />
    <link rel="stylesheet" href="assets/css/lindy-uikit.css" />

    <style>
        .trip-wrapper {
            background: #fff;
            border-radius: 16px;
            padding: 40px 35px;
            box-shadow: 0 0 30px rgba(0,0,0,0.06);
        }
        .page-title {
            font-weight: 700;
            font-size: 28px;
            text-align: center;
            margin-bottom: 30px;
            color: #22223b;
        }
        label {
            font-weight: 500;
        }
    </style>
</head>

<body>

<header class="header header-2">
    <div class="navbar-area">
      <div class="container">
        <div class="row align-items-center">
          <div class="col-lg-12">
            <nav class="navbar navbar-expand-lg">
              <h3 style="color: #2F80ED;">JASTIPIN</h3>

              <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarSupportedContent2">
                <span class="toggler-icon"></span>
                <span class="toggler-icon"></span>
                <span class="toggler-icon"></span>
              </button>

              <div class="collapse navbar-collapse sub-menu-bar" id="navbarSupportedContent2">
                <ul id="nav2" class="navbar-nav ml-auto">
                  <li class="nav-item">
                    <a class="page-scroll" href="trip.php">Trip</a>
                  </li>
                  <li class="nav-item">
                    <a class="page-scroll" href="profile.php">Profile</a>
                  </li>
                </ul>
              </div>
            </nav>
          </div>
        </div>
      </div>
    </div>
</header>

<section class="pt-100 pb-100">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-7">
                <div class="trip-wrapper">
                    <div class="page-title">Create New Trip</div>

                    <form action="" method="POST" enctype="multipart/form-data">

                        <div class="mb-3">
                            <label>Destination</label>
                            <input type="text" class="form-control" name="destination" placeholder="Contoh: Singapore" required>
                        </div>

                        <div class="mb-3">
                            <label>Upload Image</label>
                            <input type="file" class="form-control" name="img">
                        </div>

                        <div class="mb-3">
                            <label>Departure Date</label>
                            <input type="date" class="form-control" name="departure_date" required>
                        </div>

                        <div class="mb-3">
                            <label>Return Date</label>
                            <input type="date" class="form-control" name="return_date" required>
                        </div>

                        <div class="mb-3">
                            <label>Status</label>
                            <select name="status" class="form-control">
                                <option value="Open">Open</option>
                                <option value="Closed">Closed</option>
                            </select>
                        </div>

                        <button href="trip.php" type="submit" name="buttontrip" class="button radius-10 w-100 mt-3">Create Trip</button>

                    </form>
                </div>

            </div>
        </div>
    </div>
</section>

<script src="assets/js/bootstrap.5.0.0.alpha-2-min.js"></script>
<script src="assets/js/main.js"></script>

</body>
</html>
