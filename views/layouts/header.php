<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?? 'NutriLife - Health & Wellness' ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        :root {
            --primary-color: #28a745;
            --secondary-color: #f8f9fa;
            --text-dark: #333;
        }
        body { font-family: 'Inter', sans-serif; background-color: #fcfcfc; }
        .navbar { background-color: #fff !important; box-shadow: 0 2px 4px rgba(0,0,0,0.05); }
        .navbar-brand { color: var(--primary-color) !important; font-weight: bold; font-size: 1.5rem; }
        .nav-link { color: #555 !important; font-weight: 500; }
        .nav-link:hover { color: var(--primary-color) !important; }
        .btn-primary { background-color: var(--primary-color); border-color: var(--primary-color); }
        .btn-primary:hover { background-color: #218838; border-color: #1e7e34; }
        .card { border: none; border-radius: 15px; transition: transform 0.2s; box-shadow: 0 4px 6px rgba(0,0,0,0.02); }
        .card:hover { transform: translateY(-5px); box-shadow: 0 10px 20px rgba(0,0,0,0.05); }
        .card-img-top { border-top-left-radius: 15px; border-top-right-radius: 15px; }
        .badge-best-seller { background-color: var(--primary-color); position: absolute; top: 10px; left: 10px; z-index: 1; }
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-light sticky-top">
        <div class="container">
            <a class="navbar-brand" href="/">
                <img src="/assets/6_1772446785841.png" alt="Logo" height="30" class="me-2" style="display:none;"> NutriLife
            </a>
            
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item"><a class="nav-link" href="/">Home</a></li>
                    <li class="nav-item"><a class="nav-link" href="/products">Shop</a></li>
                    <li class="nav-item"><a class="nav-link" href="#">About</a></li>
                    <li class="nav-item"><a class="nav-link" href="#">Blog</a></li>
                </ul>
                
                <div class="d-flex align-items-center">
                    <div class="input-group me-3" style="width: 250px;">
                        <input type="text" class="form-control border-0 bg-light" placeholder="Search products...">
                        <span class="input-group-text border-0 bg-light"><i class="fas fa-search text-muted"></i></span>
                    </div>
                    
                    <ul class="navbar-nav">
                        <li class="nav-item">
                            <a class="nav-link position-relative" href="/cart">
                                <i class="fas fa-shopping-cart fs-5"></i>
                                <?php if (isset($_SESSION['cart']) && !empty($_SESSION['cart'])): ?>
                                    <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">
                                        <?= array_sum($_SESSION['cart']) ?>
                                    </span>
                                <?php endif; ?>
                            </a>
                        </li>
                        
                        <?php if (isset($user) && $user): ?>
                            <li class="nav-item dropdown ms-3">
                                <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button" data-bs-toggle="dropdown">
                                    <i class="fas fa-user-circle fs-5"></i>
                                </a>
                                <ul class="dropdown-menu dropdown-menu-end">
                                    <?php if ($user['role'] === 'admin'): ?>
                                        <li><a class="dropdown-item" href="/admin">Dashboard</a></li>
                                    <?php endif; ?>
                                    <li><a class="dropdown-item" href="/logout">Logout</a></li>
                                </ul>
                            </li>
                        <?php else: ?>
                            <li class="nav-item ms-3">
                                <a class="btn btn-outline-primary rounded-pill px-4" href="/login">Login</a>
                            </li>
                        <?php endif; ?>
                    </ul>
                </div>
            </div>
        </div>
    </nav>
    
    <main class="container mt-4">