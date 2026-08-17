<style>
    /* Out of Stock Page Specific Styles */
    .out-stock-container {
        display: flex;
        align-items: center;
        justify-content: center;
        min-height: 80vh;
        padding: 40px 20px;
        background: radial-gradient(circle at center, rgba(255, 235, 238, 0.8) 0%, rgba(240, 240, 240, 0.8) 100%);
        font-family: 'Koulen', sans-serif;
    }

    body.dark-mode .out-stock-container {
        background: radial-gradient(circle at center, rgba(80, 30, 30, 0.4) 0%, rgba(20, 20, 20, 0.9) 100%);
    }

    .out-stock-card {
        background: rgba(255, 255, 255, 0.6);
        backdrop-filter: blur(20px);
        -webkit-backdrop-filter: blur(20px);
        border-radius: 30px;
        padding: 60px 40px;
        text-align: center;
        box-shadow: 0 15px 35px rgba(0, 0, 0, 0.1);
        border: 1px solid rgba(255, 255, 255, 0.8);
        max-width: 650px;
        width: 100%;
        animation: dropIn 0.8s cubic-bezier(0.175, 0.885, 0.32, 1.275);
    }

    body.dark-mode .out-stock-card {
        background: rgba(40, 40, 40, 0.6);
        border: 1px solid rgba(255, 255, 255, 0.1);
        box-shadow: 0 15px 35px rgba(0, 0, 0, 0.5);
    }

    .icon-wrapper {
        position: relative;
        width: 160px;
        height: 160px;
        margin: 0 auto 30px;
        background: linear-gradient(135deg, #ff9a9e 0%, #fecfef 99%, #fecfef 100%);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        box-shadow: 0 10px 25px rgba(255, 154, 158, 0.5);
        animation: pulseStock 2s infinite;
    }

    body.dark-mode .icon-wrapper {
        background: linear-gradient(135deg, #b71c1c 0%, #e53935 100%);
        box-shadow: 0 10px 25px rgba(183, 28, 28, 0.5);
    }

    .icon-wrapper i {
        font-size: 5.5rem;
        color: #fff;
        text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.2);
        animation: floatIcon 3s ease-in-out infinite;
    }

    .out-stock-title {
        font-size: 3.5rem;
        background: linear-gradient(to right, #d32f2f, #ff5252);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        margin-bottom: 20px;
        text-shadow: 1px 1px 2px rgba(0, 0, 0, 0.05);
        line-height: 1.2;
    }

    body.dark-mode .out-stock-title {
        background: linear-gradient(to right, #ff5252, #ff8a80);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
    }

    .out-stock-desc {
        font-size: 1.25rem;
        color: #555;
        font-family: 'Battambang', sans-serif;
        margin-bottom: 40px;
        line-height: 1.8;
    }

    body.dark-mode .out-stock-desc {
        color: #ccc;
    }

    .btn-return {
        display: inline-flex;
        align-items: center;
        gap: 12px;
        padding: 16px 45px;
        background: linear-gradient(45deg, #4caf50, #81c784);
        color: white;
        border-radius: 50px;
        text-decoration: none;
        font-size: 1.4rem;
        font-family: 'Koulen', sans-serif;
        transition: all 0.3s ease;
        box-shadow: 0 10px 20px rgba(76, 175, 80, 0.4);
        border: none;
        cursor: pointer;
    }

    body.dark-mode .btn-return {
        background: linear-gradient(45deg, #2e7d32, #4caf50);
        box-shadow: 0 10px 20px rgba(46, 125, 50, 0.4);
    }

    .btn-return:hover {
        transform: translateY(-5px) scale(1.05);
        box-shadow: 0 15px 30px rgba(76, 175, 80, 0.6);
        color: white;
        text-decoration: none;
    }

    .btn-return i {
        transition: transform 0.3s ease;
    }

    .btn-return:hover i {
        transform: translateX(-5px);
    }

    .suggestions {
        margin-top: 40px;
        border-top: 1px dashed rgba(0, 0, 0, 0.15);
        padding-top: 25px;
    }

    body.dark-mode .suggestions {
        border-top: 1px dashed rgba(255, 255, 255, 0.15);
    }

    .suggestions p {
        font-family: 'Battambang', sans-serif;
        color: #777;
        margin-bottom: 20px;
        font-size: 1.1rem;
    }

    body.dark-mode .suggestions p {
        color: #bbb;
    }

    .suggested-links {
        display: flex;
        justify-content: center;
        gap: 15px;
        flex-wrap: wrap;
    }

    .suggested-link {
        padding: 10px 25px;
        background: rgba(0, 0, 0, 0.05);
        border-radius: 30px;
        color: #444;
        font-family: 'Battambang', sans-serif;
        text-decoration: none;
        transition: all 0.3s ease;
        border: 1px solid transparent;
    }

    body.dark-mode .suggested-link {
        background: rgba(255, 255, 255, 0.05);
        color: #eee;
    }

    .suggested-link:hover {
        background: #fff;
        color: #ff5252;
        border-color: #ff5252;
        box-shadow: 0 5px 15px rgba(255, 82, 82, 0.2);
        transform: translateY(-3px);
    }

    body.dark-mode .suggested-link:hover {
        background: rgba(255, 82, 82, 0.2);
        color: #ff5252;
        border-color: #ff5252;
    }

    /* Animations */
    @keyframes dropIn {
        0% {
            opacity: 0;
            transform: translateY(-50px) scale(0.9);
        }

        100% {
            opacity: 1;
            transform: translateY(0) scale(1);
        }
    }

    @keyframes pulseStock {
        0% {
            box-shadow: 0 0 0 0 rgba(255, 154, 158, 0.7);
        }

        70% {
            box-shadow: 0 0 0 25px rgba(255, 154, 158, 0);
        }

        100% {
            box-shadow: 0 0 0 0 rgba(255, 154, 158, 0);
        }
    }

    @keyframes floatIcon {
        0% {
            transform: translateY(0px);
        }

        50% {
            transform: translateY(-10px);
        }

        100% {
            transform: translateY(0px);
        }
    }

    /* Responsive */
    @media (max-width: 768px) {
        .out-stock-card {
            padding: 40px 20px;
        }

        .out-stock-title {
            font-size: 2.5rem;
        }

        .icon-wrapper {
            width: 120px;
            height: 120px;
        }

        .icon-wrapper i {
            font-size: 4rem;
        }

        .btn-return {
            padding: 12px 30px;
            font-size: 1.2rem;
        }
    }
</style>

<div class="out-stock-container">
    <div class="out-stock-card">
        <div class="icon-wrapper">
            <i class="fas fa-box-open"></i>
        </div>
        <h1 class="out-stock-title">សុំទោស! អីវ៉ាន់អស់ពីស្តុក</h1>
        <p class="out-stock-desc">
            សូមអភ័យទោសផងអតិថិជនជាទីស្រលាញ់! ផលិតផលដែលលោកអ្នកកំពុងស្វែងរក ត្រូវបានលក់អស់ពីស្តុកហើយនៅពេលនេះ។
            សូមរង់ចាំការនាំចូលបន្ថែមនៅពេលក្រោយ ឬអាចស្វែងរកផលិតផលផ្សេងៗទៀត។
        </p>
        <button onclick="window.history.back()" class="btn-return"
            style="margin-right: 15px; background: linear-gradient(45deg, #757575, #9e9e9e); box-shadow: 0 10px 20px rgba(158, 158, 158, 0.4);">
            <i class="fas fa-undo"></i> ត្រលប់ក្រោយ
        </button>
        <a href="index.php?P=Home" class="btn-return">
            <i class="fas fa-home"></i> ទៅកាន់ទំព័រដើម
        </a>

        <div class="suggestions">
            <p>អ្នកអាចចូលមើលផលិតផលដែលកំពុងពេញនិយម៖</p>
            <div class="suggested-links">
                <a href="index.php?P=Grape" class="suggested-link">ទំពាំងបាយជូរ</a>
                <a href="index.php?P=Apple" class="suggested-link">ផ្លែប៉ោម</a>
                <a href="index.php?P=Watermelen" class="suggested-link">ផ្លែឪឡឹក</a>
            </div>
        </div>
    </div>
</div>