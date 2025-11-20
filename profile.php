<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>My Profile</title>

    <link rel="stylesheet" href="assets/css/bootstrap-5.0.0-alpha-2.min.css" />
    <link rel="stylesheet" href="assets/css/LineIcons.2.0.css" />
    <link rel="stylesheet" href="assets/css/animate.css" />
    <link rel="stylesheet" href="assets/css/lindy-uikit.css" />

    <style>
        .profile-wrapper {
            background: #fff;
            border-radius: 16px;
            padding: 40px 35px;
            box-shadow: 0 0 30px rgba(0,0,0,0.06);
        }
        .profile-title {
            font-weight: 700;
            font-size: 30px;
            text-align: center;
            margin-bottom: 30px;
            color: #22223b;
        }
        .section-subtitle {
            font-weight: 600;
            margin-bottom: 15px;
            font-size: 16px;
        }
        .info-label {
            font-weight: 600;
            margin-bottom: 4px;
        }
        .info-value {
            color: #6c6c6c;
            margin-bottom: 15px;
        }
        @media (max-width: 991.98px) {
            .profile-wrapper {
                padding: 30px 20px;
            }
            .profile-title {
                font-size: 24px;
            }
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
                  <H3 style="  color: #2F80ED;">JASTIPIN</H3>
                  <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarSupportedContent2" aria-controls="navbarSupportedContent2" aria-expanded="false" aria-label="Toggle navigation">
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
                        <a class="page-scroll active" href="profile.php">Profile</a>
                      </li>
                      <li class="nav-item">
                        <a class="page-scroll" href="#">Logout</a>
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
                <div class="profile-wrapper">
                    <div class="profile-title">My Profile</div>

                    <div class="row g-4">

                        <!-- LEFT SIDE – TEXT ONLY -->
                        <div class="col-lg-6">
                            <div class="section-subtitle">Data Saat Ini</div>

                            <div>
                                <div class="info-label">Username</div>
                                <div class="info-value">—</div>
                            </div>

                            <div>
                                <div class="info-label">Nama Lengkap</div>
                                <div class="info-value">—</div>
                            </div>

                            <div>
                                <div class="info-label">Email</div>
                                <div class="info-value">—</div>
                            </div>

                            <div>
                                <div class="info-label">No. Telepon</div>
                                <div class="info-value">—</div>
                            </div>

                            <div>
                                <div class="info-label">Alamat</div>
                                <div class="info-value">—</div>
                            </div>

                            <div>
                                <div class="info-label">Kota</div>
                                <div class="info-value">—</div>
                            </div>
                        </div>

                        <!-- RIGHT SIDE – EDIT FORM -->
                        <div class="col-lg-6">
                            <div class="section-subtitle">Ubah Profil</div>

                            <form>
                                <div class="mb-3">
                                    <label>Nama Lengkap</label>
                                    <input type="text" class="form-control" placeholder="Nama lengkap baru">
                                </div>

                                <div class="mb-3">
                                    <label>Email</label>
                                    <input type="email" class="form-control" placeholder="Email baru">
                                </div>

                                <div class="mb-3">
                                    <label>No. Telepon</label>
                                    <input type="text" class="form-control" placeholder="Telepon baru">
                                </div>

                                <div class="mb-3">
                                    <label>Alamat</label>
                                    <textarea class="form-control" rows="2" placeholder="Alamat baru"></textarea>
                                </div>

                                <div class="mb-3">
                                    <label>Kota</label>
                                    <input type="text" class="form-control" placeholder="Kota baru">
                                </div>

                                <button class="button radius-10 w-100 mt-2">Simpan Perubahan</button>
                            </form>

                            <hr class="my-4">

                            <div class="section-subtitle">Ubah Password</div>

                            <form>
                                <div class="mb-3">
                                    <label>Password Lama</label>
                                    <input type="password" class="form-control" placeholder="Password lama">
                                </div>

                                <div class="mb-3">
                                    <label>Password Baru</label>
                                    <input type="password" class="form-control" placeholder="Password baru">
                                </div>

                                <div class="mb-3">
                                    <label>Konfirmasi Password Baru</label>
                                    <input type="password" class="form-control" placeholder="Ulangi password baru">
                                </div>

                                <button class="button radius-10 w-100">Update Password</button>
                            </form>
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
