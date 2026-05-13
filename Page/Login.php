<body>
    <style>
        .fruit{
        display: none;
    }
</style>
<div class="login-container">
    <div class="login-card">
        <div class="login-logo">
            <img src="images/Orange.jpg" alt="Logo">
        </div>
        <h2>ចូលគណនី</h2>
        <p class="login-subtitle">សូមស្វាគមន៍មកកាន់ Fruit Store</p>

        <form class="login-form" id="loginForm" method="POST">
            <div class="login-input">
                <i class="fas fa-envelope"></i>
                <input type="email" name="email" placeholder="អ៊ីមែល" required>
            </div>

            <div class="login-input">
                <i class="fas fa-lock"></i>
                <input type="password" name="password" id="loginPass" placeholder="ពាក្យសម្ងាត់" required>
            </div>

            <div class="login-options">
                <label class="remember-me">
                    <input type="checkbox">
                    <span>ចងចាំខ្ញុំ</span>
                </label>
                <a href="#" class="forgot-pass">ភ្លេចពាក្យសម្ងាត់?</a>
            </div>

            <button type="submit" class="login-btn">ចូលគណនី
            </button>
        </form>

        <div class="login-divider">
            <span>ឬ</span>
        </div>

        <div class="social-login">
            <button class="social-btn google">
                <i class="fab fa-google"></i>
            </button>
            <button class="social-btn facebook">
                <i class="fab fa-facebook-f"></i>
            </button>
            <button class="social-btn facebook">
                <a href="index.php?T=defualt&P=GetStart">Back</a>
            </button>
        </div>

        <p class="login-register">
            មិនទាន់មានគណនី? <a href="index.php?T=defualt&P=Register">ចុះឈ្មោះ</a>
        </p>
    </div>
</div>
</body>