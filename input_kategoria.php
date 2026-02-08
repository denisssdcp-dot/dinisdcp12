<?php
session_start();

// 1. Periksa sesi login
if (!isset($_SESSION['username'])) {
    header('Location: login.php');
    exit();
}

// 2. Sertakan file koneksi database
require "DB/config.php"; // Pastikan path ini benar

// 3. Periksa apakah form sudah disubmit
if (isset($_POST['submit'])) {
    
    // Ambil data teks
    $nrn_kategoria = $_POST['nrn_kategoria'];
    $obs = $_POST['obs'];
    // 5. Simpan Data ke Database
    try {
        $sql = "INSERT INTO tbl_kategoria (nrn_kategoria, obs) VALUES (?,?)";
        $stmt = $pdo->prepare($sql);
        
        // Eksekusi Prepared Statement
        $stmt->execute([$nrn_kategoria, $obs]);
        
        // 6. Redirect setelah berhasil
        header('Location: kategoria.php?status=success_add');
        exit();
        
    } catch (PDOException $e) {
        // Tangani error database
        $_SESSION['error_msg'] = "Error Database: Gagal menyimpan data.";
        // Tampilkan error detail untuk debugging (opsional, jangan tampilkan di production)
        // echo "Error Database: " . $e->getMessage();
        header('Location:aumenta_kategoria.php');
        exit();
    }
} else {
    // Jika diakses tanpa submit form
    header('Location:aumenta_kategoria.php');
    exit();
}
?>