<?php
include 'header.php';

// Bags category products fetch
$query = "SELECT * FROM product_details WHERE category = 'gloves'";
$result = $mysqli->query($query);
$products = [];
$sizes = [];
$colors = [];

if ($result && $result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        // decode images/colors/sizes
        $row['images'] = json_decode($row['images_json'], true) ?? [];
        $row['colors'] = json_decode($row['colors_json'], true) ?? [];
        $row['sizes'] = json_decode($row['sizes_json'], true) ?? [];

        // sizes count
        if (!empty($row['sizes'])) {
            foreach ($row['sizes'] as $s) {
                $sizes[$s] = ($sizes[$s] ?? 0) + 1;
            }
        }

        // colors count
        if (!empty($row['colors'])) {
            foreach ($row['colors'] as $c) {
                $colors[$c] = ($colors[$c] ?? 0) + 1;
            }
        }

        $products[] = $row;
    }
}
?>
<style>
    .color-categoriy ul li {
        display: flex;
        align-items: center;
        margin-bottom: 8px;
    }
    .color-categoriy ul li span {
        display: inline-block;
        width: 20px;
        height: 20px;
        border-radius: 50%;
        margin-right: 8px;
        border: 1px solid #ccc;
    }
    .color-categoriy ul li input[type="checkbox"] {
        display: none; /* hide default checkbox */
    }
    .color-categoriy ul li input[type="checkbox"] + label span {
        cursor: pointer;
        transition: 0.3s;
    }
    .color-categoriy ul li input[type="checkbox"]:checked + label span {
        border: 2px solid #000; /* selected state */
    }
</style>

<div class="content-wraper">
<div class="container">
    <div class="row">
        <!-- Sidebar Filters -->
        <div class="col-lg-3 order-2 order-lg-1">
            <div class="sidebar-categores-box" style="position:sticky; top:0; height:100vh; overflow-y:auto; background:#fff; padding:15px; border:1px solid #ddd;">
                <div class="sidebar-title"><h2>Filter By</h2></div>
                <button class="btn-clear-all">Clear all</button>
                <button id="apply-filter" class="btn btn-primary">Apply Filter</button>

                <!-- Size Filter -->
                <div class="filter-sub-area">
                    <h5 class="filter-sub-titel">Size</h5>
                    <div class="size-checkbox">
                        <ul>
                            <?php foreach ($sizes as $size => $count): ?>
                                <li>
                                    <input type="checkbox" class="filter-size" value="<?php echo htmlspecialchars($size); ?>" id="size-<?php echo strtolower($size); ?>">
                                    <label for="size-<?php echo strtolower($size); ?>"><?php echo htmlspecialchars($size); ?> (<?php echo $count; ?>)</label>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                </div>

                <!-- Color Filter -->
                <div class="filter-sub-area">
                    <h5 class="filter-sub-titel">Color</h5>
                    <div class="color-categoriy">
                        <ul>
                            <?php foreach ($colors as $color => $count): ?>
                                <li>
                                    <input type="checkbox" class="filter-color" value="<?php echo htmlspecialchars($color); ?>" id="color-<?php echo strtolower($color); ?>">
                                    <label for="color-<?php echo strtolower($color); ?>">
                                        <span class="<?php echo strtolower($color); ?>"></span>
                                        <?php echo htmlspecialchars($color); ?> (<?php echo $count; ?>)
                                    </label>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                </div>

            </div>
        </div>

        <!-- Products Section -->
        <div class="col-lg-9 order-1 order-lg-2">
            <div class="shop-top-bar mt-95">
                <div class="shop-bar-inner">
                    <div class="product-view-mode">
                        <ul class="nav shop-item-filter-list" role="tablist">
                            <li class="active"><a class="active" data-bs-toggle="tab" href="#grid-view"><i class="fa fa-th"></i></a></li>
                            <li><a data-bs-toggle="tab" href="#list-view"><i class="fa fa-th-list"></i></a></li>
                        </ul>
                    </div>
                    <div class="toolbar-amount">
                        <span>Showing <?php echo count($products); ?> items</span>
                    </div>
                </div>
                <div class="product-select-box">
                    <div class="product-short">
                        <p>Sort By:</p>
                        <select class="nice-select" id="sort-select">
                            <option value="trending">Relevance</option>
                            <option value="sales">Name (A - Z)</option>
                            <option value="sales">Name (Z - A)</option>
                            <option value="rating">Price (Low &gt; High)</option>
                            <option value="date">Rating (Lowest)</option>
                            <option value="price-asc">Model (A - Z)</option>
                            <option value="price-asc">Model (Z - A)</option>
                        </select>
                    </div>
                </div>
            </div>

            <!-- Products Wrapper -->
            <div class="shop-products-wrapper">
                <div class="tab-content">
                    <!-- Grid View -->
                    <div id="grid-view" class="tab-pane active">
                        <div class="shop-product-area">
                            <div class="row">
                                <?php foreach ($products as $p): ?>
                                    <div class="col-xl-4 col-lg-4 col-md-4 col-sm-6 mt-30">
                                        <div class="single-product-wrap"
                                            data-sizes='<?php echo json_encode($p['sizes']); ?>'
                                            data-colors='<?php echo json_encode($p['colors']); ?>'
                                            data-id="<?php echo (int)$p['id']; ?>"
                                            data-title="<?php echo htmlspecialchars($p['title']); ?>"
                                            data-price="<?php echo number_format((float)$p['new_price'], 2, '.', ''); ?>"
                                            data-image="<?php echo htmlspecialchars($p['images'][0] ?? 'assets/images/product/default.jpg'); ?>">
                                            <a href="product-details.php?id=<?php echo $p['id']; ?>">
                                                <img src="<?php echo htmlspecialchars($p['images'][0] ?? 'assets/images/product/default.jpg'); ?>" alt="">
                                            </a>
                                            <span class="label-product label-new">new</span>
                                            <?php if (!empty($p['discount'])): ?>
                                                <span class="label-product label-sale">-<?php echo $p['discount']; ?>%</span>
                                            <?php endif; ?>
                                            <div class="quick_view">
                                                <a href="#" class="quick-view-btn" data-id="<?php echo $p['id']; ?>" data-bs-toggle="modal" data-bs-target="#exampleModalCenter">
                                                    <i class="fa fa-search"></i>
                                                </a>
                                            </div>
                                            <div class="product-content">
                                                    <h3>
                                                        <a href="product-details.php?id=<?php echo $p['id']; ?>">
                                                            <?php echo htmlspecialchars($p['title']); ?>
                                                        </a>
                                                    </h3>
                                                    <div class="price-box">
                                                        <span class="new-price">$<?php echo number_format($p['new_price'], 2); ?></span>
                                                        <?php if (!empty($p['old_price'])): ?>
                                                            <span class="old-price">$<?php echo number_format($p['old_price'], 2); ?></span>
                                                        <?php endif; ?>
                                                    </div>
                                                    <div class="product-action">
                                                    <button 
                                                        class="add-to-cart" 
                                                        title="Add to cart"
                                                        data-id="<?=$p['id']?>"
                                                        data-name="<?=htmlspecialchars($p['title'])?>"
                                                        data-price="<?=$p['new_price']?>"
                                                        data-image="<?=htmlspecialchars($p['images'][0] ?? 'assets/images/product/default.jpg')?>">
                                                        <i class="fa fa-plus"></i> Add to cart
                                                    </button>

                                                        <div class="star_content">
                                                            <ul class="d-flex">
                                                                <?php 
                                                                $rating = $p['rating'] ?? 4;
                                                                for ($i=1; $i<=5; $i++): ?>
                                                                    <li><a class="<?php echo $i <= $rating ? 'star' : 'star-o'; ?>" href="#"><i class="fa fa-<?php echo $i <= $rating ? 'star' : 'star-o'; ?>"></i></a></li>
                                                                <?php endfor; ?>
                                                            </ul>
                                                        </div>
                                                    </div>
                                                </div>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    </div>

                    <!-- List View -->
                    <div id="list-view" class="tab-pane">
                        <div class="row">
                            <div class="col">
                                <?php foreach ($products as $p): ?>
                                    <div class="row product-layout-list">
                                        <div class="col-lg-4 col-md-5">
                                            <div class="single-product-wrap"
                                                data-sizes='<?php echo json_encode($p['sizes']); ?>'
                                                data-colors='<?php echo json_encode($p['colors']); ?>'
                                                data-id="<?php echo (int)$p['id']; ?>"
                                                data-title="<?php echo htmlspecialchars($p['title']); ?>"
                                                data-price="<?php echo number_format((float)$p['new_price'], 2, '.', ''); ?>"
                                                data-image="<?php echo htmlspecialchars($p['images'][0] ?? 'assets/images/product/default.jpg'); ?>">
                                                <div class="product-image">
                                                    <a href="product-details.php?id=<?php echo $p['id']; ?>">
                                                        <img src="<?php echo htmlspecialchars($p['images'][0] ?? 'assets/images/product/default.jpg'); ?>" alt="">
                                                    </a>
                                                    <?php if (!empty($p['discount'])): ?>
                                                        <span class="label-product label-sale">-<?php echo $p['discount']; ?>%</span>
                                                    <?php endif; ?>
                                                </div>
                                                <div class="product-content">
                                                    <h3><a href="product-details.php?id=<?php echo $p['id']; ?>"><?php echo htmlspecialchars($p['title']); ?></a></h3>
                                                    <div class="price-box">
                                                        <span class="new-price">$<?php echo number_format($p['new_price'], 2); ?></span>
                                                        <?php if(!empty($p['old_price'])): ?>
                                                            <span class="old-price">$<?php echo number_format($p['old_price'], 2); ?></span>
                                                        <?php endif; ?>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-lg-8 col-md-7">
                                            <div class="product_desc">
                                                <div class="product-content-list">
                                                    <p><?php echo htmlspecialchars($p['description'] ?? ""); ?></p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>
</div>
<?php include 'footer.php'; ?>


<script>
$(document).ready(function() {

    function filterProducts() {
        let selectedSizes = $('.filter-size:checked').map(function(){ return $(this).val(); }).get();
        let selectedColors = $('.filter-color:checked').map(function(){ return $(this).val(); }).get();

        $('.single-product-wrap').each(function(){
            let productSizes = JSON.parse($(this).attr('data-sizes') || '[]');
            let productColors = JSON.parse($(this).attr('data-colors') || '[]');

            let sizeMatch = selectedSizes.length === 0 || selectedSizes.some(s => productSizes.includes(s));
            let colorMatch = selectedColors.length === 0 || selectedColors.some(c => productColors.includes(c));

            if(sizeMatch && colorMatch){
                $(this).closest('.col-xl-4, .col-lg-4, .col-md-4, .col-sm-6, .col-lg-4, .col-md-5').show();
            } else {
                $(this).closest('.col-xl-4, .col-lg-4, .col-md-4, .col-sm-6, .col-lg-4, .col-md-5').hide();
            }
        });
    }

    $('.filter-size, .filter-color').on('change', filterProducts);
    $('#apply-filter').on('click', filterProducts);

    $('.btn-clear-all').on('click', function(){
        $('.filter-size, .filter-color').prop('checked', false);
        $('.single-product-wrap').closest('.col-xl-4, .col-lg-4, .col-md-4, .col-sm-6, .col-lg-4, .col-md-5').show();
    });

    // Sorting functionality
    function sortProducts(container) {
        var cards = container.find('.col-xl-4, .col-lg-4, .col-md-4, .col-sm-6');
        var selected = $('#sort-select').val();
        var arr = cards.get();

        arr.sort(function(a, b){
            var pa = $(a).find('.single-product-wrap');
            var pb = $(b).find('.single-product-wrap');
            var titleA = (pa.data('title') || '').toString().toLowerCase();
            var titleB = (pb.data('title') || '').toString().toLowerCase();
            var priceA = parseFloat(pa.data('price') || 0);
            var priceB = parseFloat(pb.data('price') || 0);

            switch(selected){
                case 'sales': // Name (A - Z)
                    return titleA.localeCompare(titleB);
                case 'name-desc': // Name (Z - A) internal
                    return titleB.localeCompare(titleA);
                case 'rating': // Price (Low > High)
                    return priceA - priceB;
                case 'price-desc': // internal (High > Low)
                    return priceB - priceA;
                default:
                    return 0;
            }
        });

        $.each(arr, function(idx, el){ container.append(el); });
    }

    // Map UI values to internal ones
    $('#sort-select').on('change', function(){
        var val = $(this).val();
        if (val === 'sales') {
            // already mapped in switch as Name (A-Z)
        } else if (val === 'rating') {
            // Price low->high
        } else if (val === 'date') {
            // use price high->low for now
            $(this).data('internal', 'price-desc');
        } else if (val === 'price-asc') {
            // Reuse to toggle name desc for second occurrence
            if (!$(this).data('toggled')) {
                $(this).data('internal', 'name-desc');
                $(this).data('toggled', true);
            }
        }

        // Determine container based on current tab
        var container = $('#grid-view').hasClass('active')
            ? $('#grid-view .shop-product-area .row')
            : $('#list-view .col');
        sortProducts(container);
    });

    // Add to Cart via POST
    $(document).on('click', '.product-action .add-to-cart', function(e){
        e.preventDefault();
        var wrap = $(this).closest('.single-product-wrap');
        var productId = wrap.data('id');
        if (!productId) return;

        $.post('cart.php', {
            action: 'add',
            product_id: productId,
            quantity: 1,
            redirect: window.location.href
        }).done(function(){
            // Optimistically bump the cart count in header
            var btn = $('#cart-btn');
            var txt = btn.text();
            var m = txt.match(/Cart \((\d+)\)/);
            if (m) {
                var n = parseInt(m[1], 10) + 1;
                btn.html('<i class="fa fa-shopping-cart"></i> Cart (' + n + ')');
            }
            // Open mini-cart dropdown
            var menu = $('.mini-cart-wrap');
            if (menu.length) {
                // show the dropdown programmatically
                btn.addClass('open');
                menu.addClass('show').css('display', 'block');
                setTimeout(function(){
                    menu.removeClass('show').css('display', '');
                }, 2000);
            }
        });
    });
});
</script>
