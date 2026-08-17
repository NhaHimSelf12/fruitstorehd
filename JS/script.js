// Cart functionality
window.cartItems = JSON.parse(localStorage.getItem('fruitCart')) || [];

window.updateCartCount = function() {
    const cartCountEl = document.getElementById('cart-count');
    if (cartCountEl) {
        let totalItems = window.cartItems.reduce((sum, item) => sum + item.quantity, 0);
        cartCountEl.innerText = totalItems;
        if (totalItems > 0) {
            cartCountEl.style.display = 'block';
        } else {
            cartCountEl.style.display = 'none';
        }
    }
};

window.addToCart = function(name, price, image) {
    let existingItem = window.cartItems.find(item => item.name === name);
    if (existingItem) {
        existingItem.quantity += 1;
    } else {
        window.cartItems.push({ name, price, image, quantity: 1 });
    }
    localStorage.setItem('fruitCart', JSON.stringify(window.cartItems));
    window.updateCartCount();
    
    // Create a temporary "fly-to-cart" effect or just a nice alert
    alert('បានបន្ថែម ' + name + ' ចូលកន្ត្រកដោយជោគជ័យ!');
};

document.addEventListener('DOMContentLoaded', () => {
    // Initialize cart count
    window.updateCartCount();

    const card = document.getElementById('card-wrapper');
    const inputNum = document.getElementById('input-number');
    const inputName = document.getElementById('input-name');
    const inputMonth = document.getElementById('input-month');
    const inputYear = document.getElementById('input-year');
    const inputCVV = document.getElementById('input-cvv');
    const payBtn = document.getElementById('btn-pay');

    // Only add event listeners if the elements exist (i.e. we are on the payment page)
    if (card && inputNum && inputName && inputMonth && inputYear && inputCVV && payBtn) {
        // Flip to back when CVV focused
        inputCVV.addEventListener('focus', () => card.style.transform = 'rotateY(180deg)');
        inputCVV.addEventListener('blur', () => card.style.transform = 'rotateY(0deg)');

        // Real-time Number Formatting
        inputNum.addEventListener('input', (e) => {
            let val = e.target.value.replace(/\D/g, ''); // numbers only
            let formatted = val.match(/.{1,4}/g)?.join(' ') || '';
            e.target.value = formatted;
            document.getElementById('display-number').innerText = formatted || '#### #### #### ####';
        });

        // Real-time Name Update
        inputName.addEventListener('input', (e) => {
            let val = e.target.value.toUpperCase();
            document.getElementById('display-name').innerText = val || 'FULL NAME';
            document.getElementById('display-signature').innerText = val;
        });

        // Expiry Date Update
        const updateExpiry = () => {
            const m = inputMonth.value || 'MM';
            const y = inputYear.value || 'YY';
            document.getElementById('display-date').innerText = `${m}/${y}`;
        };
        inputMonth.addEventListener('change', updateExpiry);
        inputYear.addEventListener('change', updateExpiry);

        // CVV Update
        inputCVV.addEventListener('input', (e) => {
            document.getElementById('display-cvv').innerText = e.target.value || '***';
        });

        // Alert Pay Button
        payBtn.addEventListener('click', () => {
            const valNum = inputNum.value;
            const valName = inputName.value;
            const valMonth = inputMonth.value;
            const valYear = inputYear.value;
            const valCVV = inputCVV.value;

            if (valNum.length < 19 || valName === "" || !valMonth || !valYear || valCVV.length < 3) {
                alert("សូមបំពេញព័ត៌មានកាតឱ្យបានត្រឹមត្រូវ!");
            } else {
                alert("Your payment success! 🎉");
            }
        });
    }

    // Mobile Menu Toggle
    const menuBtn = document.getElementById('menu-btn');
    const navLinks = document.querySelector('.nav-links');
    
    if (menuBtn && navLinks) {
        menuBtn.addEventListener('click', () => {
            navLinks.classList.toggle('active');
            const icon = menuBtn.querySelector('i');
            if (icon) {
                icon.classList.toggle('fa-bars');
                icon.classList.toggle('fa-xmark');
            }
        });
    }

    // Dark Mode Toggle Logic
    const themeToggle = document.getElementById('theme-toggle');
    const themeIcon = document.getElementById('theme-icon');
    
    // Check local storage for theme
    const currentTheme = localStorage.getItem('theme');
    if (currentTheme === 'dark') {
        document.body.classList.add('dark-mode');
        if (themeIcon) {
            themeIcon.classList.remove('fa-moon');
            themeIcon.classList.add('fa-sun');
        }
    }
    
    if (themeToggle) {
        themeToggle.addEventListener('click', () => {
            document.body.classList.toggle('dark-mode');
            
            if (document.body.classList.contains('dark-mode')) {
                localStorage.setItem('theme', 'dark');
                if (themeIcon) {
                    themeIcon.classList.remove('fa-moon');
                    themeIcon.classList.add('fa-sun');
                }
            } else {
                localStorage.setItem('theme', 'light');
                if (themeIcon) {
                    themeIcon.classList.remove('fa-sun');
                    themeIcon.classList.add('fa-moon');
                }
            }
        });
    }
});