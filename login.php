<?php
session_start();
include "connexion.php";
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>تسجيل الدخول</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet"/>
  <style>
    body{
      font-family:sans-serif;
      background:linear-gradient(135deg,#1a3d2b,#1a6b4a,#2d9166);
      min-height:100vh;
      display:flex;
      justify-content:center;
      align-items:center;
      padding:20px;
    }
    .auth-card{
      width:100%;
      max-width:420px;
      background:white;
      border-radius:20px;
      padding:35px;
      box-shadow:0 10px 40px rgba(0,0,0,0.2);
    }
    .title{
      text-align:center;
      margin-bottom:25px;
    }
    .title h2{
      font-weight:900;
      color:#1a6b4a;
    }
    .form-control{
      height:50px;
      border-radius:12px;
      margin-bottom:15px;
    }
    .btn-auth{
      width:100%;
      height:50px;
      border:none;
      border-radius:12px;
      background:#1a6b4a;
      color:white;
      font-weight:700;
    }
    .btn-auth:hover{
      background:#14563b;
    }
    .switch-text{
      text-align:center;
      margin-top:18px;
    }
    .switch-text a{
      color:#1a6b4a;
      font-weight:bold;
      text-decoration:none;
    }
    #registerForm{
      display:none;
    }
    .alert-box{
      padding:10px;
      border-radius:10px;
      margin-bottom:15px;
      text-align:center;
    }
    .success{
      background:#d4edda;
      color:#155724;
    }
    .error{
      background:#f8d7da;
      color:#721c24;
    }
  </style>
</head>
<body>

<div class="auth-card">
  <div class="title">
    <h2>💚 مرحباً بك</h2>
    <p>سجل الدخول لمشاركة تجربتك التربوية</p>
  </div>

<?php
// ================= REGISTER (PDO VERSION) =================
if(isset($_POST['register'])){

    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];

    // التحقق من وجود البريد
    $check = $conn->prepare("SELECT id_user FROM users WHERE email = ?");
    $check->execute([$email]);

    if($check->fetch()){
        echo '<div class="alert-box error">هذا الحساب موجود بالفعل</div>';
    } else {
        $hashedPassword = password_hash($password, PASSWORD_BCRYPT);
        $role = "user";

        $insert = $conn->prepare("
            INSERT INTO users(name, email, password, role)
            VALUES(?, ?, ?, ?)
        ");

        if($insert->execute([$name, $email, $hashedPassword, $role])){
            echo '<div class="alert-box success">تم إنشاء الحساب بنجاح. يمكنك تسجيل الدخول الآن.</div>';
        } else {
            echo '<div class="alert-box error">حدث خطأ أثناء إنشاء الحساب.</div>';
        }
    }
}

// ================= LOGIN (PDO VERSION) =================
if(isset($_POST['login'])){

    $email = trim($_POST['email']);
    $password = $_POST['password'];

    $stmt = $conn->prepare("SELECT * FROM users WHERE email = ?");
    $stmt->execute([$email]);

    $user = $stmt->fetch();

    if($user){
        if(password_verify($password, $user['password'])){
            $_SESSION['user'] = [
                'id' => $user['id_user'],
                'name' => $user['name'],
                'email' => $user['email'],
                'photo' => $user['photo'],
                'role' => $user['role']
            ];

            if($user['role'] === "admin"){
                header("Location: admin.php");
                exit;
            } else {
                header("Location: index.php");
                exit;
            }
        } else {
            echo '<div class="alert-box error">كلمة المرور غير صحيحة</div>';
        }
    } else {
        echo '<div class="alert-box error">البريد الإلكتروني غير موجود</div>';
    }
}
?>

<!-- LOGIN FORM -->
<form method="POST" id="loginForm">
  <input type="email" name="email" class="form-control" placeholder="البريد الإلكتروني" required>
  <input type="password" name="password" class="form-control" placeholder="كلمة المرور" required>
  <button type="submit" name="login" class="btn-auth">
    تسجيل الدخول
  </button>
  <div class="switch-text">
    ليس لديك حساب؟
    <a href="#" onclick="showRegister()">إنشاء حساب</a>
  </div>
</form>

<!-- REGISTER FORM -->
<form method="POST" id="registerForm">
  <input type="text" name="name" class="form-control" placeholder="الاسم الكامل" required>
  <input type="email" name="email" class="form-control" placeholder="البريد الإلكتروني" required>
  <input type="password" name="password" class="form-control" placeholder="كلمة المرور" required>
  <button type="submit" name="register" class="btn-auth">
    إنشاء الحساب
  </button>
  <div class="switch-text">
    لديك حساب؟
    <a href="#" onclick="showLogin()">تسجيل الدخول</a>
  </div>
</form>

</div>

<script>
function showRegister(){
  document.getElementById("loginForm").style.display = "none";
  document.getElementById("registerForm").style.display = "block";
}
function showLogin(){
  document.getElementById("registerForm").style.display = "none";
  document.getElementById("loginForm").style.display = "block";
}
</script>

</body>
</html>