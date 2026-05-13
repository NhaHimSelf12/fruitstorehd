<div class="reg-container">
    <div class="reg-card">
        <div class="reg-logo">
            <img src="images/Orange.jpg" alt="">
        </div>
        <h2>ចុះឈ្មោះ</h2>
        <p class="reg-subtitle">បង្កើតគណនីថ្មី</p>

        <form class="reg-form" id="regForm" method="POST">
            <div class="reg-input">
                <i class="fas fa-user"></i>
                <input type="text" name="fullname" placeholder="ឈ្មោះពេញ" required>
            </div>

            <div class="reg-input">
                <i class="fas fa-envelope"></i>
                <input type="email" name="email" placeholder="អ៊ីមែល" required>
            </div>

            <div class="reg-input">
                <i class="fas fa-phone"></i>
                <input type="tel" placeholder="លេខទូរស័ព្ទ" required>
            </div>

            <div class="reg-input">
                <i class="fas fa-lock"></i>
                <input type="password" name="password" id="regPass" placeholder="ពាក្យសម្ងាត់" required>
            </div>

            <div class="reg-input">
                <i class="fas fa-lock"></i>
                <input type="password" id="regConfirmPass" placeholder="បញ្ជាក់ពាក្យសម្ងាត់" required>
            </div>

            <button type="submit" class="reg-btn">
                ចុះឈ្មោះ
            </button>
        </form>

        <p class="reg-login">
            មានគណនី? <a href="index.php?T=defualt&P=Login">ចូល</a>
        </p>
    </div>
</div>

<script>
    document.getElementById('regForm').addEventListener('submit', function(e) {
        e.preventDefault();
        
        const pass = document.getElementById('regPass').value;
        const confirmPass = document.getElementById('regConfirmPass').value;

        if (pass !== confirmPass) {
            alert('ពាក្យសម្ងាត់មិនត្រូវគ្នា!');
            return;
        }

        if (pass.length < 6) {
            alert('ពាក្យសម្ងាត់ត្រូវមាន ≥ ៦ តួ!');
            return;
        }

        alert('✅ ចុះឈ្មោះជោគជ័យ!');
        this.submit();
    });
</script>
