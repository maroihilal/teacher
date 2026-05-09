<?php
session_start();
include "connexion.php";

// التحقق من الصلاحيات
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin') {
    header("Location: login.php");
    exit();
}

$error = '';
$success = '';
$user = null;

// جلب بيانات المستخدم
if (isset($_GET['id'])) {
    $id = intval($_GET['id']);
    $stmt = $conn->prepare("SELECT * FROM users WHERE id_user = ?");
    $stmt->execute([$id]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if (!$user) {
        header("Location: admin.php");
        exit();
    }
} else {
    header("Location: admin.php");
    exit();
}

// معالجة تحديث البيانات
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $role = $_POST['role'];
    $password = $_POST['password'];
    
    if (empty($name) || empty($email)) {
        $error = "الاسم والبريد الإلكتروني إجباريان.";
    } else {
        try {
            if (!empty($password)) {
                $hashed = password_hash($password, PASSWORD_BCRYPT);
                $sql = "UPDATE users SET name = ?, email = ?, role = ?, password = ? WHERE id_user = ?";
                $stmt = $conn->prepare($sql);
                $stmt->execute([$name, $email, $role, $hashed, $id]);
            } else {
                $sql = "UPDATE users SET name = ?, email = ?, role = ? WHERE id_user = ?";
                $stmt = $conn->prepare($sql);
                $stmt->execute([$name, $email, $role, $id]);
            }
            $success = "تم تحديث بيانات المستخدم بنجاح.";
            // تحديث المتغير المحلي
            $user['name'] = $name;
            $user['email'] = $email;
            $user['role'] = $role;
        } catch (PDOException $e) {
            $error = "خطأ في التحديث: " . $e->getMessage();
        }
    }
}
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>تعديل مستخدم</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@300;400;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Cairo', sans-serif; background: #f4f8f5; direction: rtl; padding: 40px; }
        .card-custom { max-width: 600px; margin: auto; background: white; border-radius: 20px; padding: 30px; box-shadow: 0 5px 20px rgba(0,0,0,0.05); border: 1px solid #d0e5da; }
        .btn-primary { background: #1a6b4a; border: none; padding: 10px 20px; }
        .btn-primary:hover { background: #14563b; }
    </style>
</head>
<body>
<div class="card-custom">
    <h3 class="mb-4 text-center"><i class="fa-regular fa-user-pen"></i> تعديل المستخدم</h3>
    <?php if($error): ?><div class="alert alert-danger"><?= $error ?></div><?php endif; ?>
    <?php if($success): ?><div class="alert alert-success"><?= $success ?></div><?php endif; ?>
    <form method="POST">
        <div class="mb-3">
            <label>الاسم الكامل</label>
            <input type="text" name="name" class="form-control" value="<?= htmlspecialchars($user['name']) ?>" required>
        </div>
        <div class="mb-3">
            <label>البريد الإلكتروني</label>
            <input type="email" name="email" class="form-control" value="<?= htmlspecialchars($user['email']) ?>" required>
        </div>
        <div class="mb-3">
            <label>الدور</label>
            <select name="role" class="form-select">
                <option value="user" <?= $user['role'] == 'user' ? 'selected' : '' ?>>مستخدم عادي</option>
                <option value="admin" <?= $user['role'] == 'admin' ? 'selected' : '' ?>>مدير</option>
            </select>
        </div>
        <div class="mb-3">
            <label>كلمة المرور الجديدة (اتركها فارغة إذا لم ترد تغييرها)</label>
            <input type="password" name="password" class="form-control" placeholder="********">
        </div>
        <button type="submit" class="btn btn-primary w-100">حفظ التغييرات</button>
        <a href="admin.php" class="btn btn-outline-secondary w-100 mt-2">العودة إلى لوحة التحكم</a>
    </form>
</div>
<script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/js/all.min.js"></script>
</body>
</html>