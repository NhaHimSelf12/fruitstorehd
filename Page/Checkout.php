<style>
    .checkout-container {
        max-width: 600px;
        margin: 120px auto 50px;
        padding: 40px 30px;
        background: var(--card-bg);
        border-radius: 20px;
        box-shadow: 0 15px 40px var(--card-shadow);
        animation: fadeIn 0.5s ease-out;
        font-family: 'Battambang', 'Koulen', sans-serif;
    }
    .checkout-title {
        font-family: 'Koulen', sans-serif;
        color: var(--primary-color);
        text-align: center;
        font-size: 2.5rem;
        margin-bottom: 30px;
    }
    .form-group {
        margin-bottom: 25px;
    }
    .form-group label {
        display: block;
        margin-bottom: 10px;
        color: var(--text-color);
        font-weight: 600;
        font-size: 1.1rem;
    }
    .form-group input {
        width: 100%;
        padding: 15px;
        border: 2px solid var(--nav-shadow);
        border-radius: 12px;
        font-size: 1rem;
        background: var(--bg-color);
        color: var(--text-color);
        transition: 0.3s;
        font-family: 'Battambang', sans-serif;
    }
    .form-group input:focus {
        outline: none;
        border-color: var(--primary-color);
        box-shadow: 0 0 0 4px rgba(36, 180, 60, 0.1);
    }
    .payment-methods {
        margin-top: 40px;
        border-top: 1px dashed var(--nav-shadow);
        padding-top: 30px;
        text-align: center;
    }
    .payment-methods h3 {
        margin-bottom: 25px;
        color: var(--text-color);
        font-size: 1.4rem;
    }
    .payment-options {
        display: flex;
        justify-content: center;
        gap: 25px;
    }
    .payment-btn {
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        padding: 20px;
        border: 2px solid var(--nav-shadow);
        border-radius: 15px;
        background: transparent;
        cursor: pointer;
        transition: all 0.3s ease;
        color: var(--text-color);
        text-decoration: none;
        width: 160px;
        font-weight: bold;
    }
    .payment-btn.active {
        border-color: var(--primary-color);
        background: rgba(36, 180, 60, 0.1);
        transform: translateY(-3px);
        box-shadow: 0 5px 15px rgba(36, 180, 60, 0.2);
    }
    .payment-btn i {
        font-size: 3rem;
        margin-bottom: 15px;
    }
    .payment-btn:hover {
        border-color: var(--primary-color);
        transform: translateY(-3px);
    }
    .qr-section {
        margin-top: 40px;
        text-align: center;
        display: block;
        animation: fadeIn 0.5s;
        background: var(--bg-color);
        padding: 30px;
        border-radius: 15px;
        border: 1px solid var(--nav-shadow);
    }
    .qr-code-img {
        width: 220px;
        height: 220px;
        border: 5px solid #fff;
        border-radius: 15px;
        box-shadow: 0 10px 25px rgba(0,0,0,0.1);
        background: white;
    }
    .confirm-btn {
        background: linear-gradient(45deg, #4caf50, #2e7d32);
        color: white;
        padding: 16px;
        border-radius: 50px;
        font-size: 1.3rem;
        border: none;
        cursor: pointer;
        width: 100%;
        margin-top: 30px;
        font-family: 'Koulen', sans-serif;
        transition: 0.3s;
        box-shadow: 0 5px 15px rgba(76, 175, 80, 0.4);
    }
    .confirm-btn:hover {
        transform: translateY(-3px);
        box-shadow: 0 8px 20px rgba(76, 175, 80, 0.6);
    }
</style>

<div class="checkout-container">
    <!-- ចំណងជើងទំព័រទូទាត់ប្រាក់ -->
    <h1 class="checkout-title"><i class="fas fa-money-check-alt"></i> ព័ត៌មានទូទាត់ប្រាក់</h1>
    
    <!-- ប្រអប់បញ្ចូលឈ្មោះ -->
    <div class="form-group">
        <label>ឈ្មោះរបស់អ្នក / Full Name</label>
        <input type="text" id="cust-name" placeholder="បញ្ជូលឈ្មោះរបស់អ្នក">
    </div>
    
    <!-- ប្រអប់បញ្ចូលលេខទូរស័ព្ទ -->
    <div class="form-group">
        <label>លេខទូរស័ព្ទ / Phone Number</label>
        <input type="tel" id="cust-phone" placeholder="បញ្ជូលលេខទូរស័ព្ទរបស់អ្នក">
    </div>

    <!-- ជម្រើសនៃការបង់ប្រាក់ -->
    <div class="payment-methods">
        <h3>ជ្រើសរើសវិធីសាស្ត្រទូទាត់</h3>
        <div class="payment-options">
            <!-- ប៊ូតុងជ្រើសរើស QR Code -->
            <div class="payment-btn active" id="btn-qr">
                <i class="fas fa-qrcode" style="color: #4caf50;"></i>
                <span>QR Code</span>
            </div>
            <!-- ប៊ូតុងជ្រើសរើស Visa Card ដែលនឹងបញ្ជូនទៅទំព័រ Card_payment.php -->
            <a href="index.php?T=defualt&P=Card_payment" class="payment-btn" id="btn-visa">
                <i class="fab fa-cc-visa" style="color: #1a1f71;"></i>
                <span>Visa Card</span>
            </a>
        </div>
    </div>

    <!-- ផ្នែកបង្ហាញ QR Code សម្រាប់ស្កេនបង់លុយ -->
    <div class="qr-section" id="qr-section">
        <p style="margin-bottom: 20px; color: var(--text-color); font-size: 1.1rem;">សូមស្កេន QR Code ខាងក្រោមដើម្បីធ្វើការទូទាត់ប្រាក់</p>
        <img src="https://api.qrserver.com/v1/create-qr-code/?size=250x250&data=FruitStorePayment" alt="Payment QR Code" class="qr-code-img">
        <br>
        <button class="confirm-btn" onclick="confirmPayment()"><i class="fas fa-check-circle"></i> បញ្ជាក់ការទូទាត់រួចរាល់</button>
    </div>
</div>

<script>
    // អនុគមន៍សម្រាប់បញ្ជាក់ការទូទាត់ប្រាក់
    function confirmPayment() {
        const name = document.getElementById('cust-name').value;
        const phone = document.getElementById('cust-phone').value;
        
        // ត្រួតពិនិត្យមើលថាតើអតិថិជនបានបំពេញព័ត៌មានគ្រប់គ្រាន់ឬនៅ
        if(name.trim() === '' || phone.trim() === '') {
            alert('សូមបញ្ជូលឈ្មោះ និងលេខទូរស័ព្ទរបស់អ្នកជាមុនសិន!');
            return;
        }
        
        // សារជូនដំណឹងអរគុណពេលបង់ប្រាក់ជោគជ័យ
        alert('សូមអរគុណ ' + name + ' សម្រាប់ការបញ្ជាទិញ! ការទូទាត់របស់អ្នកកំពុងត្រូវបានត្រួតពិនិត្យ។');
        
        // លុបទិន្នន័យចេញពីកន្ត្រកវិញក្រោយពេលទិញរួច
        localStorage.setItem('fruitCart', JSON.stringify([]));
        window.updateCartCount(); // ធ្វើបច្ចុប្បន្នភាពចំនួនលើ Icon កន្ត្រកខាងលើ
        
        // បញ្ជូនត្រឡប់ទៅទំព័រដើមវិញ (Home Page)
        window.location.href = 'index.php?T=defualt&P=Home';
    }
</script>
