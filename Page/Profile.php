<div class="profile-container">
    <style>
        .profile-container {
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 60vh;
            padding: 20px;
            margin-top: 10%;
        }

        .profile-card {
            background: rgba(255, 255, 255, 0.95);
            padding: 40px;
            border-radius: 20px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
            text-align: center;
            max-width: 450px;
            width: 100%;
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.3);
        }

        .profile-avatar {
            width: 110px;
            height: 110px;
            border-radius: 50%;
            background: #e0e0e0;
            margin: 0 auto 20px;
            display: flex;
            justify-content: center;
            align-items: center;
            font-size: 55px;
            color: #777;
            border: 4px solid #fff;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
        }

        .profile-card h2 {
            margin-bottom: 5px;
            color: #2c3e50;
            font-family: 'DM Sans', sans-serif;
            font-weight: 700;
        }

        .profile-subtitle {
            color: #7f8c8d;
            margin-bottom: 30px;
            font-size: 14px;
        }

        .profile-info {
            text-align: left;
            margin-bottom: 35px;
            background: #f9f9f9;
            padding: 20px;
            border-radius: 10px;
        }

        .info-group {
            margin-bottom: 15px;
            display: flex;
            justify-content: space-between;
            border-bottom: 1px solid #eee;
            padding-bottom: 10px;
        }

        .info-group:last-child {
            margin-bottom: 0;
            border-bottom: none;
            padding-bottom: 0;
        }

        .info-label {
            font-weight: 600;
            color: #34495e;
        }

        .info-value {
            color: #7f8c8d;
        }

        .logout-btn {
            display: inline-block;
            background: #ff4757;
            color: white !important;
            padding: 12px 30px;
            border-radius: 50px;
            text-decoration: none;
            font-weight: 600;
            transition: all 0.3s ease;
            box-shadow: 0 4px 15px rgba(255, 71, 87, 0.3);
        }

        .logout-btn:hover {
            background: #ff6b81;
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(255, 71, 87, 0.4);
            text-decoration: none;
        }
    </style>

    <div class="profile-card">
        <div class="profile-avatar">
            <?php if (isset($_SESSION['profile_pic'])): ?>
                <img src="<?php echo $_SESSION['profile_pic']; ?>" style="width: 100%; height: 100%; border-radius: 50%; object-fit: cover;">
            <?php else: ?>
                <i class="fa-solid fa-circle-user"></i>
            <?php endif; ?>
        </div>
        
        <form action="index.php?T=defualt&P=Profile" method="POST" enctype="multipart/form-data" style="margin-bottom: 20px;">
            <label for="profile_pic" style="cursor: pointer; background: #2ed573; color: white; padding: 8px 15px; border-radius: 5px; font-size: 12px; font-weight: bold; transition: background 0.3s;">
                <i class="fa-solid fa-camera"></i> ប្តូររូបភាព
            </label>
            <input type="file" id="profile_pic" name="profile_pic" style="display: none;" onchange="this.form.submit()">
        </form>
        <h2>ព័ត៌មានផ្ទាល់ខ្លួន</h2>
        <p class="profile-subtitle">សូមស្វាគមន៍មកកាន់ទំព័រគណនីរបស់អ្នក</p>

        <div class="profile-info">
            <div class="info-group">
                <span class="info-label">ឈ្មោះ:</span>
                <span class="info-value"><?php echo isset($_SESSION['name']) ? $_SESSION['name'] : 'អ្នកប្រើប្រាស់'; ?></span>
            </div>
            <div class="info-group">
                <span class="info-label">អ៊ីមែល:</span>
                <span class="info-value"><?php echo isset($_SESSION['email']) ? $_SESSION['email'] : 'user@example.com'; ?></span>
            </div>
            <div class="info-group">
                <span class="info-label">ស្ថានភាព:</span>
                <span class="info-value" style="color: #2ed573; font-weight: bold;">បានចូលគណនី</span>
            </div>
        </div>

        <a href="index.php?T=defualt&P=Logout" class="logout-btn">ចាកចេញពីគណនី</a>
    </div>
</div>