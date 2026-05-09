<?php
session_start();
include "connexion.php";

if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin') {
    header("Location: login.php");
    exit();
}

$error = '';
$success = '';
$exp = null;

if (isset($_GET['id'])) {
    $id_exp = intval($_GET['id']);
    $stmt = $conn->prepare("SELECT * FROM experiences WHERE id_exp = ?");
    $stmt->execute([$id_exp]);
    $exp = $stmt->fetch(PDO::FETCH_ASSOC);
    if (!$exp) { header("Location: admin.php"); exit(); }
} else { header("Location: admin.php"); exit(); }

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title']);
    $body = trim($_POST['body']);
    $subject = trim($_POST['subject']);
    $level = $_POST['level'];
    $tag = $_POST['tag'];

    if (empty($title) || empty($body)) {
        $error = "العنوان والمحتوى إجباريان.";
    } else {
        try {
            $sql = "UPDATE experiences SET title = ?, body = ?, subject = ?, level = ?, tag = ? WHERE id_exp = ?";
            $stmt = $conn->prepare($sql);
            $stmt->execute([$title, $body, $subject, $level, $tag, $id_exp]);
            $success = "تم تحديث التجربة بنجاح.";
            // تحديث البيانات المحلية
            $exp['title'] = $title; $exp['body'] = $body; $exp['subject'] = $subject; $exp['level'] = $level; $exp['tag'] = $tag;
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
    <title>تعديل تجربة</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@300;400;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Cairo', sans-serif; background: #f4f8f5; direction: rtl; padding: 40px; }
        .card-custom { max-width: 800px; margin: auto; background: white; border-radius: 20px; padding: 30px; }
    </style>
</head>
<body>
<div class="card-custom">
    <h3 class="mb-4 text-center">✏️ تعديل التجربة</h3>
    <?php if($error): ?><div class="alert alert-danger"><?= $error ?></div><?php endif; ?>
    <?php if($success): ?><div class="alert alert-success"><?= $success ?></div><?php endif; ?>
    <form method="POST">
        <div class="mb-3">
            <label>عنوان التجربة</label>
            <input type="text" name="title" class="form-control" value="<?= htmlspecialchars($exp['title']) ?>" required>
        </div>
        <div class="mb-3">
            <label>المحتوى / التفاصيل</label>
            <textarea name="body" rows="5" class="form-control" required><?= htmlspecialchars($exp['body']) ?></textarea>
        </div>
        <div class="row">
            <div class="col-md-6 mb-3">
                <label>المادة / التخصص</label>
                <input type="text" name="subject" class="form-control" value="<?= htmlspecialchars($exp['subject']) ?>">
            </div>
            <div class="col-md-6 mb-3">
                <label>المرحلة التعليمية</label>
                <select name="level" class="form-select">
                    <option <?= $exp['level'] == 'الابتدائية' ? 'selected' : '' ?>>الابتدائية</option>
                    <option <?= $exp['level'] == 'الإعدادية' ? 'selected' : '' ?>>الإعدادية</option>
                    <option <?= $exp['level'] == 'الثانوية' ? 'selected' : '' ?>>الثانوية</option>
                    <option <?= $exp['level'] == 'التعليم العالي' ? 'selected' : '' ?>>التعليم العالي</option>
                </select>
            </div>
        </div>
        <div class="mb-3">
            <label>بعد الذكاء العاطفي</label>
            <select name="tag" class="form-select">
                <option value="وعي-ذاتي" <?= $exp['tag'] == 'وعي-ذاتي' ? 'selected' : '' ?>>الوعي الذاتي</option>
                <option value="تعاطف" <?= $exp['tag'] == 'تعاطف' ? 'selected' : '' ?>>التعاطف</option>
                <option value="تحفيز" <?= $exp['tag'] == 'تحفيز' ? 'selected' : '' ?>>التحفيز</option>
                <option value="إدارة-صف" <?= $exp['tag'] == 'إدارة-صف' ? 'selected' : '' ?>>إدارة الصف</option>
                <option value="تواصل" <?= $exp['tag'] == 'تواصل' ? 'selected' : '' ?>>التواصل</option>
            </select>
        </div>
        <button type="submit" class="btn btn-primary w-100">حفظ التغييرات</button>
        <a href="admin.php" class="btn btn-outline-secondary w-100 mt-2">العودة</a>
    </form>
</div>
</body>
</html>