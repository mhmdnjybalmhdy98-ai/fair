<!-- صفحة تسجيل الدخول و صفحة لوحات التحكم  -->
<?php
// بدء جلسه للمستخدم حتى يستطيع الموقع تذكر بياناته اثناء التنقل بين الصفحات
session_start();
// امر لادخال ملف اخر داخل الملف الحالي
include 'db.php';

// تسجيل الخروج
// session_destroy() داله جاهزه وظيفتها انهاء بيانات الجلسه الحاليه
// header داله جاهزه وظيفتها ارسال تعليمات للمصفح ومنها تحويل المتصفح الى صفحة اخرى 
// Location تخبر المتصفح بالصفحه الذي ينقل المستخدم اليها
if (isset($_GET['logout'])) { session_destroy(); header("Location: admin.php"); exit; }

// تسجيل الدخول - من جدول admins
// $_POST مصفوفه جاهزه تستقبل البيانات المرسله من نموذج
if (isset($_POST['login'])) {
    // trim وظيفتها إزالة الفراغات الزائده من بداية النص ونهايته
    // real_escape_string وظيفتها هي معالجة الاحرف الخاصه حتى لا تفسر بطريقه خاطئه داخل استعلام SQL
    $u = $conn->real_escape_string(trim($_POST['user']));
    $p = $conn->real_escape_string(trim($_POST['pass']));
    // query وظيفتها ارسال امر اس كيو ال الى قاعدة البيانات لتنفيذه
    $check = $conn->query("SELECT * FROM admins WHERE username='$u' AND password='$p'");
    // num_rows الوظيفه معرفة عدد الصفوف التي اعادها الاستعلام
    if ($check->num_rows > 0) {
        //  $_SESSION تخزين بيانات الجلسه واسترجاعها بين صفحات الموقع
        $_SESSION['is_admin'] = true;
        // exit وظيفتها ايقاف التنفيذ
        header("Location: admin.php"); exit;

    } else {
        $error = "غلط";
    }
}

// اذا مو مسجل دخول، اعرض صفحة الدخول
// ! يسمى عامل النفي ويفته عكس نتيجة الشرط
if (!isset($_SESSION['is_admin'])) {
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl"><head><meta charset="UTF-8"><title>تسجيل الدخول </title>
<style>body{background:#070707ce;color:#fff;font-family:system-ui;padding:20px;max-width:400px;margin:auto;text-align:center}
 input{width:100%;padding:12px;margin:8px 0;border-radius:8px;border:1px solid #333;background:#111;color:#fff;box-sizing:border-box}
 button{width:100%;padding:12px;background:#9eed30;border:none;border-

radius:8px;font-weight:bold;cursor:pointer} h1{color:#9eed30}</style>
</head><body>
<h1>🔐 أدخل أسم المستخدم وكلمة المرور</h1>
<?php if(isset($error)) echo "<p style='color:#ff5555'>$error</p>"; ?>
<form method="POST">
<input name="user" placeholder="اسم المستخدم" required>
<input name="pass" type="password" placeholder="كلمة السر" required>
<button name="login">دخول</button>
</form>
<br><a href="index.php" style="color:#fff">← رجوع للمتجر</a>
</body></html>
<?php exit; } ?>

<!DOCTYPE html>
<html lang="ar" dir="rtl"><head><meta charset="UTF-8"><title>لوحة التحكم</title>

<style>
body{background:#070707ce;color:#fff;font-family:system-ui;padding:20px;max-width:900px;margin:auto}
h1,h2{color:#9eed30}
table{width:100%;border-collapse:collapse;background:#1a1a1a;border-radius:10px;overflow:hidden}
th,td{padding:10px;text-align:right;border-bottom:1px solid #333}
a{color:#9eed30;text-decoration:none}
.btn{display:inline-block;padding:8px 14px;background:#9eed30;color:#000;border-radius:8px;font-weight:bold;margin:5px 0}
.btn-red{background:#ff5555;color:#fff}
img{width:50px;height:50px;object-fit:cover;border-radius:8px}
</style>
</head><body>

<h1>⚙️ لوحة التحكم</h1>
<a href="add.php" class="btn">➕ إضافة منتج</a>
<a href="settings.php" class="btn">🔑 تغيير اسم المستخدم وكلمة السر</a>
<a href="?logout=1" class="btn btn-red">خروج</a>
<a href="index.php" style="color:#fff;margin-right:10px">← المتجر</a>

<h2>📦 المنتجات</h2>
<table><tr><th>الصورة</th><th>الاسم</th><th>الفئة</th><th>السعر</th><th>تعديل</th><th>حذف</th></tr>
<?php
$products = $conn->query("SELECT * FROM products ORDER BY id DESC");
while($p = $products->fetch_assoc()){
    echo "<tr>";
    echo "<td><img src='".htmlspecialchars($p['image'])."'></td>";
    echo "<td>".htmlspecialchars($p['name'])."</td>";
    echo "<td>".htmlspecialchars($p['category'])."</td>";
    echo "<td>".number_format($p['price'])." ريال</td>";
    echo "<td><a href='edit.php?id=".$p['id']."'>تعديل ✏️</a></td>";
    echo "<td><a href='delete.php?id=".$p['id']."' style='color:#ff5555' onclick=\"return confirm('تحذف المنتج؟')\">حذف ❌</a></td>";
    echo "</tr>";
}
?>
</table>

<h2>🧾 الطلبات</h2>

<table><tr><th>رقم</th><th>اسم الزبون</th><th>جوال</th><th>إجمالي</th><th>تاريخ</th><th>حذف</th></tr>
<?php
$orders = $conn->query("SELECT * FROM orders ORDER BY id DESC");
if($orders->num_rows == 0){
    echo "<tr><td colspan='6'>لا توجد طلبات بعد</td></tr>";
}
while($r = $orders->fetch_assoc()){
    echo "<tr>";
    echo "<td>#".$r['id']."</td>";
    echo "<td>".htmlspecialchars($r['customer_name'])."</td>";
    echo "<td>".htmlspecialchars($r['phone'])."</td>";
    echo "<td>".number_format($r['total'])." ريال</td>";
    echo "<td>".$r['created_at']."</td>";

    echo "<td><a href='delete_order.php?id=".$r['id']."' style='color:#ff5555' onclick=\"return confirm('تحذف الطلب؟')\">حذف ❌</a></td>";
    echo "</tr>";
}
?>
</table>

</body></html>
