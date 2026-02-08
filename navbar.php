  <?php
  session_start();
  ?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Exame Final</title>
  <link rel="stylesheet" href="assets/dist/css/bootstrap.min.css">
  <link rel="stylesheet" href="assets/dist/css/bootstrap.min.css.map">
  <link rel="stylesheet" href="assets/dist/css/bootstrap.rtl.min.css">
  <link rel="stylesheet" href="assets/dist/css/bootstrap.rtl.min.css.map">
     <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Font Awesome untuk icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">

</head>

<style>
    /* Custom CSS */
        :root {
            --primary-color: #2c3e50;
            --secondary-color: #3498db;
            --hover-color: #1abc9c;
        }
        
         body {
           padding-top: 70px;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
           background: linear-gradient(135deg, #f0f2f5, #e4e7ec);
           color: #333;
        }
        
        /* Navbar Styling */
        .navbar {
            background: linear-gradient(135deg, var(--primary-color) 0%, var(--secondary-color) 100%);
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            padding: 1rem 0;
        }
        
        .navbar-brand {
            font-size: 1.5rem;
            font-weight: bold;
            color: #fff !important;
            transition: transform 0.3s ease;
        }
        
        .navbar-brand:hover {
            transform: scale(1.05);
        }
        
        .navbar-brand i {
            margin-right: 8px;
            color: var(--hover-color);
        }
        
        .nav-link {
            color: rgba(255, 255, 255, 0.9) !important;
            font-weight: 500;
            margin: 0 10px;
            padding: 8px 15px !important;
            border-radius: 5px;
            transition: all 0.3s ease;
            position: relative;
        }
        
        .nav-link::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 50%;
            transform: translateX(-50%);
            width: 0;
            height: 2px;
            background-color: var(--hover-color);
            transition: width 0.3s ease;
        }
        
        .nav-link:hover {
            background-color: rgba(255, 255, 255, 0.1);
            color: #fff !important;
        }
        
        .nav-link:hover::after {
            width: 80%;
        }
        
        .nav-link.active {
            background-color: var(--hover-color);
            color: #fff !important;
        }
        
        /* Dropdown Menu */
        .dropdown-menu {
            background-color: var(--primary-color);
            border: none;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.2);
        }
        
        .dropdown-item {
            color: rgba(255, 255, 255, 0.9);
            transition: all 0.3s ease;
        }
        
        .dropdown-item:hover {
            background-color: var(--hover-color);
            color: #fff;
            padding-left: 25px;
        }
        
        /* Button Styling */
        .btn-navbar {
            background-color: var(--hover-color);
            border: none;
            color: #fff;
            padding: 8px 20px;
            border-radius: 25px;
            font-weight: 500;
            transition: all 0.3s ease;
        }
        
        .btn-navbar:hover {
            background-color: #16a085;
            transform: translateY(-2px);
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
        }
        
        /* Search Form */
        .search-form {
            position: relative;
        }
        
        .search-form input {
            border-radius: 25px;
            padding-right: 40px;
            border: 2px solid rgba(255, 255, 255, 0.3);
            background-color: rgba(255, 255, 255, 0.1);
            color: #fff;
        }
        
        .search-form input::placeholder {
            color: rgba(255, 255, 255, 0.7);
        }
        
        .search-form input:focus {
            background-color: rgba(255, 255, 255, 0.2);
            border-color: var(--hover-color);
            color: #fff;
            box-shadow: none;
        }
        
        .search-form button {
            position: absolute;
            right: 5px;
            top: 50%;
            transform: translateY(-50%);
            border: none;
            background: transparent;
            color: #fff;
        }
        
        /* Navbar Toggler */
        .navbar-toggler {
            border-color: rgba(255, 255, 255, 0.5);
        }
        
        .navbar-toggler-icon {
            background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 30 30'%3e%3cpath stroke='rgba(255, 255, 255, 0.9)' stroke-linecap='round' stroke-miterlimit='10' stroke-width='2' d='M4 7h22M4 15h22M4 23h22'/%3e%3c/svg%3e");
        }
       

        
</style>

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
                        <a href="login.php" class="btn btn-navbar">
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
    

</body>

</html>