<?php
session_start();
$page = isset($_GET["P"]) ? $_GET["P"] : "GetStart";

// Handle Login simulation
if ($page == "Login" && $_SERVER['REQUEST_METHOD'] == 'POST') {
    $_SESSION['logged_in'] = true;
    $_SESSION['email'] = isset($_POST['email']) ? $_POST['email'] : '';
    
    // Extract name from email as a fallback
    if (isset($_POST['email'])) {
        $email_parts = explode('@', $_POST['email']);
        $_SESSION['name'] = ucfirst($email_parts[0]);
    } else {
        $_SESSION['name'] = 'អ្នកប្រើប្រាស់';
    }
    
    header("Location: index.php?T=defualt&P=Home");
    exit();
}

// Handle Register simulation
if ($page == "Register" && $_SERVER['REQUEST_METHOD'] == 'POST') {
    $_SESSION['logged_in'] = true;
    $_SESSION['email'] = isset($_POST['email']) ? $_POST['email'] : '';
    $_SESSION['name'] = isset($_POST['fullname']) ? $_POST['fullname'] : 'អ្នកប្រើប្រាស់';
    
    header("Location: index.php?T=defualt&P=Home");
    exit();
}

// Handle Profile Picture Upload
if ($page == "Profile" && $_SERVER['REQUEST_METHOD'] == 'POST' && isset($_FILES['profile_pic'])) {
    $target_dir = "images/";
    if (!file_exists($target_dir)) {
        mkdir($target_dir, 0777, true);
    }
    
    $file_name = time() . '_' . basename($_FILES["profile_pic"]["name"]);
    $target_file = $target_dir . $file_name;
    $uploadOk = 1;
    $imageFileType = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));

    $check = getimagesize($_FILES["profile_pic"]["tmp_name"]);
    if($check !== false) {
        $uploadOk = 1;
    } else {
        $uploadOk = 0;
    }

    if($imageFileType != "jpg" && $imageFileType != "png" && $imageFileType != "jpeg"
    && $imageFileType != "gif" ) {
        $uploadOk = 0;
    }

    if ($uploadOk == 1) {
        if (move_uploaded_file($_FILES["profile_pic"]["tmp_name"], $target_file)) {
            $_SESSION['profile_pic'] = $target_file;
        }
    }
    
    header("Location: index.php?T=defualt&P=Profile");
    exit();
}

// Handle Logout
if ($page == "Logout") {
    session_destroy();
    header("Location: index.php?T=defualt&P=GetStart");
    exit();
}

if ($page == "Home" && !isset($_SESSION['logged_in'])) {
    header("Location: index.php?T=defualt&P=GetStart");
    exit();
}
?><!DOCTYPE html>
<html lang="en">

<head>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css"
        integrity="sha512-2SwdPD6INVrV/lHTZbO2nodKhrnDdJK9/kg2XD1r9uGqPo1cUbujc+IYdlYdEErWNu69gVcYgdxlmVmzTWnetw=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/css/bootstrap.min.css"
        integrity="sha384-Gn5384xqQ1aoWXA+058RXPxPg6fy4IWvTNh0E263XmFcJlSAwiGgFAW/dAiS6JXm" crossorigin="anonymous">
    <link
        href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&family=Roboto+Mono:wght@400;500&display=swap"
        rel="stylesheet">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="JS/script.js<?php echo '?t=' . time(); ?>"></script>
    <link rel="stylesheet" type="text/css" href="CSS/style.css<?php echo '?t=' . time(); ?>">
    <script src="https://ajax.googleapis.com/ajax/libs/angularjs/1.8.3/angular.min.js"></script>
    <title>Fruit Store Sss</title>
</head>
<?php include("Templates/" . (isset($_GET["T"]) ? $_GET["T"] : "defualt") . ".php"); ?>

</html>