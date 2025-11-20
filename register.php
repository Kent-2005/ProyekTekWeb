<?php
session_start();
include "koneksi.php";

$pesan = "";

if (isset($_POST['buttonregister'])) {
    $paramusername = $_POST['username'];
    $paramname     = $_POST['name'];
    $paramemail    = $_POST['email'];
    $parampassword = $_POST['password'];
    $paramnotelp   = $_POST['phone'];
    $paramalamat   = $_POST['address'];
    $paramkota     = $_POST['city'];

    $cek = $conn->prepare("SELECT id FROM users WHERE username = ? OR email = ?");
    $cek->bind_param("ss", $paramusername, $paramemail);
    $cek->execute();
    $result = $cek->get_result();

    if ($result->num_rows == 0) {
        $stmt = $conn->prepare("
            INSERT INTO users VALUES (0, ?, ?, ?, ?, ?, ?, ?, 'Aktif', NOW(), NOW())");
        $stmt->bind_param(
            "sssssss",
            $paramusername,
            $paramname,
            $paramemail,
            $parampassword,
            $paramnotelp,
            $paramalamat,
            $paramkota
        );
        $stmt->execute();

        $pesan = "Registrasi sukses.";
    } else {
        $pesan = "Username atau email sudah digunakan.";
    }
}
?>

<!DOCTYPE html>
<html class="no-js" lang="en">
  <head>
    <meta charset="utf-8" />
    <meta http-equiv="x-ua-compatible" content="ie=edge" />
    <title>Register - Jastip</title>
    <meta name="description" content="" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <link rel="stylesheet" href="assets/css/bootstrap-5.0.0-alpha-2.min.css" />
    <link rel="stylesheet" href="assets/css/LineIcons.2.0.css" />
    <link rel="stylesheet" href="assets/css/animate.css" />
    <link rel="stylesheet" href="assets/css/lindy-uikit.css" />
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

    <section id="register" class="hero-section-wrapper-2">
      <div class="hero-section hero-style-2">
        <div class="container">
          <div class="row justify-content-center align-items-center">
            <div class="col-lg-7 col-md-10">
              <div class="bg-white p-4 p-md-5 rounded-3 shadow-lg wow fadeInUp" data-wow-delay=".2s">
                <h3 class="mb-3 text-center">Buat Akun Baru</h3>

                <form action="" method="POST">
                  <div class="row">
                    <div class="col-md-6 mb-3">
                      <label class="form-label">Username</label>
                      <input
                        type="text"
                        name="username"
                        class="form-control"
                        placeholder="Username"
                        required
                      />
                    </div>
                    <div class="col-md-6 mb-3">
                      <label class="form-label">Name</label>
                      <input
                        type="text"
                        name="name"
                        class="form-control"
                        placeholder="Name"
                        required
                      />
                    </div>
                  </div>

                  <div class="mb-3">
                    <label class="form-label">Email</label>
                    <input
                      type="email"
                      name="email"
                      class="form-control"
                      placeholder="Email aktif"
                      required
                    />
                  </div>

                  <div class="mb-3">
                    <label class="form-label">No. Telepon</label>
                    <input
                      type="text"
                      name="phone"
                      class="form-control"
                      placeholder="08xxxxxxxxxx"
                      required
                    />
                  </div>

                  <div class="mb-3">
                    <label class="form-label">Alamat</label>
                    <textarea
                      name="address"
                      class="form-control"
                      rows="2"
                      placeholder="Alamat lengkap"
                      required
                    ></textarea>
                  </div>

                  <div class="mb-3">
                    <label class="form-label">Kota</label>
                    <input
                      type="text"
                      name="city"
                      class="form-control"
                      placeholder="Contoh: Surabaya"
                      required
                    />
                  </div>

                  <div class="row">
                    <div class="mb-3">
                      <label class="form-label">Password</label>
                      <input
                        type="password"
                        name="password"
                        class="form-control"
                        placeholder="Minimal 4 karakter"
                        required
                      />
                    </div>
                  </div>

                  <button type="submit" class="button radius-10 w-100 mt-2" name="buttonregister">
                    Daftar
                  </button>

                  <p class="text-center mt-3 mb-0">
                    Sudah punya akun?
                    <a href="Login.php">Login di sini</a>
                  </p>
                </form>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>

    <a href="#" class="scroll-top">
      <i class="lni lni-chevron-up"></i>
    </a>

    <script src="assets/js/bootstrap.5.0.0.alpha-2-min.js"></script>
    <script src="assets/js/count-up.min.js"></script>
    <script src="assets/js/wow.min.js"></script>
    <script src="assets/js/main.js"></script>
  </body>
</html>
