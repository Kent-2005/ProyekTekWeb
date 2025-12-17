<?php
session_start();
include "koneksi.php";

$pesan = "";

if (isset($_POST['btnsimpan'])) {
    $username = $_POST['username'];
    $password = $_POST['password'];

    $stmt = $conn->prepare("SELECT * FROM users WHERE username = ?");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows == 1) {
        $row = $result->fetch_assoc();

        if ($password === $row['password']) {
            $_SESSION['loginuser'] = $row;
            header("Location: index.php");
            exit();
        } else {
            $pesan = "Password salah.";
        }
    } else {
        $pesan = "Username tidak ditemukan.";
    }
}
?>


<!DOCTYPE html>
<html class="no-js" lang="en">
  <head>
    <meta charset="utf-8" />
    <meta http-equiv="x-ua-compatible" content="ie=edge" />
    <title>Login - Jastip</title>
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

    <section id="login" class="hero-section-wrapper-2">

      <div class="hero-section hero-style-2">
        <div class="container">
          <div class="row justify-content-center align-items-center">
            <div class="col-lg-5 col-md-8">
              <div class="bg-white p-4 p-md-5 rounded-3 shadow-lg wow fadeInUp" data-wow-delay=".2s">
                <h3 class="mb-3 text-center">Masuk ke Akun</h3>

                <form action="" method="POST">
                  <div class="mb-3">
                    <label class="form-label">Username</label>
                    <input
                      type="username"
                      name="username"
                      class="form-control"
                      placeholder="Masukkan username"
                      required
                    />
                  </div>

                  <div class="mb-3">
                    <label class="form-label">Password</label>
                    <input
                      type="password"
                      name="password"
                      class="form-control"
                      placeholder="Masukkan password"
                      required
                    />
                  </div>

                  <button type="submit" class="button radius-10 w-100 mt-2" name="btnsimpan" href="index.php">
                    Login
                  </button> 

                  <p class="text-center mt-3 mb-0">
                    Belum punya akun?
                    <a href="register.php">Daftar di sini</a>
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
