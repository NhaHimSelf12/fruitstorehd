<style>
    /* Watermelon Page Specific Styles */
    .wm-container {
        padding: 100px 5% 50px;
        background: linear-gradient(135deg, rgba(255, 235, 238, 0.8) 0%, rgba(200, 230, 201, 0.8) 100%);
        min-height: 100vh;
        font-family: 'Koulen', sans-serif;
    }

    body.dark-mode .wm-container {
        background: linear-gradient(135deg, rgba(40, 15, 20, 0.9) 0%, rgba(15, 30, 20, 0.9) 100%);
    }

    .wm-hero {
        display: flex;
        align-items: center;
        justify-content: space-between;
        background: rgba(255, 255, 255, 0.4);
        backdrop-filter: blur(15px);
        -webkit-backdrop-filter: blur(15px);
        border-radius: 30px;
        padding: 50px;
        box-shadow: 0 8px 32px rgba(0, 0, 0, 0.1);
        border: 1px solid rgba(255, 255, 255, 0.5);
        margin-bottom: 50px;
        flex-wrap: wrap;
        gap: 30px;
        animation: slideIn 1s ease-out;
    }

    body.dark-mode .wm-hero {
        background: rgba(0, 0, 0, 0.4);
        border: 1px solid rgba(255, 255, 255, 0.1);
    }

    .wm-text {
        flex: 1;
        min-width: 300px;
    }

    .wm-text h1 {
        font-size: 4rem;
        background: linear-gradient(to right, #e53935, #ff5252);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        margin-bottom: 20px;
        text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.05);
        line-height: 1.2;
        font-family: "Koulen", sans-serif;
    }

    body.dark-mode .wm-text h1 {
        background: linear-gradient(to right, #ff5252, #ff8a80);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
    }

    .wm-text p {
        font-size: 1.2rem;
        color: #444;
        line-height: 1.8;
        margin-bottom: 30px;
        font-family: 'Battambang', sans-serif;
    }

    body.dark-mode .wm-text p {
        color: #ccc;
    }

    .wm-image-container {
        flex: 1;
        display: flex;
        justify-content: center;
        position: relative;
        min-width: 300px;
    }

    .wm-image {
        width: 380px;
        height: 380px;
        border-radius: 50%;
        object-fit: cover;
        box-shadow: 0 20px 50px rgba(229, 57, 53, 0.4);
        border: 10px solid rgba(255, 255, 255, 0.7);
        animation: float 4s ease-in-out infinite;
    }

    body.dark-mode .wm-image {
        border-color: rgba(255, 255, 255, 0.1);
        box-shadow: 0 20px 50px rgba(229, 57, 53, 0.2);
    }

    .wm-price-tag {
        position: absolute;
        bottom: 20px;
        right: 10%;
        background: #4caf50;
        color: white;
        padding: 15px 30px;
        border-radius: 30px;
        font-size: 1.5rem;
        font-weight: bold;
        box-shadow: 0 10px 20px rgba(76, 175, 80, 0.5);
        transform: rotate(-10deg);
        animation: pulse 2s infinite;
        z-index: 10;
    }

    .btn-buy {
        background: linear-gradient(45deg, #e53935, #ff5252);
        color: white;
        padding: 15px 45px;
        border-radius: 50px;
        font-size: 1.3rem;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 10px;
        transition: all 0.3s ease;
        box-shadow: 0 10px 20px rgba(229, 57, 53, 0.4);
        border: none;
        cursor: pointer;
    }

    .btn-buy:hover {
        transform: translateY(-5px) scale(1.05);
        box-shadow: 0 15px 30px rgba(229, 57, 53, 0.6);
        color: white;
    }

    /* Products Grid */
    .wm-products {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
        gap: 30px;
        margin-top: 40px;
    }

    .wm-card {
        background: rgba(255, 255, 255, 0.6);
        backdrop-filter: blur(10px);
        border-radius: 25px;
        padding: 30px 20px;
        text-align: center;
        transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        border: 1px solid rgba(255, 255, 255, 0.5);
        position: relative;
        overflow: hidden;
    }

    body.dark-mode .wm-card {
        background: rgba(0, 0, 0, 0.4);
        border: 1px solid rgba(255, 255, 255, 0.05);
    }

    .wm-card::before {
        content: '';
        position: absolute;
        top: -50%;
        left: -50%;
        width: 200%;
        height: 200%;
        background: radial-gradient(circle, rgba(255, 255, 255, 0.3) 0%, transparent 60%);
        opacity: 0;
        transition: opacity 0.5s ease;
        pointer-events: none;
    }

    .wm-card:hover::before {
        opacity: 1;
    }

    .wm-card:hover {
        transform: translateY(-15px);
        background: rgba(255, 255, 255, 0.9);
        box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1);
    }

    body.dark-mode .wm-card:hover {
        background: rgba(30, 30, 30, 0.9);
    }

    .wm-card img {
        width: 160px;
        height: 160px;
        border-radius: 50%;
        object-fit: cover;
        margin-bottom: 20px;
        border: 5px solid #4caf50;
        transition: transform 0.5s ease;
        box-shadow: 0 10px 20px rgba(0, 0, 0, 0.1);
    }

    .wm-card:hover img {
        transform: rotate(15deg) scale(1.1);
    }

    .wm-card h3 {
        color: #2e7d32;
        font-size: 1.6rem;
        margin-bottom: 10px;
    }

    body.dark-mode .wm-card h3 {
        color: #81c784;
    }

    .wm-card p {
        color: #555;
        font-family: 'Battambang', sans-serif;
        font-size: 1rem;
        margin-bottom: 20px;
        line-height: 1.6;
    }

    body.dark-mode .wm-card p {
        color: #bbb;
    }

    .wm-action {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-top: 20px;
        padding-top: 15px;
        border-top: 1px dashed rgba(0, 0, 0, 0.1);
    }

    body.dark-mode .wm-action {
        border-top: 1px dashed rgba(255, 255, 255, 0.1);
    }

    .wm-action .price {
        font-size: 1.4rem;
        color: #e53935;
        font-weight: bold;
    }

    body.dark-mode .wm-action .price {
        color: #ff5252;
    }

    .btn-add {
        background: #4caf50;
        color: white;
        border: none;
        padding: 10px 25px;
        border-radius: 25px;
        cursor: pointer;
        transition: all 0.3s ease;
        font-family: 'Koulen', sans-serif;
        font-size: 1.1rem;
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .btn-add:hover {
        background: #388e3c;
        box-shadow: 0 8px 20px rgba(76, 175, 80, 0.4);
        transform: translateY(-2px);
    }

    /* Section Title */
    .wm-title {
        text-align: center;
        font-size: 2.8rem;
        margin: 60px 0 30px;
        color: #2e7d32;
        text-shadow: 1px 1px 2px rgba(0, 0, 0, 0.1);
        position: relative;
        display: inline-block;
        left: 50%;
        transform: translateX(-50%);
    }

    body.dark-mode .wm-title {
        color: #81c784;
    }

    .wm-title::after {
        content: '';
        position: absolute;
        bottom: -10px;
        left: 20%;
        width: 60%;
        height: 4px;
        background: linear-gradient(90deg, transparent, #4caf50, transparent);
        border-radius: 2px;
    }

    /* Animations */
    @keyframes slideIn {
        from {
            opacity: 0;
            transform: translateY(40px);
        }

        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    @keyframes float {
        0% {
            transform: translateY(0px);
        }

        50% {
            transform: translateY(-15px);
        }

        100% {
            transform: translateY(0px);
        }
    }

    @keyframes pulse {
        0% {
            transform: scale(1) rotate(-10deg);
        }

        50% {
            transform: scale(1.08) rotate(-10deg);
        }

        100% {
            transform: scale(1) rotate(-10deg);
        }
    }

    /* Responsive */
    @media (max-width: 768px) {
        .wm-hero {
            flex-direction: column;
            text-align: center;
            padding: 30px 20px;
        }

        .wm-text h1 {
            font-size: 2.8rem;
        }

        .wm-image {
            width: 280px;
            height: 280px;
        }

        .wm-price-tag {
            bottom: 10px;
            right: 5%;
            font-size: 1.2rem;
        }
    }
</style>

<div class="wm-container">
    <div class="wm-hero">
        <div class="wm-text">
            <h1>ផ្លែទំពាំងបាយជូរធម្មជាតិ ១០០%</h1>
            <p>ផ្លែទំពាំងបាយជូរស្រស់ៗដាំដោយកសិករខ្មែរយើងផ្ទាល់ គ្មានជាតិគីមី ជួយសម្រួលដល់សុខភាព
                និងផ្តល់ជាតិទឹកគ្រប់គ្រាន់សម្រាប់រាងកាយ។ ធានាគុណភាពនិងរសជាតិឆ្ងាញ់ពិសា ត្រជាក់ចិត្តពេលទទួលទាន។</p>
            <button class="btn-buy" onclick="addToCart('ផ្លែទំពាំងបាយជូរ', 2.50, 'images/grape.jpg')"><i
                    class="fas fa-shopping-cart"></i>
                ទិញឥឡូវនេះ</button>
            <button class="btn-buy" onclick="window.history.back()">ត្រលប់ក្រោយ</button>
        </div>
        <div class="wm-image-container">
            <img src="images/grape.jpg" alt="ផ្លែទំពាំងបាយជូរ" class="wm-image">
            <div class="wm-price-tag">២.៥០$ / គីឡូ</div>
        </div>
    </div>

    <h2 class="wm-title">ផលិតផលផ្លែទំពាំងបាយជូរផ្សេងៗទៀត</h2>

    <div class="wm-products">
        <div class="wm-card">
            <img src="images/greengrape.jpg" alt="ផ្លែទំពាំងបាយជូរខៀវ">
            <h3>ផ្លែទំពាំងបាយជូរខៀវ</h3>
            <p>ផ្លែទំពាំងបាយជូរខៀវផ្អែមប្លែក ជំនួយដល់សុខភាពភ្នែកនិងស្បែក សំបូរទៅដោយវីតាមីន។</p>
            <div class="wm-action">
                <span class="price">២.០០$ / គីឡូ</span>
                <button class="btn-add" onclick="addToCart('ផ្លែទំពាំងបាយជូរខៀវ', 2.00, 'images/greengrape.jpg')"><i
                        class="fas fa-plus"></i>
                    កន្ត្រក</button>
            </div>
        </div>

        <div class="wm-card">
            <img src="images/redgrape.jpg" alt="ផ្លែទំពាំងបាយជូរក្រហម">
            <h3>ផ្លែទំពាំងបាយជូរក្រហម</h3>
            <p>ងាយស្រួលទទួលទាន រសជាតិផ្អែម ត្រជាក់ចិត្តសាកសមសម្រាប់កុមារ។</p>
            <div class="wm-action">
                <span class="price">២.៥០$ / គីឡូ</span>
                <button class="btn-add" onclick="addToCart('ផ្លែទំពាំងបាយជូរក្រហម', 2.50, 'images/redgrape.jpg')"><i
                        class="fas fa-plus"></i>
                    កន្ត្រក</button>
            </div>
        </div>

        <div class="wm-card">
            <img src="images/grape.jpg" alt="ទំពាំងបាយជូរខ្មៅ">
            <h3>ទំពាំងបាយជូរខ្មៅ</h3>
            <p>ទំពាំងបាយជូរខ្មៅផ្អែមប្លែក ជំនួយដល់សុខភាពភ្នែកនិងស្បែក សំបូរទៅដោយវីតាមីន។</p>
            <div class="wm-action">
                <span class="price">២.៥០$ / កែវ</span>
                <button class="btn-add" onclick="addToCart('ទំពាំងបាយជូរខ្មៅ', 1.50, 'images/grape.jpg')"><i
                        class="fas fa-plus"></i>
                    កន្ត្រក</button>
            </div>
        </div>
    </div>
</div>