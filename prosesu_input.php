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

    
    $title = $_POST['title'];
    $sub_title = $_POST['sub_title'];
    $id_kategoria = $_POST['id_kategoria'];
    $desc = $_POST['desc'];
    
    // Inisialisasi variabel file
    $nama_file_db = NULL;
    $folder_tujuan = "imagen/"; 
    
    // 4. Proses Upload File (Foto)
    // Karena form diwajibkan (required), kita hanya perlu memprosesnya
    if (isset($_FILES['foto']) && $_FILES['foto']['error'] == 0) {
        
        $nama_file = $_FILES['foto']['name'];
        $tmp_file = $_FILES['foto']['tmp_name'];
        
        // Buat nama file unik untuk mencegah konflik (direkomendasikan)
        $ekstensi = pathinfo($nama_file, PATHINFO_EXTENSION);
        $nama_file_unik = uniqid() . '.' . $ekstensi;
        $path_file = $folder_tujuan . $nama_file_unik;
        
        // Pindahkan file dari lokasi sementara ke folder tujuan
        if (move_uploaded_file($tmp_file, $path_file)) {
            $nama_file_db = $nama_file_unik; // Gunakan nama file unik untuk DB
        } else {
            // Gagal memindahkan/mengunggah file (kemungkinan masalah izin folder)
            $_SESSION['error_msg'] = "Gagal mengunggah file foto. Periksa izin folder 'imagen/'.";
            header('Location: aumenta.php');
            exit();
        }
        
    } else {
        // Jika file gagal diunggah (walaupun form required), kita bisa tangani error spesifik
        // Catatan: Karena di form Anda menggunakan `required`, ini jarang terjadi kecuali ada masalah server.
        $_SESSION['error_msg'] = "Input foto wajib diisi atau terjadi kesalahan upload.";
        header('Location: aumenta.php');
        exit();
    }
    
    // 5. Simpan Data ke Database
    try {
        $sql = "INSERT INTO tbl_media (title, sub_title,id_kategoria, foto, `desc`) VALUES (?, ?, ?, ?, ?)";
        $stmt = $pdo->prepare($sql);
        
        // Eksekusi Prepared Statement
        $stmt->execute([$title, $sub_title,$id_kategoria, $nama_file_db, $desc]);
        
        // 6. Redirect setelah berhasil
        header('Location: index1.php?status=success_add');
        exit();
        
    } catch (PDOException $e) {
        // Tangani error database
        $_SESSION['error_msg'] = "Error Database: Gagal menyimpan data.";
        // Tampilkan error detail untuk debugging (opsional, jangan tampilkan di production)
        // echo "Error Database: " . $e->getMessage();
        header('Location: aumenta.php');
        exit();
    }
    
} else {
    // Jika diakses tanpa submit form
    header('Location: aumenta.php');
    exit();
}
?>