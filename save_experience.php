<?php
session_start();
header('Content-Type: application/json');

// التعامل مع طلب preflight OPTIONS (لـ CORS)
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit();
}

// التحقق من تسجيل الدخول
if (!isset($_SESSION['user'])) {
    echo json_encode(['success' => false, 'message' => 'يرجى تسجيل الدخول أولاً']);
    exit();
}

// التحقق من أن الطريقة هي POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'طريقة غير صحيحة']);
    exit();
}

include "connexion.php";

// جلب البيانات من POST
$title = isset($_POST['title']) ? trim($_POST['title']) : '';
$body = isset($_POST['body']) ? trim($_POST['body']) : '';
$subject = isset($_POST['subject']) ? trim($_POST['subject']) : '';
$level = isset($_POST['level']) ? trim($_POST['level']) : '';
$tag = isset($_POST['tag']) ? trim($_POST['tag']) : '';
$user_id = $_SESSION['user']['id'];

// التحقق من الحقول المطلوبة
if (empty($title)) {
    echo json_encode(['success' => false, 'message' => 'عنوان التجربة مطلوب']);
    exit();
}

if (empty($body)) {
    echo json_encode(['success' => false, 'message' => 'محتوى التجربة مطلوب']);
    exit();
}

if (empty($level)) {
    echo json_encode(['success' => false, 'message' => 'المرحلة التعليمية مطلوبة']);
    exit();
}

if (empty($tag)) {
    echo json_encode(['success' => false, 'message' => 'بعد الذكاء العاطفي مطلوب']);
    exit();
}

try {
    // استخدام PDO (افتراضي)
    $sql = "INSERT INTO experiences (title, body, subject, level, tag, id_user, created_at) 
            VALUES (?, ?, ?, ?, ?, ?, NOW())";
    
    $stmt = $conn->prepare($sql);
    $stmt->execute([$title, $body, $subject, $level, $tag, $user_id]);
    $new_id = $conn->lastInsertId();
    
    echo json_encode([
        'success' => true,
        'message' => 'تم حفظ التجربة بنجاح',
        'id' => $new_id
    ]);
    
} catch (PDOException $e) {
    echo json_encode(['success' => false, 'message' => 'خطأ في قاعدة البيانات: ' . $e->getMessage()]);
} catch (Exception $e) {
    echo json_encode(['success' => false, 'message' => 'خطأ: ' . $e->getMessage()]);
}
?>