<?php
session_start();
include "connexion.php";

// التحقق من أن المستخدم مسجل دخوله وهو Admin
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin') {
    header("Location: login.php");
    exit();
}

// متغيرات لتخزين الرسائل
$success_message = "";
$error_message = "";

// --- معالجة حذف المستخدم ---
if (isset($_GET['delete_user'])) {
    $id_user = intval($_GET['delete_user']);
    // نمنع حذف المدير الحالي نفسه
    if ($id_user == $_SESSION['user']['id']) {
        $error_message = "لا يمكنك حذف حسابك أثناء تسجيل الدخول.";
    } else {
        try {
            // سيتم حذف التجارب والإعجابات تلقائياً بسبب ON DELETE CASCADE
            $stmt = $conn->prepare("DELETE FROM users WHERE id_user = ?");
            $stmt->execute([$id_user]);
            if ($stmt->rowCount() > 0) {
                $success_message = "تم حذف المستخدم بنجاح.";
            } else {
                $error_message = "لم يتم العثور على المستخدم.";
            }
        } catch (PDOException $e) {
            $error_message = "خطأ في الحذف: " . $e->getMessage();
        }
    }
}

// --- معالجة حذف التجربة ---
if (isset($_GET['delete_exp'])) {
    $id_exp = intval($_GET['delete_exp']);
    try {
        $stmt = $conn->prepare("DELETE FROM experiences WHERE id_exp = ?");
        $stmt->execute([$id_exp]);
        if ($stmt->rowCount() > 0) {
            $success_message = "تم حذف التجربة بنجاح.";
        } else {
            $error_message = "لم يتم العثور على التجربة.";
        }
    } catch (PDOException $e) {
        $error_message = "خطأ في الحذف: " . $e->getMessage();
    }
}

// --- معالجة حذف الإعجاب ---
if (isset($_GET['delete_like'])) {
    $id_like = intval($_GET['delete_like']);
    try {
        $stmt = $conn->prepare("DELETE FROM likes WHERE id_like = ?");
        $stmt->execute([$id_like]);
        if ($stmt->rowCount() > 0) {
            $success_message = "تم حذف الإعجاب بنجاح.";
        } else {
            $error_message = "لم يتم العثور على الإعجاب.";
        }
    } catch (PDOException $e) {
        $error_message = "خطأ في الحذف: " . $e->getMessage();
    }
}

// جلب البيانات لجميع الجداول
$users = $conn->query("SELECT id_user, name, email, photo, role, created_at FROM users ORDER BY created_at DESC")->fetchAll(PDO::FETCH_ASSOC);
$experiences = $conn->query("SELECT e.*, u.name as user_name FROM experiences e JOIN users u ON e.id_user = u.id_user ORDER BY e.created_at DESC")->fetchAll(PDO::FETCH_ASSOC);
$likes = $conn->query("SELECT l.*, u.name as user_name, e.title as exp_title FROM likes l JOIN users u ON l.id_user = u.id_user JOIN experiences e ON l.id_exp = e.id_exp ORDER BY l.id_like DESC")->fetchAll(PDO::FETCH_ASSOC);

?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>لوحة تحكم المدير - الذكاء العاطفي</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@300;400;600;700;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        :root { --primary: #1a6b4a; --primary-light: #2d9166; --dark: #1b2d25; --bg: #f7fbf9; }
        body { font-family: 'Cairo', sans-serif; background: var(--bg); direction: rtl; }
        .sidebar { background: var(--dark); min-height: 100vh; color: white; }
        .sidebar a { color: rgba(255,255,255,0.8); text-decoration: none; display: block; padding: 12px 20px; transition: 0.2s; border-radius: 8px; margin-bottom: 5px; }
        .sidebar a:hover, .sidebar a.active { background: var(--primary-light); color: white; }
        .sidebar i { margin-left: 10px; width: 20px; }
        .content-area { padding: 30px; }
        .card-table { background: white; border-radius: 14px; box-shadow: 0 4px 14px rgba(0,0,0,0.05); border: none; overflow: hidden; margin-bottom: 40px; }
        .card-header { background: white; font-weight: 800; border-bottom: 2px solid #eee; padding: 18px 25px; font-size: 1.2rem; color: var(--primary); }
        .table { margin-bottom: 0; }
        .table th { background: #f8f9fa; color: #2c3e50; font-weight: 700; border-bottom-width: 1px; padding: 12px 15px; }
        .table td { vertical-align: middle; padding: 12px 15px; }
        .btn-sm-action { padding: 4px 8px; font-size: 0.75rem; margin: 0 2px; border-radius: 6px; }
        .avatar-img { width: 35px; height: 35px; border-radius: 50%; object-fit: cover; background: #eee; }
        .navbar-admin { background: white; box-shadow: 0 2px 10px rgba(0,0,0,0.05); padding: 12px 25px; }
        .section-title { font-size: 1.8rem; font-weight: 800; color: var(--dark); margin-bottom: 10px; border-right: 5px solid var(--primary); padding-right: 15px; }
        .alert-custom { border-radius: 12px; margin-bottom: 25px; }
    </style>
</head>
<body>

<div class="container-fluid">
    <div class="row">
        <!-- Sidebar -->
        <div class="col-md-3 col-lg-2 px-0 sidebar">
            <div class="p-4 text-center border-bottom border-light">
                <h5 class="mb-0">💚 لوحة التحكم</h5>
                <small>مرحباً <?= htmlspecialchars($_SESSION['user']['name']) ?></small>
            </div>
            <div class="p-3">
                <a href="#" class="active" data-section="users-section-link"><i class="fa-solid fa-users"></i> المستخدمين</a>
                <a href="#" data-section="experiences-section-link"><i class="fa-solid fa-book-open"></i> التجارب</a>
                <hr class="my-3 bg-secondary">
                <a href="index.php"><i class="fa-solid fa-arrow-right"></i> العودة للموقع</a>
                <a href="logout.php"><i class="fa-solid fa-sign-out-alt"></i> تسجيل الخروج</a>
            </div>
        </div>

        <!-- Main Content -->
        <div class="col-md-9 col-lg-10 px-0">
            <div class="navbar-admin d-flex justify-content-between align-items-center">
                <h4 class="mb-0 fw-bold">إدارة المحتوى</h4>
                <div class="text-muted">
                    <i class="fa-regular fa-calendar-alt me-1"></i> <?= date('Y-m-d') ?>
                </div>
            </div>
            <div class="content-area">
                <?php if ($success_message): ?>
                    <div class="alert alert-success alert-custom"><?= $success_message ?></div>
                <?php endif; ?>
                <?php if ($error_message): ?>
                    <div class="alert alert-danger alert-custom"><?= $error_message ?></div>
                <?php endif; ?>

                <!-- ================= SECTION USERS ================= -->
                <div id="users-section" class="section-content">
                    <div class="card-table">
                        <div class="card-header">
                            <i class="fa-solid fa-users me-2"></i> قائمة المستخدمين
                        </div>
                        <div class="table-responsive">
                            <table class="table table-hover align-middle">
                                <thead>
                                    <tr><th>ID</th><th>الصورة</th><th>الاسم</th><th>البريد الإلكتروني</th><th>الدور</th><th>تاريخ التسجيل</th><th>الإجراءات</th></tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($users as $u): ?>
                                    <tr>
                                        <td><?= $u['id_user'] ?></td>
                                        <td>
                                            <?php if($u['photo'] && $u['photo'] !== 'default.png' && strpos($u['photo'], 'data:image') === 0): ?>
                                                <img src="<?= htmlspecialchars($u['photo']) ?>" class="avatar-img">
                                            <?php else: ?>
                                                <div class="avatar-img d-inline-flex align-items-center justify-content-center bg-secondary text-white"><?= mb_substr($u['name'], 0, 1) ?></div>
                                            <?php endif; ?>
                                        </td>
                                        <td><?= htmlspecialchars($u['name']) ?></td>
                                        <td><?= htmlspecialchars($u['email']) ?></td>
                                        <td><span class="badge <?= $u['role'] == 'admin' ? 'bg-danger' : 'bg-primary' ?>"><?= $u['role'] ?></span></td>
                                        <td><?= date('Y-m-d', strtotime($u['created_at'])) ?></td>
                                        <td>
                                            <a href="update_user.php?id=<?= $u['id_user'] ?>" class="btn btn-sm btn-warning btn-sm-action"><i class="fa-regular fa-pen-to-square"></i> تعديل</a>
                                            <?php if($u['id_user'] != $_SESSION['user']['id']): ?>
                                                <a href="?delete_user=<?= $u['id_user'] ?>" class="btn btn-sm btn-danger btn-sm-action" onclick="return confirm('هل أنت متأكد من حذف هذا المستخدم؟ سيتم حذف تجاربه وإعجاباته تلقائياً.')"><i class="fa-regular fa-trash-can"></i> حذف</a>
                                            <?php else: ?>
                                                <button class="btn btn-sm btn-secondary btn-sm-action" disabled><i class="fa-regular fa-lock"></i> حسابك</button>
                                            <?php endif; ?>
                                        </td>
                                    </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <!-- ================= SECTION EXPERIENCES ================= -->
                <div id="experiences-section" class="section-content" style="display:none;">
                    <div class="card-table">
                        <div class="card-header">
                            <i class="fa-solid fa-book-open me-2"></i> قائمة التجارب التربوية
                        </div>
                        <div class="table-responsive">
                            <table class="table table-hover align-middle">
                                <thead>
                                    <tr><th>ID</th><th>العنوان</th><th>المحتوى</th><th>المادة / المستوى</th><th>التصنيف</th><th>المستخدم</th><th>التاريخ</th><th>الإجراءات</th></tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($experiences as $exp): ?>
                                    <tr>
                                        <td><?= $exp['id_exp'] ?></td>
                                        <td><?= htmlspecialchars(mb_substr($exp['title'], 0, 30)) ?></td>
                                        <td><?= htmlspecialchars(mb_substr($exp['body'], 0, 50)) ?>...</td>
                                        <td><?= htmlspecialchars($exp['subject']) ?> | <?= htmlspecialchars($exp['level']) ?></td>
                                        <td><span class="badge bg-secondary"><?= htmlspecialchars($exp['tag']) ?></span></td>
                                        <td><?= htmlspecialchars($exp['user_name']) ?></td>
                                        <td><?= date('Y-m-d', strtotime($exp['created_at'])) ?></td>
                                        <td>
                                            <a href="update_experience.php?id=<?= $exp['id_exp'] ?>" class="btn btn-sm btn-warning btn-sm-action"><i class="fa-regular fa-pen-to-square"></i> تعديل</a>
                                            <a href="?delete_exp=<?= $exp['id_exp'] ?>" class="btn btn-sm btn-danger btn-sm-action" onclick="return confirm('حذف التجربة نهائياً؟')"><i class="fa-regular fa-trash-can"></i> حذف</a>
                                        </td>
                                    </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <!-- ================= SECTION LIKES ================= -->
                <div id="likes-section" class="section-content" style="display:none;">
                    <div class="card-table">
                        <div class="card-header">
                            <i class="fa-solid fa-heart me-2"></i> سجل الإعجابات
                        </div>
                        <div class="table-responsive">
                            <table class="table table-hover align-middle">
                                <thead>
                                    <tr><th>ID الإعجاب</th><th>المستخدم</th><th>التجربة</th><th>ID المستخدم</th><th>ID التجربة</th><th>الإجراءات</th></tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($likes as $like): ?>
                                    <tr>
                                        <td><?= $like['id_like'] ?></td>
                                        <td><?= htmlspecialchars($like['user_name']) ?></td>
                                        <td><?= htmlspecialchars(mb_substr($like['exp_title'], 0, 40)) ?></td>
                                        <td><?= $like['id_user'] ?></td>
                                        <td><?= $like['id_exp'] ?></td>
                                        <td>
                                            <a href="?delete_like=<?= $like['id_like'] ?>" class="btn btn-sm btn-danger btn-sm-action" onclick="return confirm('إلغاء هذا الإعجاب؟')"><i class="fa-regular fa-trash-can"></i> حذف</a>
                                        </td>
                                    </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    // Simple tab switching
    const sections = {
        'users-section-link': 'users-section',
        'experiences-section-link': 'experiences-section',
        'likes-section-link': 'likes-section'
    };
    
    function showSection(sectionId) {
        for(let key in sections) {
            const el = document.getElementById(sections[key]);
            if(el) el.style.display = 'none';
        }
        const active = document.getElementById(sectionId);
        if(active) active.style.display = 'block';
        
        // Update active class in sidebar
        document.querySelectorAll('.sidebar a').forEach(link => {
            link.classList.remove('active');
            if(link.getAttribute('data-section') === sectionId + '-link' || 
               (sectionId === 'users-section' && link.getAttribute('data-section') === 'users-section-link')) {
                link.classList.add('active');
            }
        });
    }
    
    document.querySelectorAll('.sidebar a[data-section]').forEach(link => {
        link.addEventListener('click', (e) => {
            e.preventDefault();
            const sectionKey = link.getAttribute('data-section');
            if(sections[sectionKey]) {
                showSection(sections[sectionKey]);
            }
        });
    });
    
    // show first section by default
    showSection('users-section');
</script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>