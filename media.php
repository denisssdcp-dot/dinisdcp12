<?php

session_start();
require "DB/config.php";
$stmt = $pdo->prepare("SELECT * FROM tbl_media ORDER BY id DESC");
$stmt->execute();
$media= $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="id">
<head>
      <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>nave</title>
  <link rel="stylesheet" href="assets/dist/css/bootstrap.min.css">
  <link rel="stylesheet" href="assets/dist/css/bootstrap.min.css.map">
  <link rel="stylesheet" href="assets/dist/css/bootstrap.rtl.min.css">
  <link rel="stylesheet" href="assets/dist/css/bootstrap.rtl.min.css.map">
   <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Font Awesome untuk icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<meta charset="UTF-8">
<title>Informasi Estudiante</title>


<body>
 <nav class="navbar navbar-expand-lg fixed-top">
        <div class="container">
            <!-- Brand/Logo -->
            <a class="navbar-brand" href="media.php">
                <i class="fas fa-rocket"></i>
                Media
            </a>
            
            <!-- Toggler Button (Mobile) -->
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" 
                    aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            
            <!-- Navbar Links -->
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto align-items-center">
                    <li class="nav-item">
                        <a class="nav-link active" href="index.php">
                            <i class="fas fa-home me-1"></i>Home
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="kategoria.php">
                            <i class="fas fa-info-circle me-1"></i>Kategoria
                        </a>
                    </li>
                     <li class="nav-item">
                        <a class="nav-link" href="index1.php">
                            <i class="fas fa-th me-1"></i>Media
                        </a>
                    </li>
<!-- Search Form -->
                    <li class="nav-item ms-3">
                        <form class="search-form d-flex">
                            <input class="form-control" type="search" placeholder="Search..." aria-label="Search">
                            <button type="submit">
                                <i class="fas fa-search"></i>
                            </button>
                        </form>
                    </li>
                    
                    <!-- Button -->
                    <li class="nav-item ms-3">
                        <a href="#" class="btn btn-navbar">
                            <i class="fas fa-user me-1"></i>Login
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>
    <div class="container mt-4">
    <div class="alert alert-info" role="alert">
      Bem-vindu, <?php echo htmlspecialchars($_SESSION['username']); ?>!


    </div>
    
 <div class="media-grid">
<?php foreach ($media as $mhs): ?>
  <div class="media-card">
    <div class="media-header">
        <div class="media-title"><?= htmlspecialchars($mhs['title']) ?></div>
        <div class="media-subtitle"><small><?= htmlspecialchars($mhs['sub_title']) ?></small></div>
    </div>

    <div class="media-image">
         <img src="imagen/<?= htmlspecialchars($mhs['foto']) ?>" width="120">
    </div>

    <div class="media-body">
        <p class="media-desc">
           <?= htmlspecialchars($mhs['desc']) ?>
        </p>
    </div>

    <div class="media-footer">
        <div class="like">❤️ 120 Likes</div>
        <div>💬 30 Komentáriu</div>
    </div>

</div>
<?php endforeach; ?>
        
        
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <script>
        // Smooth scroll untuk navigasi
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    target.scrollIntoView({
                        behavior: 'smooth',
                        block: 'start'
                    });
                }
            });
        });
        
        // Active link pada scroll
        window.addEventListener('scroll', () => {
            let current = '';
            const sections = document.querySelectorAll('section');
            
            sections.forEach(section => {
                const sectionTop = section.offsetTop;
                const sectionHeight = section.clientHeight;
                if (pageYOffset >= sectionTop - 60) {
                    current = section.getAttribute('id');
                }
            });
            
            document.querySelectorAll('.nav-link').forEach(link => {
                link.classList.remove('active');
                if (link.getAttribute('href') === `#${current}`) {
                    link.classList.add('active');
                }
            });
        });
    </script>

</body>
</html>