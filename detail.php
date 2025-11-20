<!DOCTYPE html>
<html class="no-js" lang="">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Detail Trip</title>

    <link rel="stylesheet" href="assets/css/bootstrap-5.0.0-alpha-2.min.css" />
    <link rel="stylesheet" href="assets/css/LineIcons.2.0.css" />
    <link rel="stylesheet" href="assets/css/animate.css" />
    <link rel="stylesheet" href="assets/css/lindy-uikit.css" />

    <style>
        .detail-wrapper {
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
        .section-subtitle {
            font-weight: 600;
            margin-bottom: 15px;
            font-size: 17px;
        }
        .info-label {
            font-weight: 600;
            margin-bottom: 4px;
        }
        .info-value {
            color: #6c6c6c;
            margin-bottom: 15px;
        }
        .produk-box {
            background: #f8f9fc;
            padding: 20px;
            border-radius: 12px;
            min-height: 250px;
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
            <div class="col-lg-10">

                <div class="detail-wrapper">
                    <div class="page-title">Detail Perjalanan</div>

                    <div class="row g-5">

                        <div class="col-lg-6">
                            <div class="section-subtitle">Informasi Perjalanan</div>

                            <div>
                                <div class="info-label">Perjalanan ke</div>
                                <div class="info-value">—</div>
                            </div>

                            <div>
                                <div class="info-label">Tanggal Berangkat</div>
                                <div class="info-value">—</div>
                            </div>

                            <div>
                                <div class="info-label">Tanggal Pulang</div>
                                <div class="info-value">—</div>
                            </div>

                            <div>
                                <div class="info-label">Status</div>
                                <div class="info-value">—</div>
                            </div>
                        </div>

                        <div class="col-lg-6">
                            <div class="section-subtitle">List Produk Jastip</div>

                            <div class="produk-box mb-4">
                            </div>

                            <a href="pembayaran.php" class="button button-sm radius-10 w-100 mt-2">
                                Pembayaran
                            </a>
                        </div>

                    </div> 

                </div>

            </div>
        </div>
    </div>
</section>

<script src="assets/js/bootstrap.5.0.0.alpha-2-min.js"></script>
<script src="assets/js/main.js"></script>

</body>
</html>
