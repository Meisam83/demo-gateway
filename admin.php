<?php
declare(strict_types=1);
session_start();
require __DIR__ . '/config.php';
require __DIR__ . '/db.php';
if (isset($_GET['logout'])) { unset($_SESSION['admin']); header('Location: admin.php'); exit; }
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['password'])) {
    if (password_verify((string)$_POST['password'], ADMIN_PASSWORD_HASH)) {
        session_regenerate_id(true); $_SESSION['admin'] = true;
    } else { $error = 'رمز عبور اشتباه است.'; }
}
?>
<!doctype html><html lang="fa" dir="rtl"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>مدیریت تراکنش‌های آزمایشی</title><link rel="stylesheet" href="style.css"></head><body><main class="wrap">
<div class="top"><div class="mark">م</div><div><b>پنل مدیریت</b><small>فقط تراکنش‌های آزمایشی</small></div><span class="tag">ADMIN</span></div>
<?php if (empty($_SESSION['admin'])): ?><section class="card"><h1>ورود مدیر</h1><?php if($error): ?><div class="error"><?=htmlspecialchars($error)?></div><?php endif; ?><form method="post"><label>رمز عبور مدیر</label><input type="password" name="password" required><button>ورود</button></form></section>
<?php else: $result = db()->query('SELECT id,payer_name,email,amount,reference,status,created_at FROM demo_transactions ORDER BY id DESC LIMIT 500'); ?>
<section class="card"><div class="adminbar"><h1>اطلاعات ذخیره‌شده</h1><a href="?logout=1">خروج</a></div><div class="notice">این رکوردها آزمایشی‌اند و نشان‌دهنده پرداخت موفق بانکی نیستند.</div><div class="tablewrap"><table><thead><tr><th>شناسه</th><th>نام</th><th>ایمیل</th><th>مبلغ</th><th>سفارش</th><th>وضعیت</th><th>زمان</th></tr></thead><tbody>
<?php while($r=$result->fetch_assoc()): ?><tr><td><?= (int)$r['id'] ?></td><td><?=htmlspecialchars($r['payer_name'])?></td><td><?=htmlspecialchars($r['email'])?></td><td><?=number_format((int)$r['amount'])?></td><td><?=htmlspecialchars($r['reference'])?></td><td><?=htmlspecialchars($r['status'])?></td><td><?=htmlspecialchars($r['created_at'])?></td></tr><?php endwhile; ?>
</tbody></table></div></section><?php endif; ?><footer>Demo Gateway · نسخه آزمایشی</footer></main></body></html>
