<style>
    .cart-container {
        max-width: 1000px;
        margin: 120px auto 50px;
        padding: 30px;
        background: var(--card-bg);
        border-radius: 15px;
        box-shadow: 0 10px 30px var(--card-shadow);
        animation: fadeIn 0.5s ease-out;
    }

    .cart-title {
        font-family: 'Koulen', sans-serif;
        color: var(--primary-color);
        text-align: center;
        font-size: 2.5rem;
        margin-bottom: 30px;
    }

    .cart-table {
        width: 100%;
        border-collapse: collapse;
        margin-bottom: 30px;
    }

    .cart-table th,
    .cart-table td {
        padding: 15px;
        text-align: left;
        border-bottom: 1px solid var(--nav-shadow);
        color: var(--text-color);
    }

    .cart-table th {
        font-family: 'Koulen', sans-serif;
        font-size: 1.2rem;
    }

    .cart-item-img {
        width: 80px;
        height: 80px;
        object-fit: cover;
        border-radius: 10px;
        border: 2px solid var(--primary-color);
    }

    .quantity-control {
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .qty-btn {
        background: var(--nav-shadow);
        color: var(--text-color);
        border: none;
        width: 30px;
        height: 30px;
        border-radius: 5px;
        cursor: pointer;
        font-size: 1.2rem;
        transition: 0.3s;
    }

    .qty-btn:hover {
        background: var(--primary-color);
        color: white;
    }

    .remove-btn {
        color: #e53935;
        background: rgba(229, 57, 53, 0.1);
        border: none;
        cursor: pointer;
        font-size: 1.2rem;
        width: 40px;
        height: 40px;
        border-radius: 50%;
        transition: 0.3s;
    }

    .remove-btn:hover {
        background: #e53935;
        color: white;
        transform: scale(1.1);
    }

    .cart-summary {
        text-align: right;
        font-size: 1.8rem;
        font-weight: bold;
        color: var(--text-color);
        margin-bottom: 20px;
        font-family: 'Battambang', sans-serif;
    }

    .checkout-btn {
        background: linear-gradient(45deg, #4caf50, #2e7d32);
        color: white;
        padding: 15px 40px;
        border-radius: 50px;
        font-size: 1.2rem;
        border: none;
        cursor: pointer;
        float: right;
        text-decoration: none;
        font-family: 'Koulen', sans-serif;
        box-shadow: 0 5px 15px rgba(76, 175, 80, 0.4);
        transition: transform 0.3s, box-shadow 0.3s;
    }

    .checkout-btn:hover {
        transform: translateY(-3px);
        box-shadow: 0 8px 20px rgba(76, 175, 80, 0.6);
        color: white;
    }

    #empty-cart-msg {
        text-align: center;
        font-size: 1.5rem;
        color: var(--card-text);
        padding: 50px;
        font-family: 'Battambang', sans-serif;
    }

    @media (max-width: 768px) {

        .cart-table th:nth-child(3),
        .cart-table td:nth-child(3),
        .cart-table th:nth-child(5),
        .cart-table td:nth-child(5) {
            display: none;
            /* Hide price and total on very small screens to fit */
        }
    }
</style>

<div class="cart-container">
    <h1 class="cart-title"><i class="fas fa-shopping-cart"></i> កន្ត្រកទំនិញរបស់អ្នក</h1>

    <div id="cart-content">
        <table class="cart-table" id="cart-table">
            <thead>
                <tr>
                    <th>ផលិតផល</th>
                    <th>ឈ្មោះ</th>
                    <th>តម្លៃ</th>
                    <th>ចំនួន</th>
                    <th>សរុប</th>
                    <th>លុបចេញ</th>
                </tr>
            </thead>
            <tbody id="cart-items-body">
                <!-- Items will be injected here via JS -->
            </tbody>
        </table>

        <div class="cart-summary">
            សរុបទឹកប្រាក់: <span id="cart-total-price" style="color: #e53935;">0.00$</span>
        </div>

        <button class="checkout-btn" onclick="checkout()"><i class="fas fa-check-circle"></i>
            ធ្វើការទូទាត់ប្រាក់</button>
        <button class="checkout-btn" onclick="history.back()"><i class="fas fa-arrow-left"></i>
            ត្រឡប់ក្រោយ</button>
        <div style="clear: both;"></div>
    </div>

    <div id="empty-cart-msg" style="display: none;">
        <i class="fas fa-box-open" style="font-size: 5rem; color: #ccc; margin-bottom: 20px;"></i>
        <p>កន្ត្រករបស់អ្នកទទេស្អាត។ សូមត្រឡប់ទៅទិញទំនិញ!</p>
        <a href="index.php?T=defualt&P=Products" class="checkout-btn"
            style="float: none; display: inline-block; margin-top: 30px;">ទិញទំនិញឥឡូវនេះ</a>
    </div>
</div>

<script>
    // អនុគមន៍សម្រាប់បង្ហាញផលិតផលដែលមានក្នុងកន្ត្រក (Render Cart Items)
    function renderCart() {
        const cartBody = document.getElementById('cart-items-body');
        const cartContent = document.getElementById('cart-content');
        const emptyMsg = document.getElementById('empty-cart-msg');
        const totalPriceEl = document.getElementById('cart-total-price');

        if (!cartBody) return;

        cartBody.innerHTML = ''; // លុបទិន្នន័យចាស់ចោលមុននឹងបង្ហាញថ្មី
        let total = 0; // អថេរសម្រាប់គណនាតម្លៃសរុប

        // ពិនិត្យមើលថាតើមានទំនិញក្នុងកន្ត្រកដែរឬទេ
        if (!window.cartItems || window.cartItems.length === 0) {
            cartContent.style.display = 'none';
            emptyMsg.style.display = 'block';
            return;
        } else {
            cartContent.style.display = 'block';
            emptyMsg.style.display = 'none';
        }

        // អូសទាញទិន្នន័យពី LocalStorage មកបង្ហាញម្តងមួយៗ
        window.cartItems.forEach((item, index) => {
            let itemTotal = parseFloat(item.price) * parseInt(item.quantity); // គណនាតម្លៃសរុបតាមផលិតផល
            total += itemTotal; // បូកចូលតម្លៃសរុបទាំងអស់

            // បញ្ចូលកូដ HTML សម្រាប់តារាងផលិតផលនីមួយៗ
            cartBody.innerHTML += `
                <tr>
                    <td><img src="${item.image}" class="cart-item-img" alt="${item.name}"></td>
                    <td style="font-family: 'Battambang', sans-serif;">${item.name}</td>
                    <td style="font-weight: bold; color: var(--primary-color);">${parseFloat(item.price).toFixed(2)}$</td>
                    <td>
                        <div class="quantity-control">
                            <button class="qty-btn" onclick="updateQty(${index}, -1)">-</button>
                            <span style="font-weight: bold;">${item.quantity}</span>
                            <button class="qty-btn" onclick="updateQty(${index}, 1)">+</button>
                        </div>
                    </td>
                    <td style="font-weight: bold; color: #e53935;">${itemTotal.toFixed(2)}$</td>
                    <td><button class="remove-btn" onclick="removeItem(${index})"><i class="fas fa-trash"></i></button></td>
                </tr>
            `;
        });

        totalPriceEl.innerText = total.toFixed(2) + '$'; // បង្ហាញតម្លៃសរុបជាទឹកប្រាក់
    }

    // អនុគមន៍សម្រាប់បន្ថែម ឬបន្ថយចំនួនទំនិញ (Increase/Decrease Quantity)
    window.updateQty = function (index, change) {
        if (window.cartItems[index].quantity + change > 0) {
            window.cartItems[index].quantity += change;
            saveAndRender();
        } else if (window.cartItems[index].quantity + change === 0) {
            removeItem(index);
        }
    }

    // អនុគមន៍សម្រាប់លុបផលិតផលចេញពីកន្ត្រកទាំងស្រុង (Remove Item)
    window.removeItem = function (index) {
        if (confirm('តើអ្នកពិតជាចង់លុបផលិតផលនេះចេញពីកន្ត្រកមែនទេ?')) {
            window.cartItems.splice(index, 1);
            saveAndRender();
        }
    }

    // អនុគមន៍សម្រាប់រក្សាទុកទិន្នន័យថ្មី និងបង្ហាញឡើងវិញ (Save and Update UI)
    function saveAndRender() {
        localStorage.setItem('fruitCart', JSON.stringify(window.cartItems));
        if (window.updateCartCount) window.updateCartCount();
        renderCart();
    }

    // អនុគមន៍សម្រាប់បញ្ជូនទៅកាន់ទំព័រទូទាត់ប្រាក់ (Checkout Function)
    window.checkout = function () {
        window.location.href = 'index.php?T=defualt&P=Checkout';
    }

    // ស្តាប់ការផ្លាស់ប្តូរទិន្នន័យបើសិនជាមានការអាប់ដេតពី Tab ផ្សេង (Listen to Storage changes)
    window.addEventListener('storage', (e) => {
        if (e.key === 'fruitCart') {
            window.cartItems = JSON.parse(e.newValue) || [];
            renderCart();
            if (window.updateCartCount) window.updateCartCount();
        }
    });

    renderCart();
</script>