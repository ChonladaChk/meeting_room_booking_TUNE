<?php
session_start();
include '../server/connectDB.php';

// ถ้าล็อกอินแล้ว → ไป dashboard
if (isset($_SESSION['admin_logged_in'])) {
    header("Location: admin_dashboard.php");
    exit;
}

// ป้องกัน cache หน้า login
header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Pragma: no-cache");
header("Expires: 0");

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $username = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';

    // 1) ดึง user จาก database ด้วย username เท่านั้น
    $sql = "SELECT * FROM user WHERE username = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $username);
    $stmt->execute();

    $result = $stmt->get_result();
    $user = $result->fetch_assoc();
    $stmt->close();

    // 2) เช็คว่ามี user และ password ถูกไหม
    if ($user && password_verify($password, $user['password_hash'])) {

        $_SESSION['admin_logged_in'] = true;
        $_SESSION['admin_user'] = $user['username'];

        header("Location: admin_dashboard.php");
        exit;

    } else {
        $error = "ชื่อผู้ใช้หรือรหัสผ่านไม่ถูกต้อง!";
    }
}
?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>เข้าสู่ระบบสำหรับเจ้าหน้าที่</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Prompt:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        * { font-family: 'Prompt', sans-serif; }
    </style>
</head>
<body class="bg-gray-100 min-h-screen flex items-center justify-center">

    <div class="bg-white p-8 rounded-xl shadow-md w-full max-w-md">
        <div class="text-center mb-8">
            <div class="text-4xl mb-2">🔐</div>
            <h1 class="text-2xl font-bold text-gray-800">เข้าสู่ระบบ</h1>
            <p class="text-sm text-gray-500 mt-1">เฉพาะเจ้าหน้าที่ดูแลระบบห้องประชุม</p>
        </div>

        <?php if ($error): ?>
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4 text-sm text-center">
                <?php echo htmlspecialchars($error); ?>
            </div>
        <?php endif; ?>

        <form action="admin_login.php" method="POST" class="space-y-5">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">ชื่อผู้ใช้</label>
                <input type="text" name="username" required 
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-pink-500 focus:border-pink-500 outline-none transition">
            </div>
            
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">รหัสผ่าน</label>
                <input type="password" name="password" required 
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-pink-500 focus:border-pink-500 outline-none transition">
            </div>

            <button type="submit" 
                class="w-full bg-pink-700 hover:bg-pink-800 text-white font-medium py-2.5 rounded-lg transition shadow-sm">
                เข้าสู่ระบบ
            </button>
        </form>
        
        <div class="mt-6 text-center">
            <a href="../index.html" class="text-sm text-pink-600 hover:text-pink-800 transition">← กลับสู่หน้าหลัก</a>
        </div>
    </div>

</body>
</html>
