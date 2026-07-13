<?php
require_once __DIR__ . '/config.php';

$productId = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$product   = null;
$images    = [];
$sizes     = [];
$colors    = [];
$fabrics   = [];
$products  = []; // other products array

if ($productId > 0) {
    // Get current product
    $stmt = $mysqli->prepare('SELECT * FROM product_details WHERE id = ? LIMIT 1');
    if ($stmt) {
        $stmt->bind_param('i', $productId);
        $stmt->execute();
        $res = $stmt->get_result();
        $product = $res ? $res->fetch_assoc() : null;
        $stmt->close();
    }

    if ($product) {
        $images  = json_decode($product['images_json'] ?? '[]', true) ?: [];
        $sizes   = json_decode($product['sizes_json'] ?? '[]', true) ?: [];
        $colors  = json_decode($product['colors_json'] ?? '[]', true) ?: [];
        $fabrics = json_decode($product['fabric'] ?? '[]', true) ?: [];

        $category = $product['category'] ?? '';

        // ✅ Get last 8 products from same category (excluding current one)
        $stmt = $mysqli->prepare("SELECT * FROM product_details WHERE category = ? AND id != ? ORDER BY id DESC LIMIT 8");
        $stmt->bind_param("si", $category, $productId);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result && $result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
                $row['images'] = json_decode($row['images_json'], true) ?? [];
                $row['colors'] = json_decode($row['colors_json'], true) ?? [];
                $row['sizes']  = json_decode($row['sizes_json'], true) ?? [];
                $products[] = $row;
            }
        }
        $stmt->close();
    }
}

include 'header.php';
?>
    <link rel="stylesheet" href="assets/css/style.css">

<style>
      .form-group {
            margin-bottom: 15px;
        }
        .form-row {
            display: flex;
            flex-wrap: wrap;
            margin: 0 -8px;
        }
        .form-column {
            flex: 1;
            padding: 0 8px;
        }
        label {
            display: block;
            margin-bottom: 6px;
            font-weight: 600;
            font-size: 14px;
        }
        input[type="text"], 
        input[type="email"], 
        select, 
        textarea {
            width: 100%;
            padding: 3px;
            border: 1px solid #ddd;
            border-radius: 4px;
            font-size: 14px;
            transition: border 0.3s;
        }
        
    </style>
    <!-- content-wraper start -->
    <div class="content-wraper">
        <div class="container">
            <div class="row single-product-area" style="margin-top:30px;">
                <div class="col-lg-5 col-md-6">
                   <!-- Product Details Left -->
                    <div class="product-details-left">
                        <div class="product-details-images slider-lg-image-1">
                            <?php if (!empty($images)): ?>
                                <?php foreach ($images as $img): ?>
                                    <div class="lg-image">
                                        <a href="<?php echo htmlspecialchars($img); ?>" class="img-poppu"><img src="<?php echo htmlspecialchars($img); ?>" alt="product image"></a>
                                    </div>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <div class="lg-image">
                                    <a href="assets/images/product/default.jpg" class="img-poppu"><img src="assets/images/product/default.jpg" alt="product image"></a>
                                </div>
                            <?php endif; ?>
                        </div>
                        <div class="product-details-thumbs slider-thumbs-1">
                            <?php if (!empty($images)): ?>
                                <?php foreach ($images as $img): ?>
                                    <div class="sm-image"><img src="<?php echo htmlspecialchars($img); ?>" alt="product image thumb"></div>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <div class="sm-image"><img src="assets/images/product/default.jpg" alt="product image thumb"></div>
                            <?php endif; ?>
                        </div>
                    </div>
                    <!--// Product Details Left -->
                </div>

                <div class="col-lg-7 col-md-6">
                    <div class="product-details-view-content">
                        <div class="product-info">
                            <h2><?php echo htmlspecialchars($product['title'] ?? 'Product'); ?></h2>
                            <div class="price-box">
                                <?php if (!empty($product['old_price'])): ?>
                                <span class="old-price">$<?php echo number_format((float)$product['old_price'], 2); ?></span>
                                <?php endif; ?>
                                <span class="new-price">$<?php echo number_format((float)($product['new_price'] ?? 0), 2); ?></span>
                                <?php if (!empty($product['discount'])): ?>
                                <span class="discount discount-percentage">Save <?php echo (int)$product['discount']; ?>%</span>
                                <?php endif; ?>
                            </div>
                            <p><?php echo htmlspecialchars($product['description'] ?? ''); ?></p>
                            <div class="product-variants">
                                <div class="produt-variants-size">
                                    <label>Size</label>
                                    <select class="form-control-select" >
                                        <?php if (!empty($sizes)): ?>
                                            <?php foreach ($sizes as $s): ?>
                                                <option value="<?php echo htmlspecialchars($s); ?>" title="<?php echo htmlspecialchars($s); ?>"><?php echo htmlspecialchars($s); ?></option>
                                            <?php endforeach; ?>
                                        <?php else: ?>
                                            <option value="">Default</option>
                                        <?php endif; ?>
                                    </select>
                                </div>
                              <div style="margin-bottom:10px;">
  <label style="display:block; font-weight:bold; margin-bottom:5px;">Color:</label>

  <div style="display:flex; gap:20px; align-items:center;">
    <?php if (!empty($colors)): ?>
        <?php foreach ($colors as $idx => $c): ?>
        <label style="display:flex; align-items:center; gap:5px; cursor:pointer;">
          <input type="radio" name="color" value="<?php echo htmlspecialchars($c); ?>" <?php echo $idx === 0 ? 'checked' : ''; ?> style="margin:0;">
          <span style="font-size:14px; text-transform:capitalize;"><?php echo htmlspecialchars($c); ?></span>
        </label>
        <?php endforeach; ?>
    <?php else: ?>
        <label style="display:flex; align-items:center; gap:5px; cursor:pointer;">
          <input type="radio" name="color" value="default" checked style="margin:0;">
          <span style="font-size:14px;">Default</span>
        </label>
    <?php endif; ?>
  </div>
</div>

                                   <div class="form-column">
                    <div class="form-group">
                        <label for="fabric">Fabric *</label>
                        <select id="fabric" name="fabric" required>
                            <option value="">Select a fabric</option>
                            <?php if (!empty($fabrics)): ?>
                                <?php foreach ($fabrics as $fab): ?>
                                    <option value="<?php echo htmlspecialchars($fab); ?>"><?php echo htmlspecialchars(ucwords(str_replace('-', ' ', (string)$fab))); ?></option>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <option value="default">Default</option>
                            <?php endif; ?>
                        </select>
                    </div>
                </div>
                            </div>
                            
                            <div class="single-add-to-cart">
                                <form action="cart.php" method="post" class="cart-quantity">
                                    <div class="quantity">
                                        <label>Quantity</label>
                                        <div class="cart-plus-minus">
                                            <input class="cart-plus-minus-box" name="quantity" value="1" type="text">
                                            <div class="dec qtybutton"><i class="fa fa-angle-down"></i></div>
                                            <div class="inc qtybutton"><i class="fa fa-angle-up"></i></div>
                                        </div>
                                    </div>
                                    <input type="hidden" name="action" value="add">
                                    <input type="hidden" name="product_id" value="<?php echo (int)$productId; ?>">
                                    <input type="hidden" name="redirect" value="<?php echo htmlspecialchars($_SERVER['REQUEST_URI']); ?>">
                                    <button class="add-to-cart" type="submit"><i class="fa fa-plus"></i>Add to cart</button>
                                </form>
                            </div>
                            
                            <div class="product-availability">
                              <i class="fa fa-check"></i> In stock
                            </div>
                            <div class="product-social-sharing">
                                <label>Share</label>
                                <ul>
                                    <li><a href="#"><i class="fa fa-facebook"></i></a></li>
                                    <li><a href="#"><i class="fa fa-twitter"></i></a></li>
                                    <li><a href="#"><i class="fa fa-google-plus"></i></a></li>
                                    <li><a href="#"><i class="fa fa-pinterest"></i></a></li>
                                </ul>
                            </div>
                            <div class="block-reassurance">
                                <ul>
                                    <li>
                                        <div class="reassurance-item">
                                            <div class="reassurance-icon">
                                                <i class="fa fa-check-square-o"></i>
                                            </div>
                                            <p>Security policy (edit with Customer reassurance module)</p>
                                        </div>
                                    </li>
                                    <li>
                                        <div class="reassurance-item">
                                            <div class="reassurance-icon">
                                                <i class="fa fa-truck"></i>
                                            </div>
                                            <p>Delivery policy (edit with Customer reassurance module)</p>
                                        </div>
                                    </li>
                                    <li>
                                        <div class="reassurance-item">
                                            <div class="reassurance-icon">
                                                <i class="fa fa-exchange"></i>
                                            </div>
                                            <p> Return policy (edit with Customer reassurance module)</p>
                                        </div>
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div> 
            </div>
            <div class="row">
                <div class="col-12">
                    <div class="product-details-tab mt--60">
                        <ul role="tablist" class="mb--50 nav">
                            <li class="active" role="presentation">
                                <a data-bs-toggle="tab" role="tab" href="#description" class="active">Description</a>
                            </li>
                            <li role="presentation">
                                <a data-bs-toggle="tab" role="tab" href="#sheet">Product Details</a>
                            </li>
                            <li role="presentation">
                                <a data-bs-toggle="tab" role="tab" href="#reviews">Reviews</a>
                            </li>
                        </ul>
                    </div>
                </div>
                <div class="col-12">
                    <div class="product_details_tab_content tab-content">
                        <!-- Start Single Content -->
                        <div class="product_tab_content tab-pane active" id="description" role="tabpanel">
                            <div class="product_description_wrap">
                                <div class="product_desc mb--30">
                                    <h2 class="title_3">Details</h2>
<p style="text-align:justify;">

Discover the pinnacle of refined craftsmanship with our exclusive collection of leather goods, designed for the discerning individual. Our jackets, meticulously constructed from the world's finest supple lambskin and durable cowhide, offer a perfect blend of timeless elegance and modern silhouette, ensuring they become a cherished element of your wardrobe for years to come. Complement your look with our precisely tailored leather gloves, offering unparalleled comfort and a touch of sophisticated grace. For the modern woman, our curated selection of bags—from structured satchels to elegant clutches—meriles impeccable Japanese design with superior functionality, featuring impeccable stitching and luxurious hardware. Each piece is a testament to a heritage of quality, promising not just an accessory, but a legacy of style.</p>                                </div>
                                <div class="pro_feature">
                                    <h2 class="title_3">Features</h2>
                                    <ul class="feature_list">
                                        <li><a href="#"><i class="fa fa-play"></i>Premium quality leather materials.</a></li>
                                        <li><a href="#"><i class="fa fa-play"></i>Expert Japanese craftsmanship & design.</a></li>
                                        <li><a href="#"><i class="fa fa-play"></i>Curated collection for men and women.</a></li>
                                        <li><a href="#"><i class="fa fa-play"></i>Timeless, versatile styles for every wardrobe.</a></li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                        <!-- End Single Content -->
                        <!-- Start Single Content -->
                        <div class="product_tab_content tab-pane" id="sheet" role="tabpanel">
                            <div class="pro_feature">
                                <h2 class="title_3">Data sheet</h2>
                                <ul class="feature_list">
                                    <li><a href="#"><i class="fa fa-play"></i>Full-grain, top-grain cowhide & supple lambskin leather.</a></li>
                                    <li><a href="#"><i class="fa fa-play"></i>Breathable 100% cupro or premium acetate blend.</a></li>
                                    <li><a href="#"><i class="fa fa-play"></i> Solid, anti-tarnish brass zippers and fixtures.</a></li>
                                    <li><a href="#"><i class="fa fa-play"></i>Reinforced stitching with bonded nylon thread. </a></li>
                                    <li><a href="#"><i class="fa fa-play"></i>Modern, tailored silhouette with articulated sleeves. </a></li>
                                    <li><a href="#"><i class="fa fa-play"></i>Interior security pockets; adjustable snap cuffs.</a></li>
                                    <li><a href="#"><i class="fa fa-play"></i>Hand-wipe clean with a damp cloth; store in a cool, dry place.</a></li>
                                </ul>
                            </div>
                        </div>
                        <!-- End Single Content -->
                        <!-- Start Single Content -->
                        <div class="product_tab_content tab-pane" id="reviews" role="tabpanel">
                            <div class="review_address_inner">
                                <!-- Start Single Review -->
                                <div class="pro_review">
                                    <div class="review_thumb">
                                        <img alt="review images" src="assets/images/review/1.jpg">
                                    </div>
                                    <div class="review_details">
                                        <div class="review_info">
                                            <h4><a href="#">Gerald Barnes</a></h4>
                                            <ul class="product-rating d-flex">
                                                <li><span class="fa fa-star"></span></li>
                                                <li><span class="fa fa-star"></span></li>
                                                <li><span class="fa fa-star"></span></li>
                                                <li><span class="fa fa-star"></span></li>
                                                <li><span class="fa fa-star"></span></li>
                                            </ul>
                                            <div class="rating_send">
                                                <a href="#"><i class="fa fa-reply"></i></a>
                                            </div>
                                        </div>
                                        <div class="review_date">
                                            <span>27 Jun, 2023 at 3:30pm</span>
                                        </div>
                                        <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit. Integer accumsan egestas elese ifend. Phasellus a felis at estei to bibendum feugiat ut eget eni Praesent et messages in con sectetur posuere dolor non.</p>
                                    </div>
                                </div>
                                <!-- End Single Review -->
                                <!-- Start Single Review -->
                                <div class="pro_review ans">
                                    <div class="review_thumb">
                                        <img alt="review images" src="assets/images/review/2.jpg">
                                    </div>
                                    <div class="review_details">
                                        <div class="review_info">
                                            <h4><a href="#">Gerald Barnes</a></h4>
                                            <ul class="product-rating d-flex">
                                                <li><span class="fa fa-star"></span></li>
                                                <li><span class="fa fa-star"></span></li>
                                                <li><span class="fa fa-star"></span></li>
                                                <li><span class="fa fa-star"></span></li>
                                                <li><span class="fa fa-star"></span></li>
                                            </ul>
                                            <div class="rating_send">
                                                <a href="#"><i class="fa fa-reply"></i></a>
                                            </div>
                                        </div>
                                        <div class="review_date">
                                            <span>27 Jun, 2023 at 4:32pm</span>
                                        </div>
                                        <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit. Integer accumsan egestas elese ifend. Phasellus a felis at estei to bibendum feugiat ut eget eni Praesent et messages in con sectetur posuere dolor non.</p>
                                    </div>
                                </div>
                                <!-- End Single Review -->
                            </div>
                            <!-- Start RAting Area -->
                            <div class="rating_wrap">
                                <h2 class="rating-title">Write  A review</h2>
                                <h4 class="rating-title-2">Your Rating</h4>
                                <div class="rating_list">
                                    <ul class="product-rating d-flex">
                                        <li><span class="fa fa-star"></span></li>
                                        <li><span class="fa fa-star"></span></li>
                                        <li><span class="fa fa-star"></span></li>
                                        <li><span class="fa fa-star"></span></li>
                                        <li><span class="fa fa-star"></span></li>
                                    </ul>
                                </div>
                            </div>
                            <!-- End RAting Area -->
                            <div class="comments-area comments-reply-area">
                                <div class="row">
                                    <div class="col-lg-12">
                                        <form action="#" class="comment-form-area">
                                            <div class="comment-input">
                                                <p class="comment-form-author">
                                                    <label>Name <span class="required">*</span></label> 
                                                    <input type="text" required="required" name="Name">
                                                </p>
                                                <p class="comment-form-email">
                                                    <label>Email <span class="required">*</span></label> 
                                                    <input type="text" required="required" name="email">
                                                </p>
                                            </div>
                                            <p class="comment-form-comment">
                                                <label>Comment</label> 
                                                <textarea class="comment-notes" required="required"></textarea>
                                            </p>
                                            <div class="comment-form-submit">
                                                <input type="submit" value="Post Comment" class="comment-submit">
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>                             
                        </div>
                        <!-- End Single Content -->
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- content-wraper end -->
    
    
    <!-- Product Area Start -->
    <div class="product-area section-pt">
    <div class="container">
        <div class="row">
            <div class="col-lg-12">
                <!-- section-title start -->
                <div class="section-title section-bg-2">
                    <h2>Other Products</h2>
                    <p>Most Trendy 2025 Clother</p>
                </div>
                <!-- section-title end -->
            </div>
        </div>

        <!-- product-wrapper start -->
        <div class="product-wrapper">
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
                        <!-- single-product-wrap start -->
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
                                    <button class="add-to-cart" title="Add to cart">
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
                        <!-- single-product-wrap end -->
                    </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <div class="col-12"><p>No related products found.</p></div>
                <?php endif; ?>

            </div>
        </div>
        <!-- product-wrapper end -->
    </div>
</div>
<!-- Product Area End -->

    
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
                                    <h2>Healthy Melt</h2>
                                    <div class="price-box">
                                        <span class="old-price">$70.00</span>
                                        <span class="new-price">$76.00</span>
                                        <span class="discount discount-percentage">Save 5%</span>
                                    </div>
                                    <p>100% cotton double printed dress. Black and white striped top and orange high waisted skater skirt bottom. Lorem ipsum dolor sit amet, consectetur adipisicing elit. quibusdam corporis, earum facilis et nostrum dolorum accusamus similique eveniet quia pariatur.</p>
                                    <div class="product-variants">
                                        <div class="produt-variants-size">
                                            <label>Size</label>
                                            <select class="form-control-select" >
                                                <option value="1" title="S" selected="selected">S</option>
                                                <option value="2" title="M">M</option>
                                                <option value="3" title="L">L</option>
                                            </select>
                                        </div>
                                        <div class="produt-variants-color">
                                            <label>Color</label>
                                            <ul class="color-list">
                                                <li><a href="#" class="orange-color active"></a></li>
                                                <li><a href="#" class="paste-color"></a></li>
                                            </ul>
                                            
                                        </div>
                                        
                                    </div>
                                    <div class="single-add-to-cart">
                                        <form action="#" class="cart-quantity">
                                            <div class="quantity">
                                                <label>Quantity</label>
                                                <div class="cart-plus-minus">
                                                    <input class="cart-plus-minus-box" value="1" type="text">
                                                    <div class="dec qtybutton"><i class="fa fa-angle-down"></i></div>
                                                    <div class="inc qtybutton"><i class="fa fa-angle-up"></i></div>
                                                </div>
                                            </div>
                                            <button class="add-to-cart" type="submit">Add to cart</button>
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
    <!-- Modal Algemeen Uitgelicht end -->
    
<!-- Main Wrapper End -->

<!-- JS
============================================ -->

<!-- jQuery JS -->
<script src="assets/js/vendor/jquery-3.5.1.min.js"></script>
<script src="assets/js/vendor/jquery-migrate-3.3.0.min.js"></script>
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
<script>
// Cart management system
let cartCount = 0;
let cartItems = [];

// Function to update cart display
function updateCartDisplay() {
    // Update cart count
    const cartBtn = document.getElementById("cart-btn");
    if (cartBtn) {
        cartBtn.innerHTML = `<i class="fa fa-shopping-cart"></i> Cart (${cartCount})`;
    }
    
    // Update cart items list
    const cartList = document.querySelector('.mini-cart-content');
    if (!cartList) return;
    
    let cartHTML = '';
    let subtotal = 0;
    
    cartItems.forEach((item, index) => {
        const itemTotal = item.price * item.quantity;
        subtotal += itemTotal;
        cartHTML += `
            <li class="mini-cart-item">
                <div class="mini-cart-product-img">
                    <a href="#"><img src="${item.image}" alt=""></a>
                    <span class="product-quantity">${item.quantity}x</span>
                </div>
                <div class="mini-cart-product-desc">
                    <h3><a href="#">${item.name}</a></h3>
                    <div class="price-box"><span class="new-price">$${item.price.toFixed(2)}</span></div>
                    <div class="size">Size: ${item.size}</div>
                    ${item.color ? `<div class="color">Color: ${item.color}</div>` : ''}
                </div>
                <div class="remove-from-cart">
                    <a href="#" title="Remove" data-id="${item.id}"><i class="fa fa-trash"></i></a>
                </div>
            </li>
        `;
    });
    
    cartHTML += `
        <li>
            <div class="shopping-cart-total">
                <h4>Sub-Total : <span>$${subtotal.toFixed(2)}</span></h4>
                <h4>Total : <span>$${subtotal.toFixed(2)}</span></h4>
            </div>
        </li>
        <li>
            <div class="shopping-cart-btn">
                <a href="checkout.php">Checkout</a>
            </div>
        </li>
    `;
    
    cartList.innerHTML = cartHTML;
    
    // Add event listeners to remove buttons
    document.querySelectorAll('.remove-from-cart a').forEach(button => {
        button.addEventListener('click', function(e) {
            e.preventDefault();
            const itemId = this.getAttribute('data-id');
            removeFromCart(itemId);
        });
    });
}

// Function to add item to cart
function addToCart(product) {
    // Check if product already in cart with same options
    const existingItemIndex = cartItems.findIndex(item => 
        item.name === product.name && 
        item.size === product.size && 
        item.color === product.color
    );
    
    if (existingItemIndex !== -1) {
        // Update quantity if product already exists
        cartItems[existingItemIndex].quantity += product.quantity;
    } else {
        // Add new product with unique ID
        product.id = Date.now().toString(); // Simple unique ID
        cartItems.push(product);
    }
    
    cartCount += product.quantity;
    updateCartDisplay();
    
    // Show confirmation message
    showToast(`${product.quantity} ${product.name} added to cart!`);
}

// Function to remove item from cart
function removeFromCart(itemId) {
    const itemIndex = cartItems.findIndex(item => item.id === itemId);
    
    if (itemIndex !== -1) {
        cartCount -= cartItems[itemIndex].quantity;
        cartItems.splice(itemIndex, 1);
        updateCartDisplay();
    }
}

// Function to show toast notification
function showToast(message) {
    // Remove existing toasts
    const existingToasts = document.querySelectorAll('.custom-toast');
    existingToasts.forEach(toast => toast.remove());
    
    // Create toast element
    const toast = document.createElement('div');
    toast.className = 'custom-toast';
    toast.innerHTML = message;
    
    // Style the toast
    Object.assign(toast.style, {
        position: 'fixed',
        bottom: '20px',
        right: '20px',
        backgroundColor: '#4CAF50',
        color: 'white',
        padding: '12px 20px',
        borderRadius: '4px',
        zIndex: '10000',
        boxShadow: '0 2px 10px rgba(0,0,0,0.2)',
        transition: 'opacity 0.3s ease'
    });
    
    // Add to document
    document.body.appendChild(toast);
    
    // Animate in
    setTimeout(() => {
        toast.style.opacity = '1';
    }, 10);
    
    // Remove after 3 seconds
    setTimeout(() => {
        toast.style.opacity = '0';
        setTimeout(() => {
            if (toast.parentNode) {
                toast.parentNode.removeChild(toast);
            }
        }, 300);
    }, 3000);
}

// Initialize cart display on page load
document.addEventListener('DOMContentLoaded', function() {
    updateCartDisplay();
    
    // Add event listener to product details page "Add to cart" button
    const productPageAddBtn = document.querySelector('.single-add-to-cart .add-to-cart');
    if (productPageAddBtn) {
        productPageAddBtn.addEventListener('click', function(e) {
            e.preventDefault();
            
            // Get product details from the page
            const productName = document.querySelector('.product-info h2').textContent;
            const productPriceText = document.querySelector('.product-info .new-price').textContent;
            const productPrice = parseFloat(productPriceText.replace('$', ''));
            const productImage = document.querySelector('.product-details-left .lg-image img').src;
            
            // Get selected options
            const sizeSelect = document.querySelector('.produt-variants-size select');
            const size = sizeSelect.options[sizeSelect.selectedIndex].text;
            
            const colorElement = document.querySelector('.produt-variants-color .color-list li a.active');
            let color = '';
            if (colorElement) {
                // Extract color from class name (assuming format like "orange-color")
                const classList = colorElement.className.split(' ');
                const colorClass = classList.find(cls => cls.includes('-color'));
                if (colorClass) {
                    color = colorClass.replace('-color', '');
                }
            }
            
            // Get quantity
            const quantityInput = document.querySelector('.cart-plus-minus-box');
            const quantity = parseInt(quantityInput.value) || 1;
            
            // Add to cart
            addToCart({
                name: productName,
                price: productPrice,
                image: productImage,
                size: size,
                color: color,
                quantity: quantity
            });
        });
    }
    
    // Add event listeners to all "Add to cart" buttons in product listings
    document.querySelectorAll('.product-area .add-to-cart').forEach(button => {
        button.addEventListener('click', function() {
            // Get product details from the DOM
            const productElement = this.closest('.single-product-wrap');
            const name = productElement.querySelector('h3 a').textContent;
            const priceText = productElement.querySelector('.new-price').textContent;
            const price = parseFloat(priceText.replace('$', ''));
            const image = productElement.querySelector('.product-image img').src;
            
            // Add to cart with default options
            addToCart({
                name: name,
                price: price,
                image: image,
                size: 'M', // Default size
                color: 'black', // Default color
                quantity: 1
            });
        });
    });
    
    // Initialize quantity buttons
    const minusBtn = document.querySelector('.qtybutton.dec');
    const plusBtn = document.querySelector('.qtybutton.inc');
    const quantityInput = document.querySelector('.cart-plus-minus-box');
    
    if (minusBtn && plusBtn && quantityInput) {
        minusBtn.addEventListener('click', function() {
            let value = parseInt(quantityInput.value);
            if (value > 1) {
                quantityInput.value = value - 1;
            }
        });
        
        plusBtn.addEventListener('click', function() {
            let value = parseInt(quantityInput.value);
            quantityInput.value = value + 1;
        });
    }
});
</script>

</body>

</html>