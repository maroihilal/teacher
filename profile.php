<?php
session_start();
include "connexion.php";

// التحقق من تسجيل الدخول
if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user']['id'];
$message = "";

// جلب أحدث بيانات المستخدم من قاعدة البيانات
$stmt = $conn->prepare("SELECT * FROM users WHERE id_user = ?");
$stmt->execute([$user_id]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$user) {
    session_destroy();
    header("Location: login.php");
    exit();
}

// تحديث الصورة إذا تم رفعها
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['photo'])) {
    $upload_dir = 'uploads/';
    if (!is_dir($upload_dir)) mkdir($upload_dir, 0777, true);
    
    $ext = pathinfo($_FILES['photo']['name'], PATHINFO_EXTENSION);
    $filename = 'user_' . $user_id . '_' . time() . '.' . $ext;
    $target = $upload_dir . $filename;
    
    if (move_uploaded_file($_FILES['photo']['tmp_name'], $target)) {
        $stmt = $conn->prepare("UPDATE users SET photo = ? WHERE id_user = ?");
        $stmt->execute([$target, $user_id]);
        $_SESSION['user']['photo'] = $target;
        $user['photo'] = $target;
        $message = "تم تحديث الصورة بنجاح.";
    } else {
        $message = "فشل رفع الصورة.";
    }
}
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
<meta charset="UTF-8">
<title>ملفي الشخصي</title>
<link href="https://fonts.googleapis.com/css2?family=Cairo:wght@300;400;600;700;900&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<style>
    :root { --primary: #1a6b4a; --primary-light: #2d9166; --dark: #1b2d25; }
    body { font-family: 'Cairo', sans-serif; background: #f7fbf9; direction: rtl; display: flex; justify-content: center; align-items: center; min-height: 100vh; margin: 0; padding: 20px; }
    .profile-card { background: white; border-radius: 24px; padding: 35px; width: 100%; max-width: 420px; text-align: center; box-shadow: 0 10px 30px rgba(0,0,0,0.08); border: 1px solid #d0e5da; }
    .profile-img { width: 130px; height: 130px; border-radius: 50%; object-fit: cover; border: 4px solid #e8f5ef; margin-bottom: 15px; }
    .profile-name { font-size: 1.5rem; font-weight: 800; color: var(--dark); margin-bottom: 5px; }
    .profile-email { color: #6b7e74; margin-bottom: 20px; }
    .upload-btn { background: var(--primary-light); color: white; border: none; padding: 10px 18px; border-radius: 40px; cursor: pointer; font-weight: 600; display: inline-block; margin: 10px 0; }
    .save-btn { background: var(--primary); color: white; border: none; width: 100%; padding: 12px; border-radius: 12px; font-weight: 700; margin-top: 10px; cursor: pointer; }
    .back-btn { display: inline-block; margin-top: 20px; color: var(--primary); text-decoration: none; font-weight: 600; }
    .alert-custom { padding: 12px; border-radius: 12px; margin-bottom: 20px; background: #e8f5ef; color: #1a6b4a; }
</style>
</head>
<body>

<div class="profile-card">
    <?php if($message): ?><div class="alert-custom"><?= $message ?></div><?php endif; ?>
    
    <img id="photo" class="profile-img" src="<?= htmlspecialchars($user['photo'] ?? 'default.png') ?>">
    
    <h2 class="profile-name"><?= htmlspecialchars($user['name']) ?></h2>
    <p class="profile-email"><?= htmlspecialchars($user['email']) ?></p>
    
    <form method="POST" enctype="multipart/form-data">
        <label for="uploadPhoto" class="upload-btn">
            <i class="fa-regular fa-image"></i> تغيير الصورة
        </label>
        <input type="file" name="photo" id="uploadPhoto" accept="image/*" style="display:none" onchange="this.form.submit()">
        <button type="submit" class="save-btn">حفظ الصورة</button>
    </form>
    
    <a href="index.php" class="back-btn"><i class="fa-solid fa-arrow-right"></i> العــودة للرئيسية</a>
</div>

<script>
    document.getElementById('uploadPhoto').addEventListener('change', function() {
        if(this.files.length > 0) {
            this.form.submit();
        }
    });
</script>
</body>
</html>