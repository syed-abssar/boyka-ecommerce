<?php 
include 'header.php'; 
?>

<script>
// Get cart data from localStorage
let cart = JSON.parse(localStorage.getItem('cart')) || [];
let sessionId = localStorage.getItem('session_id') || 'session_' + Date.now() + '_' + Math.random().toString(36).substr(2, 9);

// Update cart display on page load
document.addEventListener('DOMContentLoaded', function() {
    updateOrderSummary();
    loadUserData();
});

function updateOrderSummary() {
    if (cart.length === 0) {
        document.querySelector('.your-order-wrapper').innerHTML = '<h3>Your cart is empty</h3><p>Please add some items to your cart first.</p>';
        return;
    }
    
    let total = 0;
    let cartHtml = '';
    
    cart.forEach(item => {
        const itemTotal = item.price * item.quantity;
        total += itemTotal;
        cartHtml += `
            <tr class="cart_item">
                <td>${item.id}</td>
                <td class="product-name">
                    ${item.name} <strong class="product-quantity">× ${item.quantity}</strong>
                </td>
                <td class="product-total">
                    <span class="amount">$${itemTotal.toFixed(2)}</span>
                </td>
            </tr>
        `;
    });
    
    document.querySelector('.your-order-table tbody').innerHTML = cartHtml;
    document.querySelector('.cart-subtotal .amount').textContent = `$${total.toFixed(2)}`;
    document.querySelector('.order-total .amount').textContent = `$${total.toFixed(2)}`;
}

function loadUserData() {
    // Check if user is logged in and has saved data
    fetch('get_user_data.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ session_id: sessionId })
    })
    .then(res => res.json())
    .then(data => {
        if (data.status === 'success' && data.user) {
            document.querySelector('input[name="username"]').value = data.user.name || '';
            document.querySelector('input[name="email"]').value = data.user.email || '';
            document.querySelector('input[name="address"]').value = data.user.address || '';
            document.querySelector('input[name="phone_num"]').value = data.user.phone || '';
            document.querySelector('select').value = data.user.country || '';
        }
    })
    .catch(err => console.log('No saved user data'));
}

function loginUser() {
    const email = document.querySelector('#checkout-login input[name="email"]').value;
    const password = document.querySelector('#checkout-login input[name="password"]').value;
    
    if (!email || !password) {
        alert('Please enter both email and password');
        return;
    }
    
    // Show loading state
    const loginBtn = document.querySelector('#checkout-login button[type="submit"]');
    const originalText = loginBtn.textContent;
    loginBtn.textContent = 'Logging in...';
    loginBtn.disabled = true;
    
    fetch('process_login.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ email, password })
    })
    .then(res => res.json())
    .then(data => {
        if (data.status === 'success') {
            // Auto-fill form with user data
            document.querySelector('input[name="username"]').value = data.user.name;
            document.querySelector('input[name="email"]').value = data.user.email;
            document.querySelector('input[name="address"]').value = data.user.address;
            document.querySelector('input[name="phone_num"]').value = data.user.phone;
            document.querySelector('select').value = data.user.country;
            
            // Hide login form
            document.getElementById('checkout-login').style.display = 'none';
            alert('Login successful! Your details have been filled.');
        } else {
            alert('Login failed: ' + data.message);
        }
        
        // Reset button
        loginBtn.textContent = originalText;
        loginBtn.disabled = false;
    })
    .catch(err => {
        console.error('Login error:', err);
        alert('Login failed. Please try again.');
        // Reset button
        loginBtn.textContent = originalText;
        loginBtn.disabled = false;
    });
}

function togglePasswordField() {
    const checkbox = document.getElementById('chekout-box');
    const passwordField = document.getElementById('password-field');
    
    if (checkbox.checked) {
        passwordField.style.display = 'block';
    } else {
        passwordField.style.display = 'none';
    }
}

function processCheckout() {
    if (cart.length === 0) {
        alert('Your cart is empty. Please add some items first.');
        return;
    }
    
    const formData = {
        session_id: sessionId,
        name: document.querySelector('input[name="username"]').value,
        email: document.querySelector('input[name="email"]').value,
        address: document.querySelector('input[name="address"]').value,
        phone: document.querySelector('input[name="phone_num"]').value,
        country: document.querySelector('select').value,
        create_account: document.getElementById('chekout-box').checked,
        password: document.querySelector('input[name="password"]').value
    };
    
    // Validate required fields
    if (!formData.name || !formData.email || !formData.address || !formData.phone || !formData.country) {
        alert('Please fill in all required fields');
        return;
    }
    
    if (formData.create_account && !formData.password) {
        alert('Please enter a password to create an account');
        return;
    }
    
    // Validate email
    const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    if (!emailRegex.test(formData.email)) {
        alert('Please enter a valid email address');
        return;
    }
    
    // Validate phone number (basic validation)
    const phoneRegex = /^[\+]?[0-9\s\-\(\)]{10,}$/;
    if (!phoneRegex.test(formData.phone)) {
        alert('Please enter a valid phone number');
        return;
    }
    
    // Show loading state
    const submitBtn = document.querySelector('.confirm-btn');
    const originalText = submitBtn.textContent;
    submitBtn.textContent = 'Processing...';
    submitBtn.disabled = true;
    
    fetch('process_checkout.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify(formData)
    })
    .then(res => res.json())
    .then(data => {
        if (data.status === 'success') {
            alert('Order placed successfully! Order ID: ' + data.order_id);
            // Clear cart
            localStorage.removeItem('cart');
            // Redirect to home or order confirmation page
            window.location.href = 'index.php';
        } else {
            alert('Checkout failed: ' + data.message);
            // Reset button
            submitBtn.textContent = originalText;
            submitBtn.disabled = false;
        }
    })
    .catch(err => {
        console.error('Checkout error:', err);
        alert('Checkout failed. Please try again.');
        // Reset button
        submitBtn.textContent = originalText;
        submitBtn.disabled = false;
    });
}
</script>
    
     <style>
       
        .payment-container {
            background: white;
            padding: 10px;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.15);
            width: 100%;
            max-width: 800px;
        }
        .payment-title {
            font-size: 28px;
            color: #0f0f0fff;
            margin-bottom: 25px;
            text-align: center;
            font-weight: 600;
        }
        .bank-details {
            background: #f8f9fa;
            padding: 10px;
            border-radius: 10px;
            margin-bottom: 10px;
            border-left: 5px solid #0a0a0aff;
        }
        .bank-details h3 {
            color: #2c3e50;
            margin-bottom: 2px;
            font-size: 20px;
        }
        .bank-info {
            font-size: 13px;
            line-height: 1.6;
            color: #34495e;
        }
        .payment-options {
            display: flex;
            justify-content: space-between;
            gap: 10px;
            margin-bottom: 30px;
        }
        .payment-option {
            flex: 1;
            display: flex;
            flex-direction: row;
            
            padding: 6px;
            border: 2px solid #e0e0e0;
            border-radius: 10px;
            cursor: pointer;
            transition: all 0.3s ease;
        }
        .payment-option:hover {
            border-color: #3498db;
            background-color: #f8fafd;
            transform: translateY(-5px);
        }
        .payment-option input {
           
            accent-color: #3498db;
            width: 20px;
            height: 10px;
        }
        .payment-option label {
            font-weight: 600;
            cursor: pointer;
          
            color: #2c3e50;
        }
        .payment-icon {
            width: 60px;
            height: 40px;
            display: flex;
           
            background: #f1f5f9;
            border-radius: 8px;
            font-size: 14px;
            font-weight: bold;
            color: #4a5568;
           
        }
        .confirm-btn {
            background-color: #292a2bff;
            color: white;
            border: none;
            padding: 7px;
            font-size: 13px;
            border-radius: 8px;
            cursor: pointer;
          margin-left:200px;
            font-weight: 600;
            transition: background-color 0.3s;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
        }
        .confirm-btn:hover {
            background-color: #333536ff;
        }
        @media (max-width: 768px) {
            .payment-options {
                flex-direction: column;
            }
        }
    </style>
    
    <div class="content-wraper">
        <div class="container">
            <div class="row">
                <div class="col" style="margin-top:30px;">
                    <div class="coupon-area">
                        <!-- coupon-accordion start -->
                        <div class="coupon-accordion">
                            <h3>Returning customer? <span class="coupon" id="showlogin">Click here to login</span></h3>
                            <div class="coupon-content" id="checkout-login">
                                <div class="coupon-info">
                                    <p>If you have shopped with us before, please enter your details in the boxes below. If you are a new customer, please proceed to the Billing &amp; Shipping section.</p>
                                    <form onsubmit="event.preventDefault(); loginUser();"> 
                                        <p class="coupon-input form-row-first">
                                            <label>Email <span class="required">*</span></label>
                                            <input type="email" name="email" required>
                                        </p>
                                        <p class="coupon-input form-row-last">
                                            <label>Password <span class="required">*</span></label>
                                            <input type="password" name="password" required>
                                        </p>
                                       <div class="clear"></div>
                                        <p>
                                            <button type="submit" class="button-login btn" name="login" value="Login">Login</button>
                                            <label class="remember"><input type="checkbox" value="1"><span>Remember</span></label>
                                        </p>
                                    </form>
                                </div>
                            </div>
                        </div>
                        <!-- coupon-accordion end -->
                        <!-- coupon-accordion start -->
                        <!-- <div class="coupon-accordion">
                            <h3>Have a coupon? <span class="coupon" id="showcoupon">Click here to enter your code</span></h3>
                            <div class="coupon-content" id="checkout-coupon">
                                <div class="coupon-info">
                                    <form action="#"> 
                                        <p class="checkout-coupon">
                                            <input type="text" placeholder="Coupon code">
                                            <button type="submit" class="btn button-apply-coupon" name="apply_coupon" value="Apply coupon">Apply coupon</button>
                                        </p>
                                    </form>
                                </div>
                            </div>
                        </div> -->
                        <!-- coupon-accordion end -->
                    </div>
                </div>
            </div>
            <!-- checkout-details-wrapper start -->
            <div class="checkout-details-wrapper">
                <div class="row">
                    <div class="col-lg-6 col-md-6">
                        <!-- billing-details-wrap start -->
                        <div class="billing-details-wrap">
                            <form onsubmit="event.preventDefault(); processCheckout();">
                                <h3 class="shoping-checkboxt-title">Billing Details</h3>
                                <div class="row">
                                    <div class="col-lg-6">
                                        <p class="single-form-row">
                                            <label>User Name <span class="required">*</span></label>
                                            <input required type="text" name="username">
                                        </p>
                                    </div>
                                    <div class="col-lg-6">
                                        <p class="single-form-row">
                                            <label>Email <span class="required">*</span></label>
                                            <input required type="text" name="email">
                                        </p>
                                    </div>
                                    <div class="col-lg-12">
                                        <div class="single-form-row">
                                            <label>Country <span class="required">*</span></label>
                                            <div class="nice-select wide">
                                                <select>
                                                    <option>Select Country...</option>
                                                    <option>Pakistan</option>
                                                    <option>Japan</option>
                                                </select>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-lg-12">
                                        <p class="single-form-row">
                                            <label>Address <span class="required">*</span></label>
                                            <input type="text" required placeholder="House number and street name" name="address">
                                        </p>
                                    </div>   
                                    <div class="col-lg-12">
                                        <p class="single-form-row">
                                            <label>Phone</label>
                                            <input type="text" required name="phone_num">
                                        </p>
                                    </div>
                                    <div class="col-lg-12">
                                        <div class="checkout-box-wrap">
                                            <label><input type="checkbox" id="chekout-box" onchange="togglePasswordField()"> Create an account?</label>
                                            <div class="account-create single-form-row" id="password-field" style="display: none;">
                                                <p>Create an account by entering the information below. If you are a returning customer please login at the top of the page.</p>
                                                <label class="creat-pass">Create account password <span>*</span></label>
                                                <input type="password" class="input-text" name="password" placeholder="Enter password for new account">
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-lg-12">
                                        <p class="single-form-row m-0">
                                            <label>Order notes</label>
                                            <textarea placeholder="Notes about your order, e.g. special notes for delivery." class="checkout-mess" rows="2" cols="5"></textarea>
                                        </p>
                                    </div>
                                </div>
                            </form>
                        </div>
                        <!-- billing-details-wrap end -->
                    </div>
                    <div class="col-lg-6 col-md-6">
                        <!-- your-order-wrapper start -->
                        <div class="your-order-wrapper" style="margin-bottom:30px;">
                            <h3 class="shoping-checkboxt-title">Your Order</h3>
                            <!-- your-order-wrap start-->
                            <div class="your-order-wrap">
                                <!-- your-order-table start -->
                                <div class="your-order-table table-responsive">
                                    <table>
                                        <thead>
                                            <tr>
                                                <th>Product ID</th>
                                                <th class="product-name">Product</th>
                                                <th class="product-total">Total</th>
                                            </tr>							
                                        </thead>
                                        <tbody>
                                            <tr class="cart_item">
                                                <td>M-001</td>
                                                <td class="product-name">
                                                    Men Jacket <strong class="product-quantity"></strong>
                                                </td>
                                                <td class="product-total">
                                                    <span class="amount">$175</span>
                                                </td>
                                            </tr>
                                            <tr class="cart_item">
                                                 <td>M-002</td>
                                                <td class="product-name">
                                                    Bag	<strong class="product-quantity"></strong>
                                                </td>
                                                <td class="product-total">
                                                    <span class="amount">$60</span>
                                                </td>
                                            </tr>
                                        </tbody>
                                        </table>
                                        <table style="margin-top:10px;">
                                            <tr class="cart-subtotal" >
                                                <th>Cart Subtotal</th>
                                                <td><span class="amount">£215.00</span></td>
                                            </tr>
                                            <tr class="shipping">
                                                <th>Shipping</th>
                                                <td>
                                                    <ul>
                                                        <li>
                                                            <input type="radio">
                                                            <label>
                                                                Flat Rate: <span class="amount">£7.00</span>
                                                            </label>
                                                        </li>
                                                        <li>
                                                            <input type="radio">
                                                            <label>Free Shipping:</label>
                                                        </li>
                                                        <li></li>
                                                    </ul>
                                                </td>
                                            </tr>
                                            <tr class="order-total">
                                                <th>Order Total</th>
                                                <td><strong><span class="amount">£215.00</span></strong>
                                                </td>
                                            </tr>								
                                        </table>
                                    
                                </div>
                                <!-- your-order-table end -->
                                
                                <!-- your-order-wrap end -->
                                <div class="payment-method">
                                    <div class="payment-accordion">
                                        <!-- ACCORDION START -->
                                        <div class="payment-container">
                                            <h5 class="payment-title">Select Payment Method</h5>
                                            <div class="bank-details">
                                                <div class="bank-info">
                                                    <p>  <strong>Bank Details: </strong> Bank Name: Mizuho Bank, Shibuya Chuo Branch, Ordinary Account 8754333
                                                    Biscuit Home Co., Ltd.
                                                    </div>
                                                </div>
                                                    
                                                    
                                                    <div class="payment-options">
                                                        <div class="payment-option" onclick="selectPayment('bank-transfer')">
                                                            <input type="radio" required id="bank-transfer" name="payment-method">
                                                            <label for="bank-transfer">Cash On Delivery
                                                            </label>
                                                        </div>
                                                        
                                                        <!-- <div class="payment-option" onclick="selectPayment('credit-card')">
                                                            <input type="radio" id="credit-card" name="payment-method">
                                                        
                                                            <label for="credit-card">Credit Card</label>
                                                        </div>
                                                        
                                                        <div class="payment-option" onclick="selectPayment('paypal')">
                                                            <input type="radio" id="paypal" name="payment-method">
                                                            
                                                            <label for="paypal">PayPal</label>
                                                        </div> -->
                                                    </div>
                                                    
                                                    <button class="confirm-btn" type="submit">Place Order</button>
                                                </div>
                                            </div>
                                <!-- your-order-wrapper start -->
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                <!-- checkout-details-wrapper end -->
                </div>
            </div>
            <!-- content-wraper end -->
            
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
    
        </div>
    </div>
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
        function selectPayment(method) {
            // Uncheck all radio buttons
            document.querySelectorAll('input[name="payment-method"]').forEach(radio => {
                radio.checked = false;
            });
            
            // Check the selected one
            document.getElementById(method).checked = true;
        }
        
        function processPayment() {
            const selectedMethod = document.querySelector('input[name="payment-method"]:checked');
            
            if (!selectedMethod) {
                alert('Please select a payment method.');
                return;
            }
            
            const methodName = selectedMethod.nextElementSibling.nextElementSibling.textContent;
            alert(`Thank you! Your order will be processed using ${methodName}.`);
        }
    </script>

</body>



</html>