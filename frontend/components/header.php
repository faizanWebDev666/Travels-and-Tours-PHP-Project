<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Travels Tours</title>
    <meta name="description" content="DreamsTour - Premium Bootstrap 5 travel booking template for agencies and platforms. Features flight, hotel, tour reservations, and holiday packages.">
    <meta name="keywords" content="travel booking, tour booking, Bootstrap 5, DreamsTour, hotel booking, flight booking, holiday packages, travel agency, booking system, responsive template">
    <meta name="author" content="Dreams Technologies">
    <meta name="robots" content="index, follow">
    
    <link rel="apple-touch-icon" sizes="180x180" href="/PHP_Project/frontend/assets/img/apple-touch-icon.png">
    <link rel="icon" href="/PHP_Project/frontend/assets/img/favicon.png" type="image/x-icon">
    <link rel="shortcut icon" href="/PHP_Project/frontend/assets/img/favicon.png" type="image/x-icon">
    
    <script src="/PHP_Project/frontend/assets/js/theme-script.js" type="1ee8359ba771f828137123b5-text/javascript"></script>
    
    <link rel="stylesheet" href="/PHP_Project/frontend/assets/css/animate.css">
    <link rel="stylesheet" href="/PHP_Project/frontend/assets/css/bootstrap.min.css">
    <link rel="stylesheet" href="/PHP_Project/frontend/assets/css/meanmenu.css">
    <link rel="stylesheet" href="/PHP_Project/frontend/assets/plugins/tabler-icons/tabler-icons.css">
    <link rel="stylesheet" href="/PHP_Project/frontend/assets/plugins/fontawesome/css/fontawesome.min.css">
    <link rel="stylesheet" href="/PHP_Project/frontend/assets/plugins/fontawesome/css/all.min.css">
    <link rel="stylesheet" href="/PHP_Project/frontend/assets/plugins/fancybox/jquery.fancybox.min.css">
    <link rel="stylesheet" href="/PHP_Project/frontend/assets/plugins/owlcarousel/owl.carousel.min.css">
    <link rel="stylesheet" href="/PHP_Project/frontend/assets/css/iconsax.css">
    <link rel="stylesheet" href="/PHP_Project/frontend/assets/css/bootstrap-datetimepicker.min.css">
    <link rel="stylesheet" href="/PHP_Project/frontend/assets/css/style.css">
    
    <style>
        /* Advanced Header Enhancements */
        .main-header-four {
            background: linear-gradient(135deg, #1a237e 0%, #283593 50%, #3949ab 100%);
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
            position: relative;
            overflow: hidden;
        }
        
        .main-header-four::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 1px;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.3), transparent);
        }
        
        .header-top-six {
            padding: 12px 0;
            background: rgba(255, 255, 255, 0.95) !important;
            backdrop-filter: blur(10px);
            border-bottom: 1px solid rgba(0, 0, 0, 0.05);
        }
        
        .header-six {
            padding: 0;
            background: transparent;
        }
        
        .header-top-six p {
            color: #333 !important;
            font-weight: 500;
            margin-bottom: 0;
        }
        
        .header-top-six p i {
            color: #3949ab;
        }
        
        .navbar-logo .logo {
            height: 40px;
            transition: all 0.3s ease;
        }
        
        .navbar-logo .logo:hover {
            transform: scale(1.05);
        }
        
        .dropdown-toggle {
            color: #333 !important;
            font-weight: 500;
            padding: 8px 15px;
            border-radius: 8px;
            background: #f8f9fa;
            border: 1px solid #e0e0e0;
            transition: all 0.3s ease;
        }
        
        .dropdown-toggle:hover {
            background: #3949ab;
            color: white !important;
            border-color: #3949ab;
        }
        
        .theme-toggle {
            color: #666;
            font-size: 18px;
            padding: 8px;
            border-radius: 8px;
            background: #f8f9fa;
            display: inline-block;
            transition: all 0.3s ease;
        }
        
        .theme-toggle:hover {
            background: #3949ab;
            color: white;
            transform: rotate(15deg);
        }
        
        .fav-dropdown a {
            color: #666;
            font-size: 18px;
            padding: 8px;
            border-radius: 8px;
            background: #f8f9fa;
            display: inline-block;
            transition: all 0.3s ease;
        }
        
        .fav-dropdown a:hover {
            background: #3949ab;
            color: white;
        }
        
        .count-icon {
            font-size: 10px;
            padding: 3px 6px;
            border-radius: 50%;
            position: absolute;
            top: -5px;
            right: -5px;
        }
        
        .btn-dark {
            background: linear-gradient(135deg, #3949ab 0%, #283593 100%);
            border: none;
            border-radius: 8px;
            padding: 10px 20px;
            font-weight: 600;
            letter-spacing: 0.5px;
            transition: all 0.3s ease;
            box-shadow: 0 4px 15px rgba(57, 73, 171, 0.2);
        }
        
        .btn-dark:hover {
            background: linear-gradient(135deg, #283593 0%, #1a237e 100%);
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(57, 73, 171, 0.3);
        }
        
        .main-nav > li > a {
            color: white !important;
            font-weight: 600;
            padding: 20px 25px !important;
            position: relative;
            transition: all 0.3s ease;
        }
        
        .main-nav > li > a::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 50%;
            width: 0;
            height: 3px;
            background: white;
            transition: all 0.3s ease;
            transform: translateX(-50%);
            border-radius: 2px;
        }
        
        .main-nav > li:hover > a::after {
            width: 100%;
        }
        
        .main-nav > li.active > a::after {
            width: 100%;
            background: #4CAF50;
        }
        
        .submenu {
            background: white;
            border-radius: 12px;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.1);
            border: 1px solid rgba(0, 0, 0, 0.05);
            padding: 20px;
            animation: fadeIn 0.3s ease;
        }
        
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }
        
        .single-demo {
            border-radius: 10px;
            overflow: hidden;
            transition: all 0.3s ease;
            border: 1px solid #e0e0e0;
        }
        
        .single-demo:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
        }
        
        .single-demo.active {
            border: 2px solid #3949ab;
        }
        
        .demo-img img {
            transition: transform 0.5s ease;
        }
        
        .single-demo:hover .demo-img img {
            transform: scale(1.05);
        }
        
        .demo-info a {
            color: #333;
            font-weight: 600;
            padding: 15px;
            display: block;
            text-align: center;
            transition: all 0.3s ease;
        }
        
        .demo-info a:hover {
            color: #3949ab;
        }
        
        .offcanvas-info {
            background: linear-gradient(135deg, #1a237e 0%, #283593 100%);
        }
        
        .offcanvas-close {
            color: white;
            font-size: 24px;
            cursor: pointer;
            transition: all 0.3s ease;
        }
        
        .offcanvas-close:hover {
            color: #4CAF50;
            transform: rotate(90deg);
        }
        
        .wishlist-info {
            padding: 15px;
            background: rgba(255, 255, 255, 0.1);
            border-radius: 10px;
            color: white;
        }
        
        .mobile-menu {
            border-top: 1px solid rgba(255, 255, 255, 0.1);
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        }
        
        .header-dropdown .dropdown-toggle {
            width: 100%;
            text-align: left;
            background: white;
        }
        
        /* Responsive Enhancements */
        @media (max-width: 768px) {
            .header-top-six {
                padding: 8px 0;
            }
            
            .navbar-logo .logo {
                height: 35px;
            }
            
            .main-nav > li > a {
                padding: 15px 20px !important;
            }
        }
    </style>
</head>

<body>
    <div class="main-header main-header-four">
        <div class="header-topbar header-top-six text-center bg-transparent">
            <div class="container">
                <div class="d-flex align-items-center justify-content-between flex-wrap">
                    <div class="d-flex align-items-center flex-wrap">
                        <p class="d-flex align-items-center fs-14 mb-2 me-3">
                            <i class="isax isax-call5 me-2"></i>Toll Free: +1 56565 56594
                        </p>
                        <p class="mb-2 d-flex align-items-center fs-14">
                            <i class="isax isax-message-text-15 me-2"></i>Email: 
                            <a href="https://dreamstour.dreamstechnologies.com/cdn-cgi/l/email-protection" class="__cf_email__" data-cfemail="9af3f4fcf5daffe2fbf7eaf6ffb4f9f5f7">[email&#160;protected]</a>
                        </p>
                    </div>
                    <div class="navbar-logo mb-2">
                        <a class="logo-dark header-logo" href="index.html">
                            <img src="/PHP_Project/frontend/assets/img/logo.png" class="logo" alt="Logo">
                        </a>
                        <a class="logo-white header-logo" href="index.html">
                            <img src="/PHP_Project/frontend/assets/img/logo.svg" class="logo" alt="Logo">
                        </a>
                    </div>
                    <div class="d-flex align-items-center">
                        <div class="dropdown mb-2 me-3">
                            <a href="#" class="dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false">USD</a>
                            <ul class="dropdown-menu p-2 mt-2">
                                <li><a class="dropdown-item rounded" href="#">USD</a></li>
                                <li><a class="dropdown-item rounded" href="#">YEN</a></li>
                                <li><a class="dropdown-item rounded" href="#">EURO</a></li>
                            </ul>
                        </div>
                        <div class="me-3 mb-2">
                            <a href="#" id="dark-mode-toggle" class="theme-toggle">
                                <i class="isax isax-moon"></i>
                            </a>
                            <a href="#" id="light-mode-toggle" class="theme-toggle">
                                <i class="isax isax-sun-1"></i>
                            </a>
                        </div>
                        <div class="fav-dropdown mb-2 me-3">
                            <a href="wishlist.html" class="position-relative">
                                <i class="isax isax-heart"></i><span class="count-icon bg-secondary text-gray-9">0</span>
                            </a>
                        </div>
                        <div>
                            <a href="signin.php" class="text-white btn btn-dark w-100 mb-2" data-bs-toggle="modal" data-bs-target="#login-modal">Sign In</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <header class="header-six">
            <div class="container">
                <div class="offcanvas-info">
                    <div class="offcanvas-wrap">
                        <div class="offcanvas-detail">
                            <div class="offcanvas-head">
                                <div class="d-flex justify-content-between align-items-center mb-3">
                                    <a href="index.html" class="black-logo-responsive">
                                        <img src="/PHP_Project/frontend/assets/img/logo-dark.svg" alt="logo-img">
                                    </a>
                                    <a href="index.html" class="white-logo-responsive">
                                        <img src="/PHP_Project/frontend/assets/img/logo.svg" alt="logo-img">
                                    </a>
                                    <div class="offcanvas-close">
                                        <i class="ti ti-x"></i>
                                    </div>
                                </div>
                                <div class="wishlist-info d-flex justify-content-between align-items-center">
                                    <h6 class="fs-16 fw-medium">Wishlist</h6>
                                    <div class="d-flex align-items-center">
                                        <div class="fav-dropdown">
                                            <a href="wishlist.html" class="position-relative">
                                                <i class="isax isax-heart"></i><span class="count-icon bg-secondary text-gray-9">0</span>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="mobile-menu fix mb-3"></div>
                            <div class="offcanvas__contact">
                                <div class="mt-4">
                                    <div class="header-dropdown d-flex flex-fill">
                                        <div class="w-100">
                                            <div class="dropdown">
                                                <a href="#" class="dropdown-toggle bg-white border d-block" data-bs-toggle="dropdown" aria-expanded="false">USD</a>
                                                <ul class="dropdown-menu p-2">
                                                    <li><a class="dropdown-item rounded" href="#">USD</a></li>
                                                    <li><a class="dropdown-item rounded" href="#">YEN</a></li>
                                                    <li><a class="dropdown-item rounded" href="#">EURO</a></li>
                                                </ul>
                                            </div>
                                        </div>
                                    </div>
                                    <div>
                                        <a href="#" class="text-white btn btn-dark w-100 mb-3" data-bs-toggle="modal" data-bs-target="#login-modal">Sign In</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="offcanvas-overlay"></div>
                <div class="header-nav">
                    <div class="main-menu-wrapper">
                        <div class="navbar-logo">
                            <a class="logo-white header-logo" href="index.html">
                                <img src="/PHP_Project/frontend/assets/img/logo.svg" class="logo" alt="Logo">
                            </a>
                        </div>
                        <nav id="mobile-menu">
                            <ul class="main-nav">
                                <li class="has-submenu megamenu active">
                                    <a href="#">Home<i class="fa-angle-down"></i></a>
                                    <ul class="submenu mega-submenu">
                                        <li>
                                            <div class="megamenu-wrapper">
                                                <div class="d-none d-lg-flex align-items-center justify-content-between flex-wrap">
                                                    <h6 class="mb-3">Home Pages</h6>
                                                    <a href="#" class="btn btn-dark btn-md mb-3 text-white d-inline-block w-auto">Purchase Template</a>
                                                </div>
                                                <div class="row g-lg-4">
                                                    <div class="col-lg-2">
                                                        <div class="single-demo">
                                                            <div class="demo-img">
                                                                <a href="index.html"><img src="/PHP_Project/frontend/assets/img/menu/home-01.jpg" class="img-fluid" alt="img"></a>
                                                            </div>
                                                            <div class="demo-info">
                                                                <a href="index.html">All Bookings</a>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="col-lg-2">
                                                        <div class="single-demo">
                                                            <div class="demo-img">
                                                                <a href="index-2.html"><img src="/PHP_Project/frontend/assets/img/menu/home-02.jpg" class="img-fluid" alt="img"></a>
                                                            </div>
                                                            <div class="demo-info">
                                                                <a href="index-2.html">Hotels</a>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="col-lg-2">
                                                        <div class="single-demo">
                                                            <div class="demo-img">
                                                                <a href="index-3.html"><img src="/PHP_Project/frontend/assets/img/menu/home-03.jpg" class="img-fluid" alt="img"></a>
                                                            </div>
                                                            <div class="demo-info">
                                                                <a href="index-3.html">Cars</a>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="col-lg-2">
                                                        <div class="single-demo">
                                                            <div class="demo-img">
                                                                <a href="index-4.html"><img src="/PHP_Project/frontend/assets/img/menu/home-04.jpg" class="img-fluid" alt="img"></a>
                                                            </div>
                                                            <div class="demo-info">
                                                                <a href="index-4.html">Flight</a>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="col-lg-2">
                                                        <div class="single-demo">
                                                            <div class="demo-img">
                                                                <a href="index-5.html"><img src="/PHP_Project/frontend/assets/img/menu/home-05.jpg" class="img-fluid" alt="img"></a>
                                                            </div>
                                                            <div class="demo-info">
                                                                <a href="index-5.html">Cruise</a>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="col-lg-2">
                                                        <div class="single-demo active">
                                                            <div class="demo-img">
                                                                <a href="index-6.html"><img src="/PHP_Project/frontend/assets/img/menu/home-06.jpg" class="img-fluid" alt="img"></a>
                                                            </div>
                                                            <div class="demo-info">
                                                                <a href="tour-list.php">Tours</a>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="col-lg-2">
                                                        <div class="single-demo">
                                                            <div class="demo-img">
                                                                <a href="index-7.html"><img src="/PHP_Project/frontend/assets/img/menu/home-07.jpg" class="img-fluid" alt="img"></a>
                                                            </div>
                                                            <div class="demo-info">
                                                                <a href="index-7.html">Bus</a>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </li>
                                    </ul>
                                </li>
                                <li class="has-submenu mega-innermenu">
                                    <a href="#">Flight<i class="fa-angle-down"></i></a>
                                </li>
                                <li class="has-submenu mega-innermenu">
                                    <a href="#">Hotel<i class="fa-angle-down"></i></a>
                                </li>
                                <li class="has-submenu mega-innermenu">
                                    <a href="#">Car<i class="fa-angle-down"></i></a>
                                </li>
                                <li class="has-submenu mega-innermenu">
                                    <a href="#">Cruise<i class="fa-angle-down"></i></a>
                                </li>
                                <li class="has-submenu mega-innermenu">
                                    <a href="tour-list.php">Tour<i class="fa-angle-down"></i></a>
                                </li>
                                <li class="has-submenu mega-innermenu">
                                    <a href="#">Bus<i class="fa-angle-down"></i></a>
                                </li>
                                <li class="has-submenu mega-innermenu">
                                    <a href="#">Pages<i class="fa-angle-down"></i></a>
                                </li>
                            </ul>
                        </nav>
                    </div>
                </div>
            </div>
        </header>
    </div>
