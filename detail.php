<?php
session_start(); 
include 'koneksi.php';

$id = (int) $_GET['id'];
$sql = "SELECT * FROM perjalanan where id = '$id'";
    $result = $conn->query($sql);
    while ($row = $result->fetch_assoc()){
        $id              = $row['id'];
        $user_id         = $row['user_id'];
        $destination     = $row['destination'];
        $img             = $row['img'];
        $departure_date  = $row['departure_date'];
        $return_date     = $row['return_date'];
        $status          = $row['status'];
    }
    $sqlProduk   = "SELECT * FROM produk WHERE perjalanan_id = '$id' ORDER BY created_at DESC";
    $resultProduk = $conn->query($sqlProduk);
?>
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
                        <a class="page-scroll" href="index.php">Trip</a>
                      </li>
                      <li class="nav-item">
                        <a class="page-scroll" href="history.php">History</a>
                      </li>
                      <li class="nav-item">
                        <a class="page-scroll" href="profile.php">Profile</a>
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
                                <div class="info-value"><?php echo $destination;?></div>
                            </div>

                            <div>
                                <div class="info-label">Tanggal Berangkat</div>
                                <div class="info-value"><?php echo $departure_date;?></div>
                            </div>

                            <div>
                                <div class="info-label">Tanggal Pulang</div>
                                <div class="info-value"><?php echo $return_date;?></div>
                            </div>

                            <div>
                                <div class="info-label">Status</div>
                                <div class="info-value"><?php echo $status;?></div>
                            </div>

                            <?php if ((int)$_SESSION['loginuser']['id'] == (int)$user_id) { ?>
                            <hr class="my-4">
                            <div class="section-subtitle">List Pembeli</div>

                            <?php
                            $stmtB = $conn->prepare("
                                SELECT t.id, t.grandtotal, t.status, t.buktibayar, t.created_at, u.name
                                FROM transaksi t
                                LEFT JOIN users u ON u.id = t.user_id
                                WHERE t.perjalanan_id = ?
                                ORDER BY t.created_at DESC
                            ");
                            $stmtB->bind_param("i", $id); 
                            $stmtB->execute();
                            $resB = $stmtB->get_result();
                            ?>

                            <?php if ($resB->num_rows == 0): ?>
                                <small class="text-muted">Belum ada pembeli untuk perjalanan ini.</small>
                            <?php else: ?>
                                <?php while ($b = $resB->fetch_assoc()): ?>
                                    <div class="card shadow-sm border-0 mb-3" style="border-radius:14px;">
                                        <div class="card-body d-flex justify-content-between align-items-center">

                                            <div>
                                                <div class="small text-muted">
                                                    ID Transaksi #<?php echo (int)$b['id']; ?> • <?php echo htmlspecialchars($b['created_at']); ?>
                                                </div>
                                                <div style="font-weight:700; font-size:16px;">
                                                    <?php echo htmlspecialchars($b['name'] ?? 'User'); ?>
                                                </div>

                                                <div class="mt-1">
                                                    <?php
                                                        $st = strtolower(trim($b['status'] ?? ''));
                                                        if ($st == 'lunas') {
                                                            echo "<span class='badge bg-success'>Lunas</span>";
                                                        } elseif ($st == 'menunggu' || $st == 'pending') {
                                                            echo "<span class='badge bg-warning text-dark'>Menunggu</span>";
                                                        } else {
                                                            echo "<span class='badge bg-secondary'>".$b['status']."</span>";
                                                        }
                                                    ?>
                                                </div>
                                            </div>

                                            <div class="text-end">
                                                <div style="font-weight:700;">
                                                    Rp <?php echo number_format((float)$b['grandtotal'], 0, ',', '.'); ?>
                                                </div>

                                                <div class="mt-2 d-flex gap-2 justify-content-end">
                                                    <?php if (!empty($b['buktibayar']) && $b['buktibayar'] != "0"): ?>
                                                        <a class="btn btn-sm btn-outline-primary"
                                                        href="<?php echo htmlspecialchars($b['buktibayar']); ?>"
                                                        target="_blank">
                                                            Lihat Bukti
                                                        </a>
                                                    <?php else: ?>
                                                        <button class="btn btn-sm btn-outline-secondary" disabled>
                                                            Belum Upload
                                                        </button>
                                                    <?php endif; ?>

                                                    <?php if (strtolower(trim($b['status'])) != 'lunas'): ?>
                                                        <form action="updatestatus.php" method="post" style="display:inline;">
                                                            <input type="hidden" name="trans_id" value="<?php echo (int)$b['id']; ?>">
                                                            <input type="hidden" name="perjalanan_id" value="<?php echo (int)$id; ?>">
                                                            <button type="submit" class="btn btn-sm btn-primary">
                                                                Konfirmasi
                                                            </button>
                                                        </form>
                                                    <?php else: ?>
                                                        <button class="btn btn-sm btn-success" disabled>
                                                            OK
                                                        </button>
                                                    <?php endif; ?>
                                                </div>
                                            </div>

                                        </div>
                                    </div>
                                <?php endwhile; ?>
                            <?php endif; ?>
                            <?php $stmtB->close(); ?>
                            <?php } ?>
                        </div>

                        <div class="col-lg-6">

                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <div class="section-subtitle mb-0">List Produk Jastip</div>

                                <?php if($_SESSION['loginuser']['id'] == $user_id) { ?>
                                    <button type="button"
                                            class="button button-sm radius-10"
                                            style="padding:6px 14px; font-size:14px;"
                                            data-bs-toggle="modal"
                                            data-bs-target="#addProdukModal">
                                        + Add Produk
                                    </button>
                                <?php } ?>
                            </div>

                            <form action="checkout.php" method="post">
                                <input type="hidden" name="perjalanan_id" value="<?php echo $id; ?>">

                                <div class="produk-box mb-4">
                                    <?php if ($resultProduk && $resultProduk->num_rows > 0): ?>
                                        
                                        <?php $index = 0; ?>
                                        <?php while ($p = $resultProduk->fetch_assoc()): ?>
                                            <div class="card shadow-sm border-0 mb-3">
                                                <div class="card-body d-flex">

                                                    <?php if (!empty($p['photo'])): ?>
                                                        <img src="<?php echo htmlspecialchars($p['photo']); ?>"
                                                        style="width:70px;height:70px;object-fit:cover;border-radius:10px;margin-right:25px;">
                                                    <?php endif; ?>

                                                    <div class="flex-grow-1">
                                                        <div class="d-flex justify-content-between">
                                                            <h6 class="mb-1">
                                                                <?php echo htmlspecialchars($p['nama_produk']); ?>
                                                            </h6>
                                                            <span class="small text-muted">
                                                                Rp <?php echo number_format($p['harga'], 0, ',', '.'); ?>
                                                            </span>
                                                        </div>

                                                        <p class="mb-2 small text-muted">
                                                            <?php echo htmlspecialchars($p['description']); ?>
                                                        </p>

                                                        <div class="d-flex align-items-center">
                                                            <span class="small text-muted me-2">Qty:</span>

                                                            <input type="hidden"
                                                                name="product_id[<?php echo $index; ?>]"
                                                                class="form-control form-control-sm mx-2 text-center qty-input"
                                                                value="<?php echo $p['id']; ?>"
                                                                style="width:60px;">

                                                            <input type="number"
                                                                name="qty[<?php echo $index; ?>]"
                                                                class="form-control form-control-sm mx-2 text-center qty-input"
                                                                value="0"
                                                                min="0"
                                                                max="<?php echo (int)$p['sisa']; ?>"
                                                                style="width:60px;">

                                                            <span class="small text-muted ms-2">
                                                                Sisa: <?php echo (int)$p['sisa']; ?>
                                                            </span>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <?php $index+=1; ?>
                                        <?php endwhile; ?>

                                    <?php else: ?>
                                        <p class="text-muted mb-0">Belum ada produk untuk perjalanan ini.</p>
                                    <?php endif; ?>
                                </div>

                                <?php if($_SESSION['loginuser']['id'] != $user_id) { ?>
                                    <div class="text-end">
                                        <button href="checkout.php" type="submit" class="button button-sm radius-10">
                                            Checkout
                                        </button>
                                    </div>
                                <?php } ?>
                            </form>

                            <hr class="my-4">

                            <div class="section-subtitle">Komentar</div>

                            <form action="savekomen.php" method="post" class="d-flex gap-2 mb-3">
                                <input type="hidden" name="perjalanan_id" value="<?php echo $id; ?>">
                                <input type="text"
                                    name="komentar"
                                    class="form-control"
                                    placeholder="Tulis komentar..."
                                    required>
                                <button type="submit" class="btn btn-primary">
                                    Submit
                                </button>
                            </form>

                            <?php
                            $stmtK = $conn->prepare("
                                SELECT k.id, k.komentar, k.created_at, k.balasan, k.balasan_at, u.name
                                FROM komentar k
                                LEFT JOIN users u ON u.id = k.user_id
                                WHERE k.perjalanan_id = ?
                                ORDER BY k.created_at DESC
                            ");
                            $stmtK->bind_param("i", $id);
                            $stmtK->execute();
                            $resK = $stmtK->get_result();
                            ?>

                            <div>
                                <?php if ($resK->num_rows == 0): ?>
                                    <small class="text-muted">Belum ada komentar.</small>
                                <?php else: ?>
                                    <?php while ($c = $resK->fetch_assoc()): ?>
                                        <div class="border rounded p-3 mb-2">
                                            <div class="d-flex justify-content-between align-items-start">
                                                <div class="small text-muted">
                                                    <strong><?php echo htmlspecialchars($c['name']); ?></strong>
                                                    • <?php echo $c['created_at']; ?>
                                                </div>

                                                <?php if ($_SESSION['loginuser']['id'] == $user_id): ?>
                                                    <button class="btn btn-sm btn-outline-primary"
                                                            type="button"
                                                            data-bs-toggle="collapse"
                                                            data-bs-target="#reply-<?php echo $c['id']; ?>">
                                                        Balas
                                                    </button>
                                                <?php endif; ?>
                                            </div>

                                            <div class="mt-2"><?php echo htmlspecialchars($c['komentar']); ?></div>

                                            <?php if (!empty($c['balasan'])): ?>
                                                <div class="border-start ps-3 mt-2 text-muted">
                                                    <div class="small">
                                                        <strong>Owner</strong> • <?php echo $c['balasan_at']; ?>
                                                    </div>
                                                    <div><?php echo htmlspecialchars($c['balasan']); ?></div>
                                                </div>
                                            <?php endif; ?>

                                            <?php if ($_SESSION['loginuser']['id'] == $user_id): ?>
                                                <div class="collapse mt-2" id="reply-<?php echo $c['id']; ?>">
                                                    <form action="savebalas.php" method="post" class="d-flex gap-2">
                                                        <input type="hidden" name="perjalanan_id" value="<?php echo $id; ?>">
                                                        <input type="hidden" name="komentar_id" value="<?php echo $c['id']; ?>">
                                                        <input type="text" name="balasan" class="form-control" placeholder="Tulis balasan..." required>
                                                        <button class="btn btn-primary btn-sm">Kirim</button>
                                                    </form>
                                                </div>
                                            <?php endif; ?>
                                        </div>

                                    <?php endwhile; ?>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div> 
                </div>
            </div>
        </div>
    </div>
</section>

<div class="modal fade" id="addProdukModal" tabindex="-1" aria-labelledby="addProdukLabel" aria-hidden="true">
<div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
    <div class="modal-header">
    <h5 class="modal-title" id="addProdukLabel">Tambah Produk Jastip</h5>
    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
</div>

<form action="addproduk.php" method="post" enctype="multipart/form-data">
    <div class="modal-body">

    <input type="hidden" name="perjalanan_id" value="<?php echo $id; ?>">

    <div class="mb-3">
        <label class="form-label">Nama Produk</label>
        <input type="text" name="nama_produk" class="form-control" required>
    </div>

    <div class="mb-3">
        <label class="form-label">Harga</label>
        <input type="number" name="harga" class="form-control" min="0" required>
    </div>

    <div class="mb-3">
        <label class="form-label">Kuota</label>
        <input type="number" name="kuota" class="form-control" min="1" required>
    </div>

    <div class="mb-3">
        <label class="form-label">Deskripsi</label>
        <textarea name="description" class="form-control" rows="3" required></textarea>
    </div>

    <div class="mb-3">
        <label class="form-label">Foto Produk</label>
        <input type="file" name="photo" class="form-control" accept="image/*" required>
    </div>

    </div>

        <div class="modal-footer">
        <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
        <button type="submit" name="add_produk" class="button button-sm radius-10">Simpan</button>
        </div>
    </form>

    </div>
</div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="assets/js/main.js"></script>
</body>
</html>
