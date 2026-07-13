<?php
session_start();
include 'config.php';

// Cart functionality is now handled by JavaScript
?>


<!doctype html>
<html class="no-js" lang="zxx">

<head>
    <meta charset="utf-8">
    <meta http-equiv="x-ua-compatible" content="ie=edge">
    <title>Boyka — Premium Leather Goods</title>
    <meta name="description" content="">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <!-- Favicon -->
    <link rel="shortcut icon" type="image/x-icon" href="assets/images/favicon.ico">
    
    <!-- CSS 
    ========================= -->
   
    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="assets/css/bootstrap.min.css">
    
    <!-- Font CSS -->
    <link rel="stylesheet" href="assets/css/font-awesome.min.css">
    
    <!-- Plugins CSS -->
    <link rel="stylesheet" href="assets/css/plugins.css">
    
    <!-- Main Style CSS -->
    <link rel="stylesheet" href="assets/css/style.css">
    
    <!-- Modernizer JS -->
    <script src="assets/js/vendor/modernizr-2.8.3.min.js"></script>
</head>

<body>
<style>
    .btn-outline-secondary {
    color: #333;
    border-color: #ccc;
    background-color: #f9f9f9;
}

.btn-outline-secondary:hover {
    background-color: #555;
    color: #fff;
    border-color: #555;
}

.btn-danger i {
    color: white;
}

.my-own:hover {
    background-color: #555;
    color: #fff;
    border-color: #555;
}

    .mini-cart-content {
  list-style: none;
  padding: 0;
  margin: 0;
  max-height: 220px;
  overflow-y: auto;
  scrollbar-width: thin;
}

.mini-cart-content::-webkit-scrollbar {
  width: 6px;
}
.mini-cart-content::-webkit-scrollbar-thumb {
  background: #aaa;
  border-radius: 5px;
}
.mini-cart-content::-webkit-scrollbar-thumb:hover {
  background: #777;
}
.dropdown-menu.mini-cart-wrap {
    display: none;
    position: absolute;
    right: 0;
    top: 100%;
    background: white;
    border: 1px solid #ddd;
    box-shadow: 0 4px 8px rgba(0,0,0,0.1);
    z-index: 1000;
    min-width: 300px;
    padding: 10px;
}

.dropdown-menu.mini-cart-wrap.show {
    display: block;
}

.btn-group {
    position: relative;
}

</style>
<!-- Main Wrapper Start -->
<div class="main-wrapper position-sticky">
    <!-- header-area start -->
    <div class="header-area">
        <!-- header-top start -->
        <div class="header-top bg-black">
            <div class="container">
                <div class="row">
                    <div class="col-lg-8 order-2 order-lg-1">
                        <div class="top-left-wrap">
                            <ul class="phone-email-wrap">
                                <li><i class="fa fa-phone"></i> +1 (555) 000-0000</li>
                                <li><i class="fa fa-envelope-open-o"></i> contact@example.com</li>
                            </ul>
                            <ul class="link-top">
                                <li><a href="#" title="twitter"><i class="fa fa-twitter"></i></a></li>
                                <li><a href="#" title="Rss"><i class="fa fa-rss"></i></a></li>
                                <li><a href="#" title="Google"><i class="fa fa-google-plus"></i></a></li>
                                <li><a href="#" title="Facebook"><i class="fa fa-facebook"></i></a></li>
                                <li><a href="#" title="Youtube"><i class="fa fa-youtube"></i></a></li>
                                <li><a href="#" title="Instagram"><i class="fa fa-instagram"></i></a></li>
                            </ul>
                        </div>
                    </div>
                    <div class="col-lg-4 order-1 order-lg-2">
                        <div class="top-selector-wrapper">
                            <ul class="single-top-selector">
                                <!-- Currency Start -->
                                <li class="currency list-inline-item">
                                    <div class="btn-group">
                                        <button class="dropdown-toggle"> USD $ <i class="fa fa-angle-down"></i></button>
                                        <div class="dropdown-menu">
                                            <ul>
                                               <li><a href="#">Euro €</a></li>
                                               <li><a href="#" class="current">USD $</a></li>
                                            </ul>
                                        </div>
                                    </div>
                                </li>
                                <!-- Currency End -->
                                <!-- Language Start -->
                                <!-- <li class="language list-inline-item">
                                    <div class="btn-group">
                                        <button class="dropdown-toggle"><img src="assets/images/icon/la-1.jpg" alt="">  English <i class="fa fa-angle-down"></i></button>
                                        <div class="dropdown-menu">
                                            <ul>
                                               <li><a href="#"><img src="assets/images/icon/la-1.jpg" alt=""> English</a></li>
                                                <li><a href="#"><img src="assets/images/icon/la-2.jpg" alt=""> Français</a></li>
                                            </ul>
                                        </div>
                                    </div>
                                </li> -->
                                <!-- Language End -->
                                <!-- Sanguage Start -->
                                <li class="setting-top list-inline-item">
                                    <div class="btn-group">
                                        <button class="dropdown-toggle"><i class="fa fa-user-circle-o"></i> Setting <i class="fa fa-angle-down"></i></button>
                                        <div class="dropdown-menu">
                                            <ul>
                                                <li><a href="my-account.php">My account</a></li>
                                                <li><a href="order_history.php">Order History</a></li>
                                                <li><a href="checkout.php">Checkout</a></li>
                                                <li><a href="login-register.php">Sign in</a></li>
                                            </ul>
                                        </div>
                                    </div>
                                </li>
                                <!-- Sanguage End -->
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- Header-top end -->
        <!-- Header-bottom start -->
<div id="headerBottom" class="header-bottom-area" 
     style="width:100%; background:#fcf7f7; margin-bottom:1px; ">
    <div class="container">
        <div class="row">
            <div class="col-lg-1 col-2">
                <!-- logo start -->
                <div>
                    <a href="index.html"><img style="margin-top:2px;" src="assets/images/logo/logob.png" alt=""></a>
                </div>
                <!-- logo end -->
            </div>
            <div class="col-lg-7 d-none d-lg-block">
                <!-- main-menu-area start -->
                <div class="main-menu-area" >
                    <nav class="main-navigation">
                        <ul>
                            <li class="active"><a href="index.php">Home</a></li>
                            <li><a href="menjacket.php">Jackets <i class="fa fa-angle-down"></i></a>
                                <ul class="mega-menu" style="width:max-content;">
                                    <li style="width:max-content;">
                                        <ul>
                                            <li><a href="menjacket.php">Men's Jackets</a></li>
                                            <li><a href="womenjacket.php">Women's Jackets</a></li>
                                        </ul>
                                    </li>
                                </ul>
                            </li>
                            <li><a href="bags.php">Bags</a></li>
                            <li><a href="gloves.php">Gloves</a></li>
                            <li><a href="customize.php">Customized Jackets</a></li>

                            <li><a href="about.php">About</a></li>
                            <li><a href="contact-us.php">Contact us</a></li>
                        </ul>
                    </nav>
                </div>
                <!-- main-menu-area end -->
            </div>
            <div class="col-lg-3 col-8">
                <div class="header-bottom-right" >
                    <div class="block-search">
                        <div class="trigger-search"><i class="fa fa-search"></i> <span>Search</span></div>
                        <div class="search-box main-search-active">
                            <form action="#" class="search-box-inner">
                                <input type="text" placeholder="Search our catalog">
                                <button class="search-btn" type="submit"><i class="fa fa-search"></i></button>
                            </form>
                        </div>
                    </div>
                    <div class="shoping-cart">
                        <div class="btn-group">
                            <!-- Mini Cart Button start -->
                            <!-- <button class="dropdown-toggle"><i class="fa fa-shopping-cart"></i> Cart (2)</button> -->
                           <button id="cart-btn" class="dropdown-toggle">
                            <i class="fa fa-shopping-cart"></i> Cart (0)
                            </button>
                            <!-- Mini Cart button end -->

                            <!-- Mini Cart wrap start -->
                            <div class="dropdown-menu mini-cart-wrap">
                                <div class="shopping-cart-content" id="mini-cart-container">
                                    <p class="text-center p-3">🛒 Your cart is empty</p>
                                </div>
                            </div>
                            <!-- Mini Cart wrap End -->
                        </div>
                    </div>
                </div>
            </div>
            <div class="col">
                <!-- mobile-menu start -->
                <div class="mobile-menu d-block d-lg-none"></div>
                <!-- mobile-menu end -->
            </div>
        </div>
    </div>
</div>

<!-- Header-bottom end -->

    </div>

<!-- JS -->
<script src="assets/js/vendor/jquery-3.5.1.min.js"></script>

