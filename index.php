<?php
    session_start();
?>
<!DOCTYPE html>
<html class="no-js" lang="">
  <head>
    <meta charset="utf-8" />
    <meta http-equiv="x-ua-compatible" content="ie=edge" />
    <title>Jastip</title>
    <meta name="description" content="" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <link rel="stylesheet" href="assets/css/bootstrap-5.0.0-alpha-2.min.css" />
    <link rel="stylesheet" href="assets/css/LineIcons.2.0.css"/>
    <link rel="stylesheet" href="assets/css/animate.css"/>
    <link rel="stylesheet" href="assets/css/lindy-uikit.css"/>
  </head>
  <body>
    <div class="preloader">
      <div class="loader">
        <div class="spinner">
          <div class="spinner-container">
            <div class="spinner-rotator">
              <div class="spinner-left">
                <div class="spinner-circle"></div>
              </div>
              <div class="spinner-right">
                <div class="spinner-circle"></div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>

    <section id="home" class="hero-section-wrapper-2">

      <header class="header header-2">
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">

        <div class="navbar-area">
          <div class="container">
            <div class="row align-items-center">
              <div class="col-lg-12">
                <nav class="navbar navbar-expand-lg">
                  <H3 style="  color: #2F80ED;">JASTIPIN</H3>
                  <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarSupportedContent2" aria-controls="navbarSupportedContent2" aria-expanded="false" aria-label="Toggle navigation">
                    <span class="toggler-icon"></span>
                    <span class="toggler-icon"></span>
                    <span class="toggler-icon"></span>
                  </button>

                  <div class="collapse navbar-collapse sub-menu-bar" id="navbarSupportedContent2">
                    <ul id="nav2" class="navbar-nav ml-auto">
                      <li class="nav-item">
                        <a class="page-scroll active" href="index.php">Trip</a>
                      </li>
                      <li class="nav-item">
                        <a class="page-scroll" href="history.php">History</a>
                      </li>
                      <?php if (isset($_SESSION['loginuser'])) {
                          ?>
                          <li class="nav-item">
                            <a class="page-scroll" href="profile.php">Profile (<?php echo $_SESSION['loginuser']['name']; ?>)</a>
                          </li>
                          <li class="nav-item">
                            <a class="page-scroll" href="logout.php">Logout</a>
                          </li>
                      <?php } else {?>
                          <li class="nav-item">
                            <a class="page-scroll" href="login.php">Login Here</a>
                          </li>
                          
                      <?php }?>
                    </ul>
                </div>
                </nav>
              </div>
            </div>
          </div>
        </div>
      </header>

    <?php
        include 'koneksi.php';

        $sql = "SELECT id, destination, img, departure_date, return_date, status
                FROM perjalanan
                ORDER BY created_at DESC";
        $result = $conn->query($sql);
    ?>

        <section id="trip" class="pt-100 pb-100">
            <div class="container">

                <?php if (isset($_SESSION['loginuser'])) { ?>
                  <div class="d-flex justify-content-between align-items-center mb-4">
                      <h3 class="mb-0">Rekomendasi Jastip</h3>
                      <a href="newtrip.php" class="button radius-10">New Trip</a>
                  </div>
                <?php } ?>

                <div class="row g-4">
                    <?php if ($result && $result->num_rows > 0): ?>
                        <?php while ($row = $result->fetch_assoc()): ?>
                            <div class="col-lg-3 col-md-6">
                                <div class="card shadow-sm border-0 h-100">
                                    <img src="<?php echo htmlspecialchars($row['img']); ?>"
                                        class="card-img-top"
                                        style="height:200px; object-fit:cover;">
                                    <div class="card-body text-center">
                                        <h5 class="card-title mb-2">
                                            <?php echo htmlspecialchars($row['destination']); ?>
                                        </h5>

                                        <p class="mb-1 small">
                                            <?php echo date('d M Y', strtotime($row['departure_date'])); ?>
                                            –
                                            <?php echo date('d M Y', strtotime($row['return_date'])); ?>
                                        </p>

                                        <p class="mb-2 small">
                                            Status:
                                            <span class="badge bg-success">
                                                <?php echo htmlspecialchars($row['status']); ?>
                                            </span>
                                        </p>

                                        <?php if (isset($_SESSION['loginuser'])) { ?>
                                          <a href="detail.php?id=<?php echo urlencode($row['id']); ?>"
                                            class="button button-sm radius-10 w-100 mt-2">
                                              Detail
                                          </a>
                                        <?php } ?>
                                    </div>
                                </div>
                            </div>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <div class="col-12">
                            <p class="text-center mb-0">Belum ada perjalanan yang tersedia.</p>
                        </div>
                    <?php endif; ?>
                </div>

            </div>
        </section>


    <a href="#" class="scroll-top"> <i class="lni lni-chevron-up"></i> </a>
    <script src="assets/js/bootstrap.5.0.0.alpha-2-min.js"></script>
    <script src="assets/js/count-up.min.js"></script>
    <script src="assets/js/wow.min.js"></script>
    <script src="assets/js/main.js"></script>
  </body>
</html>
