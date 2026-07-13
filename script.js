
// 🧩 Ensure session_id is stable (same for this user)
if (!localStorage.getItem('session_id')) {
    // Generate a random session ID if not exists
    localStorage.setItem('session_id', 'session_' + Date.now() + '_' + Math.random().toString(36).substr(2, 9));
}

$(document).on('click', '.add-to-cart', function (e) {
    e.preventDefault();
    console.log("🛒 Add to cart clicked!");

    const product = {
        id: $(this).data('id'),
        name: $(this).data('name'),
        price: parseFloat($(this).data('price')) || 0,
        image: $(this).data('image') || 'assets/images/product/default.jpg',
        quantity: 1
    };

    console.log("🧩 Adding Product:", product);

    let cart = JSON.parse(localStorage.getItem('cart')) || [];
    const existing = cart.find(item => item.id === product.id);

    if (existing) {
        existing.quantity += 1;
    } else {
        cart.push(product);
    }

    localStorage.setItem('cart', JSON.stringify(cart));
    updateMiniCart();
    syncCartWithBackend(cart);
});


// 🧩 2️⃣ UPDATE MINI CART DISPLAY
function updateMiniCart() {
    const cart = JSON.parse(localStorage.getItem('cart')) || [];
    const count = cart.reduce((sum, item) => sum + item.quantity, 0);
    $('#cart-btn').html(`<i class="fa fa-shopping-cart"></i> Cart (${count})`);

    const $container = $('#mini-cart-container');

    if (cart.length === 0) {
        $container.html(`
            <p class="text-center p-3">🛒 Your cart is empty</p>
        `);
        return;
    }

    let total = 0;
    let html = '<ul class="mini-cart-content" style="max-height:220px; overflow-y:auto;">';

    cart.forEach((item, index) => {
        console.log(item.image);
        const price = parseFloat(item.price) || 0;
        total += price * item.quantity;

        html += `
        <li class="mini-cart-item d-flex align-items-center" style="margin-bottom:8px;">
        <img src="${item.image ? item.image : 'assets/images/product/default.jpg'}" 
            width="50" height="50" 
            style="margin-right:10px; border-radius:5px;">

            <div style="flex:1;">
                <strong>${item.name}</strong><br>
                <div>Qty: 
                    <button class="btn btn-sm btn-outline-secondary decrease-qty" data-index="${index}">-</button>
                    <span class="mx-1">${item.quantity}</span>
                    <button class="btn btn-sm btn-outline-secondary increase-qty" data-index="${index}">+</button>
                </div>
                <small>$${price.toFixed(2)} each</small>
            </div>
            <button class="btn btn-sm my-own remove-item" data-index="${index}">
                <i class="fa fa-trash" style="color: black;"></i>
            </button>
        </li>`;
    });

    html += `
        <li style="border-top:1px solid #ccc; margin-top:5px; padding-top:5px;">
            <strong>Total: $${total.toFixed(2)}</strong>
        </li>
        <li class="text-center mt-2">
            <button class="btn btn-sm btn-outline-danger clear-cart">Clear Cart</button>
            <a href="checkout.php" class="btn btn-sm btn-dark ms-2">Checkout</a>
        </li>
    </ul>`;

    $container.html(html);
}


// 🧩 3️⃣ QUANTITY INCREASE / DECREASE
$(document).on('click', '.increase-qty, .decrease-qty', function (e) {
    e.preventDefault();
    e.stopPropagation();
    
    const index = $(this).data('index');
    let cart = JSON.parse(localStorage.getItem('cart')) || [];

    if (!cart[index]) return;
    
    if ($(this).hasClass('increase-qty')) {
        cart[index].quantity += 1;
    } else if ($(this).hasClass('decrease-qty')) {
        if (cart[index].quantity > 1) {
            cart[index].quantity -= 1;
        } else {
            // Remove item if quantity becomes 0
            cart.splice(index, 1);
        }
    }

    localStorage.setItem('cart', JSON.stringify(cart));
    updateMiniCart();
    syncCartWithBackend(cart);
});


// 🧩 4️⃣ REMOVE SINGLE ITEM
$(document).on('click', '.remove-item', function (e) {
    e.preventDefault();
    e.stopPropagation();
    
    const index = $(this).data('index');
    let cart = JSON.parse(localStorage.getItem('cart')) || [];

    if (cart[index]) {
        cart.splice(index, 1);
    }

    localStorage.setItem('cart', JSON.stringify(cart));
    updateMiniCart();
    syncCartWithBackend(cart);
});


// 🧩 5️⃣ CLEAR ENTIRE CART
$(document).on('click', '.clear-cart', function () {
    if (confirm("🗑️ Are you sure you want to clear your cart?")) {
        localStorage.removeItem('cart');
        updateMiniCart();
        syncCartWithBackend([]);
    }
});


function syncCartWithBackend(cart) {
    fetch('sync-cart.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({
            cart: cart,
            session_id: localStorage.getItem('session_id') || ''
        })
    })
    .then(res => res.json())
    .then(data => {
        console.log("✅ Cart Sync Response:", data);
        if (data.status === "error") {
            alert("⚠️ Cart Sync Failed: " + data.message);
        }
    })
    .catch(err => {
        console.error("❌ Cart Sync Error:", err);
    });
}


// 🛒 7️⃣ TOGGLE MINI CART DROPDOWN
$(document).on('click', '#cart-btn', function (e) {
    e.preventDefault();
    console.log("🛒 Cart button clicked!");
    const dropdown = $(this).closest('.btn-group').find('.dropdown-menu');
    dropdown.toggleClass('show');
    console.log("🛒 Dropdown toggled, show class:", dropdown.hasClass('show'));

    $(document).on('click.cartOutside', function (event) {
        if (!$(event.target).closest('.btn-group').length) {
            dropdown.removeClass('show');
            $(document).off('click.cartOutside');
        }
    });
});


// 🧩 8️⃣ PAGE LOAD INITIALIZATION
$(document).ready(function () {
    console.log("🌀 Initializing Cart...");
    console.log("jQuery version:", $.fn.jquery);
    console.log("Document ready fired");
    
    updateMiniCart();

    const cart = JSON.parse(localStorage.getItem('cart'));
    if (cart && cart.length > 0) {
        syncCartWithBackend(cart);
    }
    
    // Debug: Check if cart button exists
    if ($('#cart-btn').length) {
        console.log("✅ Cart button found");
    } else {
        console.log("❌ Cart button not found");
    }
    
    // Debug: Check if add to cart buttons exist
    const addToCartButtons = $('.add-to-cart');
    console.log("Add to cart buttons found:", addToCartButtons.length);
    
    // Test click on first add to cart button
    if (addToCartButtons.length > 0) {
        console.log("First add to cart button data:", {
            id: addToCartButtons.first().data('id'),
            name: addToCartButtons.first().data('name'),
            price: addToCartButtons.first().data('price'),
            image: addToCartButtons.first().data('image')
        });
    }
});


// 📌 9️⃣ STICKY HEADER
window.addEventListener("scroll", function () {
    const header = document.getElementById("headerBottom");
    if (!header) return;
    if (window.scrollY > 50) {
        header.style.position = "fixed";
        header.style.top = "0";
        header.style.left = "0";
        header.style.right = "0";
        header.style.zIndex = "999";
        header.style.background = "#fff";
    } else {
        header.style.position = "relative";
    }
});

