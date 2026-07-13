<?php
include "header.php";
function getProducts($category, $mysqli) {
    $products = [];

    $stmt = $mysqli->prepare("SELECT * FROM product_details WHERE category = ? ORDER BY id DESC LIMIT 8");
    $stmt->bind_param("s", $category);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result && $result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            // decode JSON fields
            $row['images'] = json_decode($row['images_json'], true) ?? [];
            $row['colors'] = json_decode($row['colors_json'], true) ?? [];
            $row['sizes']  = json_decode($row['sizes_json'], true) ?? [];
            $products[] = $row;
        }
    }
    return $products;
}
 ?>
    <!-- Hero Slider start -->
    <div class="hero-slider-box">
        <div class="container-fluid">
            <div class="row">   
                <div class="col">
                    <div class="hero-slider hero-slider-one">
                        <div class="single-slide" style="background-image: url(assets/images/slider/handsome-bearded-man-expressing-confidence-touching-his-leather-jacket-looking-selfassured-white.jpg); margin-left:0px;">
                            <!-- Hero Content One Start -->
                            <div class="hero-content-one container">
                                <div class="row">
                                    <div class="col"> 
                                        <div class="slider-text-info text-black">   
                                            <h1 style="font-size:60px; font-weight:bolder;">Timeless Leather Style</h1>
                                            <h1 style="margin-left:10px;">for the Modern Gentleman</h1>
                                            <p style="margin-left:10px;">Crafted for style, built for confidence. Discover jackets that never go out of fashion. Designed to last, made for you.</p>
                                            <a href="shop.html" class="btn slider-btn uppercase"><span><i class="fa fa-plus"></i> Shop Now</span></a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <!-- Hero Content One End -->
                        </div>
                        <div class="single-slide" style="background-image: url(assets/images/banner/girl.jpg">
                            <!-- Hero Content One Start -->
                            <div class="hero-content-one container">
                                <div class="row">
                                    <div class="col"> 
                                        <div class="slider-text-info text-black">
                                            <h1 style="font-size:60px; font-weight:bolder;">Empower Your Style</h1>
                                            <h1 style="margin-left:5px;">with Elegance in Every Stitch</h1>
                                            <p style="margin-left:10px;">Crafted with precision and premium leather, our women’s jackets combine durability with sophistication.</p>
                                            <a href="shop.html" class="btn slider-btn uppercase"><span><i class="fa fa-plus"></i> SHOP NOW</span></a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <!-- Hero Content One End -->
                        </div>

                         <div class="single-slide" style="background-image: url(assets/images/banner/hand.jpg">
                            <!-- Hero Content One Start -->
                            <div class="hero-content-one container">
                                <div class="row">
                                    <div class="col"> 
                                        <div class="slider-text-info text-black">
                                            <h1 style="font-size:60px; font-weight:bolder;">Elegance in every grip</h1>
                                            <h1 style="margin-left:5px;">crafted to last</h1>
                                            <p style="margin-left:10px;">Crafted from premium leather, our gloves offer a perfect blend of durability and elegance.</p>
                                            <a href="shop.html" class="btn slider-btn uppercase"><span><i class="fa fa-plus"></i> SHOP NOW</span></a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <!-- Hero Content One End -->
                        </div>
                         <div class="single-slide" style="background-image: url(assets/images/logo/bagimg.jpg">
                            <!-- Hero Content One Start -->
                            <div class="hero-content-one container">
                                <div class="row">
                                    <div class="col"> 
                                        <div class="slider-text-info text-black">
                                            <h1 style="font-size:50px; font-weight:bolder;">The bag that defines</h1>
                                            <h1 style="margin-left:5px;"> your style with elegance</h1>
                                            <p style="margin-left:10px;">A bag that defines your style with elegance.
                                                Designed to carry essentials while adding timeless charm.</p>
                                            <a href="shop.html" class="btn slider-btn uppercase"><span><i class="fa fa-plus"></i> SHOP NOW</span></a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <!-- Hero Content One End -->
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Hero Slider end -->
    
    <div class="slider-bottom-inner">
        <!-- Banner area start -->
        <div class="banner-area " style="margin-top:100px;">
            <div class="container">
                <div class="row">
                    <div class="col">
                        <div class="banner-area-inner-tp">
                            <h1 style="font-weight:bolder;">Categories</h1>
                            <div class="row">
                    <div class="col-lg-4 col-md-4">
                        <!-- single-banner start -->
                        <div class="single-banner mt--30">
                            <a href="#">
                                <img src="assets/images/slider/baner1.jpg" alt="Custom Leather Men Jackets" style="width:100%; border-radius:10px;">
                                <p style="margin-top:10px; font-weight:500; text-align:center;">Custom Leather Men Jackets →</p>
                            </a>
                        </div>
                        <!-- single-banner end -->
                    </div>

                    <div class="col-lg-4 col-md-4">
                        <!-- single-banner start -->
                        <div class="single-banner mt--30">
                            <a href="#">
                                <img src="assets/images/slider/banner2.jpg" alt="Womens Jacket | Custom Leather Jackets" style="width:100%;height:200%; border-radius:10px;">
                                <p style="margin-top:10px; font-weight:500; text-align:center;">Womens Bags | Custom Leather  Bags →</p>
                            </a>
                        </div>
                        <!-- single-banner end -->
                    </div>

                    <div class="col-lg-4 col-md-4">
                        <!-- single-banner start -->
                        <div class="single-banner mt--30">
                            <a href="#">
                                <img src="assets/images/slider/banner3.jpg" alt="Bakshi T-Shirt" style="width:100%; height:325px; border-radius:10px;">
                                <p style="margin-top:10px; font-weight:500; text-align:center;">Gloves | Custom Gloves →</p>
                            </a>
                        </div>
                        <!-- single-banner end -->
                    </div>
                </div>

                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- Banner area end -->
                    </div>
                    
                    <!-- Our Services Area Start -->
                    <div class="our-services-area pt--60 pb--30">
                        <div class="container">
                            <div class="row">
                                <div class="col-lg-3 col-md-6">
                                    <!-- single-service-item start -->
                                    <div class="single-service-item">
                                        <div class="our-service-icon">
                                            <i class="fa fa-truck"></i>
                                        </div>
                                        <div class="our-service-info">
                                            <h3>Free Shipping</h3>
                                            <p>Free shipping on all US order or order above $200</p>
                                        </div>
                                    </div>
                                    <!-- single-service-item end -->
                                </div>
                                <div class="col-lg-3 col-md-6">
                                    <!-- single-service-item start -->
                                    <div class="single-service-item">
                                        <div class="our-service-icon">
                                            <i class="fa fa-support"></i>
                                        </div>
                                        <div class="our-service-info">
                                            <h3>Support 24/7</h3>
                                            <p>Contact us 24 hours a day, 7 days a week</p>
                                        </div>
                                    </div>
                                    <!-- single-service-item end -->
                                </div>
                                <div class="col-lg-3 col-md-6">
                                    <!-- single-service-item start -->
                                    <div class="single-service-item">
                                        <div class="our-service-icon">
                                            <i class="fa fa-undo"></i>
                                        </div>
                                        <div class="our-service-info">
                                            <h3>30 Days Return</h3>
                                            <p>Simply return it within 30 days for an exchange</p>
                                        </div>
                                    </div>
                                    <!-- single-service-item end -->
                                </div>
                                <div class="col-lg-3 col-md-6">
                                    <!-- single-service-item start -->
                                    <div class="single-service-item">
                                        <div class="our-service-icon">
                                            <i class="fa fa-credit-card"></i>
                                        </div>
                                        <div class="our-service-info">
                                            <h3>100% Payment Secure</h3>
                                            <p>We ensure secure payment with PEV</p>
                                        </div>
                                    </div>
                                    <!-- single-service-item end -->
                                </div>
                            </div>
                        </div>
        </div>
            <?php                     // ✅ fetch last 8 products of men_jacket
                $products = getProducts("men_jacket", $mysqli);
            ?>                
        <div class="product-area pb--30">
            <div class="container">
                <div class="row">
                <div class="col-lg-12">
                    <div class="section-title-two pt--60 border-t-one">
                    <h2>Men Jackets</h2>
                    </div>
                </div>
                </div>
                <div class="product-wrapper-tab-panel">
                <div class="tab-content">
                    <div class="tab-pane active" id="arrival">
                    <div class="row product-slider">

                        <?php if (!empty($products)): ?>
                        <?php foreach ($products as $product): 
                            $images   = $product['images'] ?? [];
                            $imageSrc = !empty($images) ? htmlspecialchars($images[0]) : 'assets/images/product/placeholder.png';
                            $title    = htmlspecialchars($product['title'] ?? 'Untitled');
                            $newPrice = htmlspecialchars((string)($product['new_price'] ?? ''));
                            $oldPrice = htmlspecialchars((string)($product['old_price'] ?? ''));
                            $id       = (int)($product['id'] ?? 0);
                        ?>
                        <div class="col-12">
                            <div class="single-product-wrap">
                            <div class="product-image">
                                <a href="product-details.php?id=<?=$id?>">
                                <img src="<?=$imageSrc?>" alt="">
                                </a>
                                <?php if ($oldPrice !== '' && $newPrice !== '' && floatval($oldPrice) > floatval($newPrice)): ?>
                                <span class="label-product label-sale">
                                    -<?= (int)round((1 - floatval($newPrice)/max(0.01, floatval($oldPrice))) * 100) ?>%
                                </span>
                                <?php endif; ?>
                                <div class="quick_view">
                                <a href="#" title="quick view" class="quick-view-btn" data-bs-toggle="modal" data-bs-target="#exampleModalCenter">
                                    <i class="fa fa-search"></i>
                                </a>
                                </div>
                            </div>
                            <div class="product-content">
                                <h3><a href="product-details.php?id=<?=$id?>"><?=$title?></a></h3>
                                <div class="price-box">
                                <?php if ($newPrice !== ''): ?>
                                    <span class="new-price">$<?=$newPrice?></span>
                                <?php endif; ?>
                                <?php if ($oldPrice !== ''): ?>
                                    <span class="old-price">$<?=$oldPrice?></span>
                                <?php endif; ?>
                                </div>
                                <div class="product-action">
                                <button 
                                    class="add-to-cart" 
                                    title="Add to cart"
                                    data-id="<?=$id?>"
                                    data-name="<?=htmlspecialchars($title)?>"
                                    data-price="<?=$newPrice?>"
                                    data-image="<?=$imageSrc?>">
                                    <i class="fa fa-plus"></i> Add to cart
                                </button>
                                <div class="star_content">
                                    <ul class="d-flex">
                                    <li><a class="star" href="#"><i class="fa fa-star"></i></a></li>
                                    <li><a class="star" href="#"><i class="fa fa-star"></i></a></li>
                                    <li><a class="star" href="#"><i class="fa fa-star"></i></a></li>
                                    <li><a class="star" href="#"><i class="fa fa-star"></i></a></li>
                                    <li><a class="star-o" href="#"><i class="fa fa-star-o"></i></a></li>
                                    </ul>
                                </div>
                                </div>
                            </div>
                            </div>
                        </div>
                        <?php endforeach; ?>
                        <?php else: ?>
                        <div class="col-12"><p>No products found in this category.</p></div>
                        <?php endif; ?>

                    </div>
                    
                    </div>
                </div>
                </div>
                <div style="text-align:center; margin-top:20px;">
                <a href="menjacket.php"><button style="background-color:black; color:white; padding:10px 20px; border:none; border-radius:5px; cursor:pointer;">
                    View All
                </button></a>
                </div>
            </div>
        </div>
        <?php                     // ✅ fetch last 8 products of men_jacket
                $products = getProducts("women_jacket", $mysqli);
            ?>                
        <div class="product-area pb--30">
            <div class="container">
                <div class="row">
                <div class="col-lg-12">
                    <div class="section-title-two pt--60 border-t-one">
                    <h2>Women Jackets</h2>
                    </div>
                </div>
                </div>
                <div class="product-wrapper-tab-panel">
                <div class="tab-content">
                    <div class="tab-pane active" id="arrival">
                    <div class="row product-slider">

                        <?php if (!empty($products)): ?>
                        <?php foreach ($products as $product): 
                            $images   = $product['images'] ?? [];
                            $imageSrc = !empty($images) ? htmlspecialchars($images[0]) : 'assets/images/product/placeholder.png';
                            $title    = htmlspecialchars($product['title'] ?? 'Untitled');
                            $newPrice = htmlspecialchars((string)($product['new_price'] ?? ''));
                            $oldPrice = htmlspecialchars((string)($product['old_price'] ?? ''));
                            $id       = (int)($product['id'] ?? 0);
                        ?>
                        <div class="col-12">
                            <div class="single-product-wrap">
                            <div class="product-image">
                                <a href="product-details.php?id=<?=$id?>">
                                <img src="<?=$imageSrc?>" alt="">
                                </a>
                                <?php if ($oldPrice !== '' && $newPrice !== '' && floatval($oldPrice) > floatval($newPrice)): ?>
                                <span class="label-product label-sale">
                                    -<?= (int)round((1 - floatval($newPrice)/max(0.01, floatval($oldPrice))) * 100) ?>%
                                </span>
                                <?php endif; ?>
                                <div class="quick_view">
                                <a href="#" title="quick view" class="quick-view-btn" data-bs-toggle="modal" data-bs-target="#exampleModalCenter">
                                    <i class="fa fa-search"></i>
                                </a>
                                </div>
                            </div>
                            <div class="product-content">
                                <h3><a href="product-details.php?id=<?=$id?>"><?=$title?></a></h3>
                                <div class="price-box">
                                <?php if ($newPrice !== ''): ?>
                                    <span class="new-price">$<?=$newPrice?></span>
                                <?php endif; ?>
                                <?php if ($oldPrice !== ''): ?>
                                    <span class="old-price">$<?=$oldPrice?></span>
                                <?php endif; ?>
                                </div>
                                <div class="product-action">
                                <button 
                                    class="add-to-cart" 
                                    title="Add to cart"
                                    data-id="<?=$id?>"
                                    data-name="<?=htmlspecialchars($title)?>"
                                    data-price="<?=$newPrice?>"
                                    data-image="<?=$imageSrc?>">
                                    <i class="fa fa-plus"></i> Add to cart
                                </button>

                                <div class="star_content">
                                    <ul class="d-flex">
                                    <li><a class="star" href="#"><i class="fa fa-star"></i></a></li>
                                    <li><a class="star" href="#"><i class="fa fa-star"></i></a></li>
                                    <li><a class="star" href="#"><i class="fa fa-star"></i></a></li>
                                    <li><a class="star" href="#"><i class="fa fa-star"></i></a></li>
                                    <li><a class="star-o" href="#"><i class="fa fa-star-o"></i></a></li>
                                    </ul>
                                </div>
                                </div>
                            </div>
                            </div>
                        </div>
                        <?php endforeach; ?>
                        <?php else: ?>
                        <div class="col-12"><p>No products found in this category.</p></div>
                        <?php endif; ?>

                    </div>
                    </div>
                </div>
                </div>
                <div style="text-align:center; margin-top:20px;">
                    <a href="womenjacket.php"><button style="background-color:black; color:white; padding:10px 20px; border:none; border-radius:5px; cursor:pointer;">
                        View All
                    </button></a>
                </div>
            </div>
        </div>
<!-- End Product Section -->
        <?php                     // ✅ fetch last 8 products of men_jacket
                $products = getProducts("gloves", $mysqli);
            ?>                
        <div class="product-area pb--30">
            <div class="container">
                <div class="row">
                <div class="col-lg-12">
                    <div class="section-title-two pt--60 border-t-one">
                    <h2>Gloves</h2>
                    </div>
                </div>
                </div>
                <div class="product-wrapper-tab-panel">
                <div class="tab-content">
                    <div class="tab-pane active" id="arrival">
                    <div class="row product-slider">

                        <?php if (!empty($products)): ?>
                        <?php foreach ($products as $product): 
                            $images   = $product['images'] ?? [];
                            $imageSrc = !empty($images) ? htmlspecialchars($images[0]) : 'assets/images/product/placeholder.png';
                            $title    = htmlspecialchars($product['title'] ?? 'Untitled');
                            $newPrice = htmlspecialchars((string)($product['new_price'] ?? ''));
                            $oldPrice = htmlspecialchars((string)($product['old_price'] ?? ''));
                            $id       = (int)($product['id'] ?? 0);
                        ?>
                        <div class="col-12">
                            <div class="single-product-wrap">
                            <div class="product-image">
                                <a href="product-details.php?id=<?=$id?>">
                                <img src="<?=$imageSrc?>" alt="">
                                </a>
                                <?php if ($oldPrice !== '' && $newPrice !== '' && floatval($oldPrice) > floatval($newPrice)): ?>
                                <span class="label-product label-sale">
                                    -<?= (int)round((1 - floatval($newPrice)/max(0.01, floatval($oldPrice))) * 100) ?>%
                                </span>
                                <?php endif; ?>
                                <div class="quick_view">
                                <a href="#" title="quick view" class="quick-view-btn" data-bs-toggle="modal" data-bs-target="#exampleModalCenter">
                                    <i class="fa fa-search"></i>
                                </a>
                                </div>
                            </div>
                            <div class="product-content">
                                <h3><a href="product-details.php?id=<?=$id?>"><?=$title?></a></h3>
                                <div class="price-box">
                                <?php if ($newPrice !== ''): ?>
                                    <span class="new-price">$<?=$newPrice?></span>
                                <?php endif; ?>
                                <?php if ($oldPrice !== ''): ?>
                                    <span class="old-price">$<?=$oldPrice?></span>
                                <?php endif; ?>
                                </div>
                                <div class="product-action">
                                <button 
                                    class="add-to-cart" 
                                    title="Add to cart"
                                    data-id="<?=$id?>"
                                    data-name="<?=htmlspecialchars($title)?>"
                                    data-price="<?=$newPrice?>"
                                    data-image="<?=$imageSrc?>">
                                    <i class="fa fa-plus"></i> Add to cart
                                </button>
                                <div class="star_content">
                                    <ul class="d-flex">
                                    <li><a class="star" href="#"><i class="fa fa-star"></i></a></li>
                                    <li><a class="star" href="#"><i class="fa fa-star"></i></a></li>
                                    <li><a class="star" href="#"><i class="fa fa-star"></i></a></li>
                                    <li><a class="star" href="#"><i class="fa fa-star"></i></a></li>
                                    <li><a class="star-o" href="#"><i class="fa fa-star-o"></i></a></li>
                                    </ul>
                                </div>
                                </div>
                            </div>
                            </div>
                        </div>
                        <?php endforeach; ?>
                        <?php else: ?>
                        <div class="col-12"><p>No products found in this category.</p></div>
                        <?php endif; ?>

                    </div>
                    </div>
                </div>
                </div>
                <div style="text-align:center; margin-top:20px;">
                    <a href="gloves.php"><button style="background-color:black; color:white; padding:10px 20px; border:none; border-radius:5px; cursor:pointer;">
                        View All
                    </button></a>
                </div>
            </div>
        </div>
        <?php                     // ✅ fetch last 8 products of men_jacket
                $products = getProducts("bags", $mysqli);
            ?>                
        <div class="product-area pb--30">
            <div class="container">
                <div class="row">
                <div class="col-lg-12">
                    <div class="section-title-two pt--60 border-t-one">
                    <h2><Bags></Bags></h2>
                    </div>
                </div>
                </div>
                <div class="product-wrapper-tab-panel">
                <div class="tab-content">
                    <div class="tab-pane active" id="arrival">
                    <div class="row product-slider">

                        <?php if (!empty($products)): ?>
                        <?php foreach ($products as $product): 
                            $images   = $product['images'] ?? [];
                            $imageSrc = !empty($images) ? htmlspecialchars($images[0]) : 'assets/images/product/placeholder.png';
                            $title    = htmlspecialchars($product['title'] ?? 'Untitled');
                            $newPrice = htmlspecialchars((string)($product['new_price'] ?? ''));
                            $oldPrice = htmlspecialchars((string)($product['old_price'] ?? ''));
                            $id       = (int)($product['id'] ?? 0);
                        ?>
                        <div class="col-12">
                            <div class="single-product-wrap">
                            <div class="product-image">
                                <a href="product-details.php?id=<?=$id?>">
                                <img src="<?=$imageSrc?>" alt="">
                                </a>
                                <?php if ($oldPrice !== '' && $newPrice !== '' && floatval($oldPrice) > floatval($newPrice)): ?>
                                <span class="label-product label-sale">
                                    -<?= (int)round((1 - floatval($newPrice)/max(0.01, floatval($oldPrice))) * 100) ?>%
                                </span>
                                <?php endif; ?>
                                <div class="quick_view">
                                <a href="#" title="quick view" class="quick-view-btn" data-bs-toggle="modal" data-bs-target="#exampleModalCenter">
                                    <i class="fa fa-search"></i>
                                </a>
                                </div>
                            </div>
                            <div class="product-content">
                                <h3><a href="product-details.php?id=<?=$id?>"><?=$title?></a></h3>
                                <div class="price-box">
                                <?php if ($newPrice !== ''): ?>
                                    <span class="new-price">$<?=$newPrice?></span>
                                <?php endif; ?>
                                <?php if ($oldPrice !== ''): ?>
                                    <span class="old-price">$<?=$oldPrice?></span>
                                <?php endif; ?>
                                </div>
                                <div class="product-action">
                                <button 
                                    class="add-to-cart" 
                                    title="Add to cart"
                                    data-id="<?=$id?>"
                                    data-name="<?=htmlspecialchars($title)?>"
                                    data-price="<?=$newPrice?>"
                                    data-image="<?=$imageSrc?>">
                                    <i class="fa fa-plus"></i> Add to cart
                                </button>
                                <div class="star_content">
                                    <ul class="d-flex">
                                    <li><a class="star" href="#"><i class="fa fa-star"></i></a></li>
                                    <li><a class="star" href="#"><i class="fa fa-star"></i></a></li>
                                    <li><a class="star" href="#"><i class="fa fa-star"></i></a></li>
                                    <li><a class="star" href="#"><i class="fa fa-star"></i></a></li>
                                    <li><a class="star-o" href="#"><i class="fa fa-star-o"></i></a></li>
                                    </ul>
                                </div>
                                </div>
                            </div>
                            </div>
                        </div>
                        <?php endforeach; ?>
                        <?php else: ?>
                        <div class="col-12"><p>No products found in this category.</p></div>
                        <?php endif; ?>

                    </div>
                    </div>
                </div>
                </div>
                <div style="text-align:center; margin-top:20px;">
                <a href="bags.php"><button style="background-color:black; color:white; padding:10px 20px; border:none; border-radius:5px; cursor:pointer;">
                    View All
                </button></a>
                </div>
            </div>
        </div>


    <!-- Our Brand Area Start -->
   
    
    <!-- Client Testimonials Area Start -->
    <div class="client-testimonials-area testimonials-bg section-ptb">
        <div class="container">
           <div class="row">
                <div class="col-lg-12">
                    <!-- section-title start -->
                    <div class="section-title section-bg-2">
                        <h2>Client Testimonials</h2>
                        <p>What they say</p>
                    </div>
                    <!-- section-title end -->
                </div>
            </div>
            <div class="row">
                <div class="col-lg-7 m-auto">
                    <div class="testimonial-slider">
                        <!-- testimonial-content start -->
                        <div class="testimonial-content text-center">
                            <p class="des_testimonial">Claritas est etiam processus dynamicus, qui sequitur mutationem consuetudium lectorum. Mirum est notare quam littera gothica, quam nunc putamus parum claram.</p>
                            <div class="content_author">
                                <div class="author-image">
                                    <img src="assets/images/comment/com-author.png" alt="">
                                </div>
                            </div>
                            <p class="des_namepost">orando BLoom</p>
                        </div>
                        <!-- testimonial-content end -->
                        <!-- testimonial-content start -->
                        <div class="testimonial-content text-center">
                            <p class="des_testimonial">Claritas est etiam processus dynamicus, qui sequitur mutationem consuetudium lectorum. Mirum est notare quam littera gothica, quam nunc putamus parum claram.</p>
                            <div class="content_author">
                                <div class="author-image">
                                    <img src="assets/images/comment/com-author.png" alt="">
                                </div>
                            </div>
                            <p class="des_namepost">orando BLoom</p>
                        </div>
                        <!-- testimonial-content end -->
                        <!-- testimonial-content start -->
                        <div class="testimonial-content text-center">
                            <p class="des_testimonial">Claritas est etiam processus dynamicus, qui sequitur mutationem consuetudium lectorum. Mirum est notare quam littera gothica, quam nunc putamus parum claram.</p>
                            <div class="content_author">
                                <div class="author-image">
                                    <img src="assets/images/comment/com-author.png" alt="">
                                </div>
                            </div>
                            <p class="des_namepost">orando BLoom</p>
                        </div>
                        <!-- testimonial-content start -->
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Client Testimonials Area End -->
    
   <?php include 'footer.php'; ?>
    <!-- Modal Algemeen Uitgelicht start -->
    <div class="modal fade modal-wrapper" id="exampleModalCenter" >
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content">
                <div class="modal-body">
                    <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                    <div class="modal-inner-area row">
                        <div class="col-lg-5 col-md-6 col-sm-6">
                           <!-- Product Details Left -->
                            <div class="product-details-left">
                                <div class="product-details-images slider-navigation-1">
                                    <div class="lg-image">
                                        <img src="assets/images/product/1.jpg" alt="product image">
                                    </div>
                                    <div class="lg-image">
                                        <img src="assets/images/product/2.jpg" alt="product image">
                                    </div>
                                    <div class="lg-image">
                                        <img src="assets/images/product/3.jpg" alt="product image">
                                    </div>
                                    <div class="lg-image">
                                        <img src="assets/images/product/5.jpg" alt="product image">
                                    </div>
                                </div>
                                <div class="product-details-thumbs slider-thumbs-1">										
                                    <div class="sm-image"><img src="assets/images/product/1.jpg" alt="product image thumb"></div>
                                    <div class="sm-image"><img src="assets/images/product/2.jpg" alt="product image thumb"></div>
                                    <div class="sm-image"><img src="assets/images/product/3.jpg" alt="product image thumb"></div>
                                    <div class="sm-image"><img src="assets/images/product/4.jpg" alt="product image thumb"></div>
                                </div>
                            </div>
                            <!--// Product Details Left -->
                        </div>

                        <div class="col-lg-7 col-md-6 col-sm-6">
  <div class="product-details-view-content">
    <div class="product-info">
      <h2 class="product-name">Healthy Melt</h2>
      <div class="price-box">
        <span class="old-price">$70.00</span>
        <span class="new-price" data-price="76"> $76.00</span>
        <span class="discount discount-percentage">Save 5%</span>
      </div>
      <p>100% cotton double printed dress...</p>

      <div class="product-variants">
        <div class="produt-variants-size">
          <label>Size</label>
          <select class="form-control-select product-size">
            <option value="S" selected>S</option>
            <option value="M">M</option>
            <option value="L">L</option>
          </select>
        </div>
        <div class="produt-variants-color">
          <label>Color</label>
          <ul class="color-list">
            <li><a href="#" data-color="Orange" class="orange-color active"></a></li>
            <li><a href="#" data-color="Pastel" class="paste-color"></a></li>
          </ul>
        </div>
      </div>

      <div class="single-add-to-cart">
        <form action="#" class="cart-quantity">
          <div class="quantity">
            <label>Quantity</label>
            <div class="cart-plus-minus">
              <input class="cart-plus-minus-box product-qty" value="1" type="text">
              <div class="dec qtybutton"><i class="fa fa-angle-down"></i></div>
              <div class="inc qtybutton"><i class="fa fa-angle-up"></i></div>
            </div>
          </div>
          <button class="add-to-cart" type="button">Add to cart</button>
        </form>
      </div>
    </div>
  </div>
</div>

                            </div>
                        </div>
                    </div>
                </div>
            </div>


<!-- Popper JS -->
<script src="assets/js/popper.min.js"></script>
<!-- Bootstrap JS -->
<script src="assets/js/bootstrap.min.js"></script>
<!-- Plugins JS -->
<script src="assets/js/plugins.js"></script>
<!-- Ajax Mail -->
<script src="assets/js/ajax-mail.js"></script>
<!-- Main JS -->
<script src="assets/js/main.js"></script>

`
</body>



</html>