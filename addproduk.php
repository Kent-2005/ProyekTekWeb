<?php
session_start();
include 'koneksi.php';

    if (isset($_POST['add_produk'])) {

        $perjalanan_id = $_POST['perjalanan_id'];
        $nama_produk   = $_POST['nama_produk'];
        $harga         = $_POST['harga'];
        $kuota         = $_POST['kuota'];
        $desc          = $_POST['description'];

        $photoName = $_FILES['photo']['name'];
        $photoTmp  = $_FILES['photo']['tmp_name'];
        
        $uploadPath = "assets/produk/" . $photoName; 
        move_uploaded_file($photoTmp, $uploadPath);

        $sql = "INSERT INTO produk (perjalanan_id, nama_produk, harga, photo, description, kuota, sisa, created_at, updated_at)
                VALUES ('$perjalanan_id', '$nama_produk', '$harga', '$uploadPath', '$desc', '$kuota', '$kuota', NOW(), NOW())";

        if ($conn->query($sql)) {
            echo "<script>alert('Produk berhasil ditambahkan'); window.location.href='detail.php?id=$perjalanan_id';</script>";
        } else {
            echo "Error: " . $conn->error;
        }
    }
?>
