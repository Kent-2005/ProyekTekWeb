<?php
session_start();
include "koneksi.php";

if (!isset($_SESSION['loginuser']['id'])) {
    header("Location: login.php");
    exit;
}

$userId = $_SESSION['loginuser']['id'];

$sql = "
    SELECT 
        t.id,
        t.grandtotal,
        t.status,
        t.buktibayar,
        t.created_at,
        p.destination AS nama_perjalanan
    FROM transaksi t
    LEFT JOIN perjalanan p ON p.id = t.perjalanan_id
    WHERE t.user_id = ?
    ORDER BY t.created_at DESC
";


$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $userId);
$stmt->execute();
$result = $stmt->get_result();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Riwayat Transaksi</title>

    <link rel="stylesheet" href="assets/css/bootstrap-5.0.0-alpha-2.min.css" />
    <link rel="stylesheet" href="assets/css/lindy-uikit.css" />

    <style>
        .history-wrapper {
            background: #fff;
            border-radius: 16px;
            padding: 40px 35px;
            box-shadow: 0 0 30px rgba(0,0,0,0.06);
            margin-top: 60px;
        }
        .page-title {
            font-weight: 700;
            font-size: 28px;
            text-align: center;
            margin-bottom: 30px;
            color: #22223b;
        }
        .trans-card {
            border-radius: 14px;
        }
        .trans-id {
            font-size: 12px;
            color: #999;
        }
        .trans-trip {
            font-size: 16px;
            font-weight: 600;
        }
        .trans-date {
            font-size: 12px;
            color: #aaa;
        }
        .trans-amount {
            font-weight: 700;
        }
        .btn-bayar {
            padding: 4px 14px;
            font-size: 13px;
        }
    </style>
</head>

<body>

<header class="header header-2">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <div class="navbar-area">
      <div class="container">
        <div class="row align-items-center">
          <div class="col-lg-12">
            <nav class="navbar navbar-expand-lg">
              <h3 style="color:#2F80ED;">JASTIPIN</h3>
              <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="toggler-icon"></span>
                <span class="toggler-icon"></span>
                <span class="toggler-icon"></span>
              </button>

               <div class="collapse navbar-collapse sub-menu-bar" id="navbarSupportedContent2">
                    <ul id="nav2" class="navbar-nav ml-auto">
                      <li class="nav-item">
                        <a class="page-scroll" href="index.php">Trip</a>
                      </li>
                      <li class="nav-item">
                        <a class="page-scroll active" href="history.php">History</a>
                      </li>
                      <li class="nav-item">
                        <a class="page-scroll" href="profile.php">
                            Profile (<?php echo $_SESSION['loginuser']['name']; ?>)
                        </a>
                      </li>
                      <li class="nav-item"> 
                        <a class="page-scroll" href="logout.php">Logout</a>
                      </li>
                    </ul>
                </div>
            </nav>
          </div>
        </div>
      </div>
    </div>
</header>

<div class="container">
    <div class="row justify-content-center">
        <div class="col-lg-10">

            <div class="history-wrapper">
                <div class="page-title">Riwayat Transaksi</div>

                <?php if ($result->num_rows == 0): ?>
                    <div class="alert alert-info text-center">
                        Belum ada transaksi yang kamu buat.
                    </div>
                <?php else: ?>

                    <?php while ($t = $result->fetch_assoc()): ?>
                        <?php
                            $namaPerjalanan = $t['nama_perjalanan'] ?? 'Perjalanan';
                            $sudahBayar     = !empty($t['buktibayar']);
                        ?>
                        <div class="card shadow-sm border-0 mb-3 trans-card">
                            <div class="card-body d-flex justify-content-between align-items-center">

                                <div>
                                    <div class="trans-trip">
                                        <?php echo htmlspecialchars($namaPerjalanan); ?>
                                    </div>
                                    <div class="trans-date">
                                        <?php echo $t['created_at']; ?>
                                    </div>
                                </div>

                                <div class="text-end">
                                    <div class="trans-amount">
                                        Rp <?php echo number_format($t['grandtotal'], 0, ',', '.'); ?>
                                    </div>
                                    <?php if($t['status']=="Aktif"){ ?>
                                        <a href="pembayaran.php?id=<?php echo $t['id']; ?>"
                                        class="btn btn-primary btn-sm btn-bayar mt-2">
                                            Bayar
                                        </a>
                                    <?php } ?>

                                    <?php
                                        $st = strtolower(trim($t['status'] ?? ''));
                                        if ($st == 'lunas') {
                                            echo "<span class='badge bg-success'>Lunas</span>";
                                        } elseif ($st == 'menunggu' || $st == 'pending') {
                                            echo "<span class='badge bg-warning text-dark'>Menunggu</span>";
                                        } else {
                                            echo "<span class='badge bg-secondary'>".$t['status']."</span>";
                                        }
                                    ?>
                            
                                </div>

                            </div>
                        </div>
                    <?php endwhile; ?>

                <?php endif; ?>

            </div>

        </div>
    </div>
</div>

<script src="assets/js/bootstrap.5.0.0.alpha-2-min.js"></script>
<script src="assets/js/main.js"></script>

</body>
</html>
